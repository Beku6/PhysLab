@extends('layouts.app')

@section('title','Home')

@section('content')
<x-dynamic-background type="" />

<header class="topbar">
    <form action="{{ route('home') }}" method="get" class="search-form">
        <input name="q" value="{{ $q ?? '' }}" placeholder="Search topic..." />
        <button type="submit">Search</button>
    </form>
    <div class="course">ISK-241</div>
</header>

<section class="topics-grid">
    @foreach($topics as $topic)
        <article class="topic-card" data-bg="{{ $topic->background_type }}">
            <a href="{{ route('topic.show', $topic->slug) }}">
                <h3>{{ $topic->title }}</h3>
                <p class="muted">{{ Str::limit($topic->description, 120) }}</p>
            </a>
        </article>
    @endforeach
</section>
@endsection
