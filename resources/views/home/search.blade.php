@extends('layouts.home')

@section('content')
    <div class="container py-5">
        <h2 class="mb-4 text-white">Búsqueda Avanzada</h2>

        <!-- Advanced Search Form -->
        <form action="{{ route('home_search') }}" method="GET" class="mb-5 p-4 border border-secondary rounded bg-dark">
            <div class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control bg-black text-white border-secondary"
                        placeholder="Buscar por título..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="category_id" class="form-select bg-black text-white border-secondary">
                        <option value="">Todas las categorías</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="isMovie" class="form-select bg-black text-white border-secondary">
                        <option value="">Todos los tipos</option>
                        <option value="1" {{ request('isMovie') === '1' ? 'selected' : '' }}>Películas</option>
                        <option value="0" {{ request('isMovie') === '0' ? 'selected' : '' }}>Series</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Buscar</button>
                </div>
            </div>
        </form>

        <h3 class="mb-4 text-white">Resultados ({{ $streams->count() }})</h3>

        <div class="d-flex flex-wrap gap-4">
            @forelse ($streams as $movie)
                <div class="movie-item" style="width: 200px; cursor: pointer;"
                    onclick="window.location='{{ route('stream_show', $movie->id) }}'">
                    <div class="card bg-transparent text-white border-0 hover-scale" style="width: 100%;">
                        <div class="overflow-hidden border border-secondary position-relative">
                            <img src="{{ Str::startsWith($movie->cover_img, 'http') ? $movie->cover_img : asset('storage/' . $movie->cover_img) }}"
                                class="card-img-top rounded movie-card-img" style="aspect-ratio: 2/3; object-fit: cover;"
                                alt="{{ $movie->title }}">
                            @if(!$movie->isMovie)
                                <span class="position-absolute top-0 end-0 badge bg-primary m-2">Serie</span>
                            @endif
                        </div>
                        <div class="card-body p-2">
                            <h6 class="card-title text-truncate text-center">{{ $movie->title }}</h6>
                        </div>
                    </div>
                </div>
            @empty
                <div class="w-100 text-center text-white-50 mt-5">
                    <h3>No se encontraron resultados</h3>
                    <p>Intenta con otros criterios de búsqueda.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection