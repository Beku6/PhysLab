<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class UploadController extends Controller
{
    // form to upload JSON
    public function create()
    {
        return view('upload.create');
    }

    // store JSON file and parse into topics/pages
    public function store(Request $request)
    {
        $v = Validator::make($request->all(), [
            'file' => 'required|file|mimes:json,txt'
        ]);
        if ($v->fails()) return back()->withErrors($v)->withInput();

        $content = json_decode(file_get_contents($request->file('file')->getRealPath()), true);
        if (!$content || !isset($content['topics'])) {
            return back()->withErrors(['file' => 'JSON must contain "topics" array']);
        }

        foreach ($content['topics'] as $t) {
            $slug = Str::slug($t['title'] ?? ('topic-' . Str::random(6)));
            $topic = Topic::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $t['title'] ?? 'Untitled',
                    'description' => $t['description'] ?? null,
                    'background_type' => $t['background_type'] ?? null,
                ]
            );

            // pages
            if (!empty($t['pages']) && is_array($t['pages'])) {
                foreach ($t['pages'] as $idx => $p) {
                    $pageSlug = Str::slug($p['title'] ?? 'page-' . $idx);
                    Page::updateOrCreate(
                        ['topic_id' => $topic->id, 'slug' => $pageSlug],
                        [
                            'title' => $p['title'] ?? 'Page',
                            'content' => $p['content'] ?? null,
                            'formula' => $p['formula'] ?? null,
                            'examples' => $p['examples'] ?? null,
                            'youtube' => $p['youtube'] ?? null,
                            'order' => $idx
                        ]
                    );
                }
            }
        }

        return redirect()->route('home')->with('success', 'File imported');
    }
}
