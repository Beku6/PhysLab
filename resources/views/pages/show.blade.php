@extends('layouts.app')

@section('title', $page->title)

@section('content')
<x-dynamic-background :type="$topic->background_type" />

<div class="topic-wrap single">
    <div class="topic-main">
        <a href="{{ route('topic.show', $topic->slug) }}" class="back">← Back</a>
        <h1>{{ $page->title }}</h1>

        @if($page->formula)
            <div class="formula-large">\( {!! $page->formula !!} \)</div>
        @endif

        <div class="definition">{!! nl2br(e($page->content)) !!}</div>

        <h4>Examples</h4>
        <div class="examples-row">
            @foreach($page->examples ?? [] as $ex)
                <div class="example-card">{{ $ex }}</div>
            @endforeach
        </div>

        <div class="interactive">
            <h4>Mini calculator (example: F = m·a)</h4>
            <label>m (kg) <input id="m" type="number" value="1" /></label>
            <label>a (m/s²) <input id="a" type="number" value="1" /></label>
            <div>F = <span id="res">1</span> N</div>
        </div>

    </div>

    <aside class="topic-side">
        <div class="card">
            <h4>Related topics</h4>
            {{-- simple placeholder; you can populate relationally later --}}
            <ul>
                <li><a href="{{ route('home') }}">Back to catalog</a></li>
            </ul>
        </div>

        <div class="card">
            <h4>Video</h4>
            @if($page->youtube)
                <iframe width="100%" height="180" src="https://www.youtube.com/embed/{{ \Illuminate\Support\Str::after($page->youtube,'youtu.be/') ?? \Illuminate\Support\Str::after($page->youtube,'v=') }}" frameborder="0" allowfullscreen></iframe>
            @else
                <p class="muted">No video</p>
            @endif
        </div>
    </aside>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
    const m = document.getElementById('m'), a = document.getElementById('a'), res = document.getElementById('res');
    function calc(){ res.textContent = (parseFloat(m.value) || 0) * (parseFloat(a.value) || 0); }
    m.addEventListener('input', calc);
    a.addEventListener('input', calc);
    calc();
});
</script>
@endpush
@endsection
