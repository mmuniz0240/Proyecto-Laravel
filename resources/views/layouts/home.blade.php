<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Movies')</title>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased text-white d-flex flex-column min-vh-100" style="background-color: #121212;">
    <header class="sticky-top">
        <nav class="navbar navbar-expand-lg navbar-dark border-bottom border-secondary"
            style="background-color: #121212;">
            <div class="container-fluid">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link border rounded-pill px-3 mx-2 text-white"
                                href="{{ route('home_list') }}">Inicio</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link border rounded-pill px-3 mx-2 text-white"
                                href="{{ route('home_favorites') }}">Favoritos</a>
                        </li>
                    </ul>
                    <form class="d-flex me-5" role="search" action="{{ route('home_search') }}" method="GET">
                        <input class="form-control me-2 bg-dark text-white border-secondary rounded-pill ps-3"
                            type="search" name="search" placeholder="Buscar" aria-label="Search">
                    </form>
                    <div class="dropdown ms-5">
                        @if(auth()->check())
                            <div class="d-flex align-items-center">
                                @if(auth()->user()->subscription && auth()->user()->subscription->status === 'active')
                                    <span class="badge bg-warning text-dark fw-bold me-3 text-uppercase">
                                        {{ auth()->user()->subscription->plan }}
                                    </span>
                                @else
                                    <a href="{{ route('payment_index') }}" class="btn btn-warning fw-bold me-3">Premium</a>
                                @endif
                                <a href="#"
                                    class="d-flex align-items-center link-light text-decoration-none dropdown-toggle"
                                    id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                                    <div class="rounded-circle border border-white d-flex justify-content-center align-items-center bg-primary"
                                        style="width: 40px; height: 40px;">
                                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                                    </div>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark text-small"
                                    aria-labelledby="dropdownUser1">
                                    <li class="d-flex align-items-center px-3 py-2">
                                        <div class="rounded-circle border border-white flex-shrink-0 d-flex justify-content-center align-items-center bg-primary"
                                            style="width: 40px; height: 40px;">
                                            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                                        </div>
                                        <span class="ms-2 text-nowrap">{{ auth()->user()->name ?? 'User' }}</span>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    @if(auth()->user()->isAdmin)
                                        <li><a class="dropdown-item" href="{{ route('admin_movies_create') }}">Añadir
                                                Película</a></li>
                                        <li><a class="dropdown-item" href="{{ route('admin_movies_index') }}">Modificar
                                                Películas</a></li>
                                        <li><a class="dropdown-item" href="{{ route('admin_users_index') }}">Editar Usuarios</a>
                                        </li>
                                        <li>
                                            <hr class="dropdown-divider bg-secondary">
                                        </li>
                                    @endif
                                    <li><a class="dropdown-item" href="{{ route('profile_index') }}">Mi Perfil</a></li>
                                    <li><a class="dropdown-item" href="{{ route('profile_edit') }}">Opciones</a></li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li>
                                        <form action="{{ route('access_logout') }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="dropdown-item">Desconectar</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        @else
                            <a href="{{ route('access_login') }}" class="btn btn-outline-light me-2">Iniciar Sesión</a>
                            <a href="{{ route('access_register') }}" class="btn btn-primary">Registrarse</a>
                        @endif
                    </div>
                </div>
            </div>
        </nav>
    </header>
    <main class="flex-grow-1">
        @yield('content')
    </main>
    <footer class="container-fluid mt-auto py-4 border-top border-secondary text-center">
        <div class="text-white-50">
            <a href="#" class="text-decoration-none text-white-50 mx-2">FAQ</a> &middot;
            <a href="#" class="text-decoration-none text-white-50 mx-2">Ayuda</a> &middot;
            <a href="#" class="text-decoration-none text-white-50 mx-2">Privacidad</a> &middot;
            <a href="#" class="text-decoration-none text-white-50 mx-2">Cookies</a>
        </div>
    </footer>
</body>

</html>