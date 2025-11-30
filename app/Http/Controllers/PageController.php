<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use App\Models\Page;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function show($topicSlug, $pageSlug)
    {
        $topic = Topic::where('slug', $topicSlug)->firstOrFail();
        $page = $topic->pages()->where('slug', $pageSlug)->firstOrFail();

        return view('pages.show', compact('topic','page'));
    }
}
