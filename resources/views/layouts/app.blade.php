<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Physics Lab - @yield('title','')</title>
@vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>
    <div class="app-shell">
        <!-- left sidebar -->
        <aside class="sidebar">
            <div class="logo">Physics Lab</div>
            <nav>
                <a href="{{ route('home') }}" title="Home" class="icon">🏠</a>
                <a href="{{ route('upload.create') }}" title="Upload" class="icon">➕</a>
                <a href="#" class="icon">⚙️</a>
            </nav>
        </aside>

        <main class="main-area">
            @if(session('success'))
                <div class="flash">{{ session('success') }}</div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- KaTeX / MathJax / optional: include MathJax CDN -->
    <script>
        window.Laravel = { csrfToken: '{{ csrf_token() }}' };
    </script>
    @stack('scripts')
</body>
</html>
