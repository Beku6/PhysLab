@extends('layouts.app')

@section('title', $topic->title)

@section('content')
<x-dynamic-background :type="$topic->background_type" />

<div class="topic-wrap">
    <div class="topic-main">
        <h1>{{ $topic->title }}</h1>

        @php $mainPage = $topic->pages->first(); @endphp
        @if($mainPage)
            <div class="formula-block">
                @if($mainPage->formula)
                    <div class="latex">\( {!! $mainPage->formula !!} \)</div>
                @endif
            </div>
            <div class="definition">
                {!! nl2br(e($mainPage->content)) !!}
            </div>

            <h4>Examples</h4>
            <div class="examples-row">
                @foreach($mainPage->examples ?? [] as $ex)
                    <div class="example-card">
                        <div>{{ $ex }}</div>
                    </div>
                @endforeach
            </div>
        @endif

        <h4>All pages</h4>
        <ul class="pages-list">
            @foreach($topic->pages as $page)
                <li><a href="{{ route('page.show', [$topic->slug, $page->slug]) }}">{{ $page->title }}</a></li>
            @endforeach
        </ul>
    </div>

    <aside class="topic-side">
        <div class="card">
            <h4>All formulas</h4>
            @foreach($topic->pages as $p)
                @if($p->formula)
                    <div class="small-formula">\( {!! $p->formula !!} \)</div>
                @endif
            @endforeach
        </div>

        <div class="card">
            <h4>Video</h4>
            @if($mainPage && $mainPage->youtube)
                <div class="video-wrap">
                    <iframe width="100%" height="200" src="https://www.youtube.com/embed/{{ \Illuminate\Support\Str::after($mainPage->youtube,'youtu.be/') ?? \Illuminate\Support\Str::after($mainPage->youtube,'v=') }}" frameborder="0" allowfullscreen></iframe>
                </div>
            @else
                <p class="muted">No video</p>
            @endif
        </div>
    </aside>
</div>

@push('scripts')
<script>
    // render MathJax if present (simple)
    (function(){
        const script = document.createElement('script');
        script.src = 'https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js';
        document.head.appendChild(script);
    })();
</script>
@endpush
@endsection
