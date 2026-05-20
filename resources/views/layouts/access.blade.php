<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Movies')</title>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased text-white d-flex flex-column min-vh-100" style="background-color: #333333;">
    <main class="flex-grow-1 d-flex flex-column justify-content-center">
        @yield('content')
    </main>
    <footer class="container-fluid py-4 border-top border-secondary text-center mt-auto">
        <div class="text-white-50 footer">
            <a href="#" class="text-decoration-none text-white-50 mx-2">FAQ</a> &middot;
            <a href="#" class="text-decoration-none text-white-50 mx-2">Ayuda</a> &middot;
            <a href="#" class="text-decoration-none text-white-50 mx-2">Privacidad</a> &middot;
            <a href="#" class="text-decoration-none text-white-50 mx-2">Cookies</a>
        </div>
    </footer>
</body>

</html>