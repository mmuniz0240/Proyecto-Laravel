@extends('layouts.home')

@section('content')
    <div class="container py-5 text-white">
        <h2 class="mb-4">Editar Usuario: {{ $user->name }}</h2>

        <form action="{{ route('admin_users_update', $user) }}" method="POST"
            class="bg-dark p-4 rounded border border-secondary">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nombre</label>
                <input type="text" name="name" class="form-control bg-black text-white @error('name') is-invalid @enderror"
                    value="{{ old('name', $user->name) }}">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email"
                    class="form-control bg-black text-white @error('email') is-invalid @enderror"
                    value="{{ old('email', $user->email) }}">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <!-- Subscription Details (Read-Only) -->
            <div class="mb-4 p-3 border border-secondary rounded bg-dark">
                <h5 class="text-white mb-3">Información de Suscripción</h5>
                @if($user->subscription)
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label text-muted small">Plan</label>
                            <input type="text" class="form-control bg-black text-white border-secondary"
                                value="{{ $user->subscription->plan }}" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted small">Estado</label>
                            <input type="text" class="form-control bg-black text-white border-secondary text-uppercase"
                                value="{{ $user->subscription->status }}" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted small">Fecha Inicio</label>
                            <input type="text" class="form-control bg-black text-white border-secondary"
                                value="{{ $user->subscription->start_date }}" readonly>
                        </div>
                    </div>
                @else
                    <p class="text-white-50 m-0">Este usuario no tiene una suscripción activa.</p>
                @endif
            </div>

            <div class="mb-3 form-check form-switch">
                <input class="form-check-input" type="checkbox" id="isAdmin" name="isAdmin" value="1" {{ old('isAdmin', $user->isAdmin) ? 'checked' : '' }}>
                <label class="form-check-label" for="isAdmin">Es Administrador</label>
            </div>

            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="{{ route('admin_users_index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
@endsection