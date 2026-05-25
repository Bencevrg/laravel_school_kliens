<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    {{--  --}}
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>

    <!-- Bootstrap CSS CDN -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
        crossorigin="anonymous">
    <!-- Bootstrap JS Bundle CDN (optional if you need interactive components) -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
        crossorigin="anonymous">
    </script>
    <!-- App CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <!-- App JS -->
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container">
                <!-- Brand/Home Link -->
                <a class="navbar-brand" href="{{ url('/') }}">Kezdőlap</a>

                <!-- Responsive Toggler Button -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Collapsible Content -->
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto">
                        <!-- Add dynamic links to models or pages here -->
                        <li class='nav-item'><a class='nav-link' href="{{ url('/') }}">Kezdőlap</a></li>
                        <li class='nav-item'><a class='nav-link' href="{{ route('classes.index') }}">Keresés</a></li>
                        <li class='nav-item'><a class='nav-link' href="{{ route('students.index') }}">Listák</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Content -->
        <main>
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="text-center py-3">
            <p>&copy; {{ date('Y') }} Varga Bence 13.P 2026.05.24</p>
        </footer>
    </div>
</body>
</html>
