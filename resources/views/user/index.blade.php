@extends('layouts.home')

@section('content')
    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-md-12 text-center">
                <img src="https://ui-avatars.com/api/?name={{ $user->name }}&background=E50914&color=fff&size=200"
                    alt="{{ $user->name }}" class="rounded-circle mb-3 border border-4 border-secondary">
                <h1 class="text-white">{{ $user->name }}</h1>
                <p class="text-white-50">{{ $user->email }}</p>
                <a href="{{ route('profile_edit') }}" class="btn btn-outline-light btn-sm mt-2">
                    <i class="fas fa-cog me-2"></i>Configuración de Cuenta
                </a>
            </div>
        </div>

        <h3 class="text-white mb-4 border-bottom border-secondary pb-2">Historial de Visualización</h3>

        @if($views->count() > 0)
            <div class="row row-cols-2 row-cols-md-4 row-cols-lg-5 g-4">
                @foreach ($views as $view)
                    <div class="col">
                        <div class="card h-100 bg-transparent border-0">
                            <div class="position-relative">
                                @php
                                    $coverImg = Str::startsWith($view->stream->cover_img, 'http')
                                        ? $view->stream->cover_img
                                        : asset('storage/' . $view->stream->cover_img);
                                @endphp
                                <img src="{{ $coverImg }}" class="card-img-top rounded" alt="{{ $view->stream->title }}"
                                    style="aspect-ratio: 2/3; object-fit: cover; cursor: pointer;"
                                    onclick="window.location='{{ route('stream_show', $view->stream->id) }}'">
                                <div class="position-absolute bottom-0 start-0 w-100 p-2 bg-gradient-to-t-black">
                                    <small class="text-white-50 ms-1">{{ $view->created_at->diffForHumans() }}</small>
                                </div>
                            </div>
                            <h6 class="mt-2 text-white text-truncate">{{ $view->stream->title }}</h6>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5">
                <p class="text-white-50 fs-5">Aún no has visto ningún contenido.</p>
                <a href="{{ route('home_list') }}" class="btn btn-primary">Explorar Catálogo</a>
            </div>
        @endif
    </div>
@endsection