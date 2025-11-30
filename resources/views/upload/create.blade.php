@extends('layouts.app')

@section('title','Upload JSON')

@section('content')
<x-dynamic-background type="" />

<div class="upload-panel">
    <h2>Upload topic JSON</h2>
    @if($errors->any())
        <div class="errors">
            <ul>@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
        </div>
    @endif
    <form action="{{ route('upload.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        <label>JSON file
            <input type="file" name="file" accept=".json,.txt" required />
        </label>
        <button type="submit">Upload and import</button>
    </form>

    <div class="hint">
        JSON structure example:
        <pre>{
  "topics": [
    {
      "title": "Законы Ньютона",
      "description": "Короткое описание",
      "background_type": "mechanics",
      "pages": [
        {
          "title": "Основы",
          "content": "Определение и объяснение...",
          "formula": "F = m \\cdot a",
          "examples": ["Пример 1", "Пример 2"],
          "youtube": "https://youtu.be/XXXX"
        }
      ]
    }
  ]
}</pre>
    </div>
</div>
@endsection
