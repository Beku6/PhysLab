<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use Illuminate\Http\Request;

class TopicController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q', '');
        $topics = Topic::when($q, fn($qf) => $qf->where('title', 'like', '%' . $q . '%'))
            ->withCount('pages')
            ->get();

        return view('topics.index', compact('topics', 'q'));
    }

    public function show($slug)
    {
        $topic = Topic::where('slug', $slug)->with('pages')->firstOrFail();
        return view('topics.show', compact('topic'));
    }
}
