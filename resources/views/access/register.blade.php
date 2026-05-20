@extends('layouts.access')

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <div class="container d-flex flex-column align-items-center w-100" style="margin-bottom: 120px;">

        <div class="mb-5 d-flex justify-content-center">
            <img src="{{ asset('assets/logo_streaming.png') }}" alt="Logo" class="access-logo rounded-circle"
                style="width: 140px; height: 140px; object-fit: cover;">
        </div>

        <div class="border border-white p-5 bg-black rounded-4 login-container" style="max-width: 520px; width: 100%;">

            <h1 class="text-center mb-5 fw-light">Registrarse</h1>

            <form method="POST" action="{{ route('access_register') }}">
                @csrf
                <div class="mb-4">
                    <input type="text" name="name"
                        class="form-control bg-transparent border-white text-white text-center rounded-0 py-3 access-input"
                        placeholder="Nombre de usuario" value="{{ old('name') }}">
                </div>

                <div class="mb-4">
                    <input type="email" name="email"
                        class="form-control bg-transparent border-white text-white text-center rounded-0 py-3 access-input"
                        placeholder="Correo electrónico" value="{{ old('email') }}">
                </div>

                <!-- Contraseña con ojo minimalista -->
                <div class="mb-4 position-relative">
                    <input type="password" id="password" name="password"
                        class="form-control bg-transparent border-white text-white text-center rounded-0 py-3 access-input"
                        placeholder="Contraseña">
                    <span id="togglePassword"
                        style="position: absolute; top: 50%; right: 15px; transform: translateY(-50%); cursor: pointer; color: white;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24">
                            <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                    </span>
                </div>

                <!-- Confirmar contraseña con ojo minimalista -->
                <div class="mb-5 position-relative">
                    <input type="password" id="password_confirmation" name="password_confirmation"
                        class="form-control bg-transparent border-white text-white text-center rounded-0 py-3 access-input"
                        placeholder="Confirmar contraseña">
                    <span id="togglePasswordConfirm"
                        style="position: absolute; top: 50%; right: 15px; transform: translateY(-50%); cursor: pointer; color: white;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24">
                            <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                    </span>
                </div>

                <button type="submit"
                    class="btn border border-white text-white rounded-0 w-100 py-3 mb-4 text-uppercase access-btn">
                    Crear cuenta
                </button>
            </form>

            <div class="mt-3 text-center">
                <p class="m-0 fs-5">
                    ¿Ya tienes cuenta?
                    <a href="{{ route('access_login') }}" class="text-white text-decoration-underline">Inicia sesión</a>
                </p>
            </div>
        </div>
    </div>

@endsection