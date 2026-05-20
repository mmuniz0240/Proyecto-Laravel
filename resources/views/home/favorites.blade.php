@extends('layouts.home')

@section('content')
    <div class="container py-5">
        <h1 class="fw-bold mb-4">Favoritos</h1>

        <div class="d-flex gap-3 mb-5">
            <div class="dropdown">
                <button class="btn btn-outline-light dropdown-toggle px-4 rounded-0" type="button" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    {{ $categories->firstWhere('id', request('category_id'))->name ?? 'Categoría' }}
                </button>
                <ul class="dropdown-menu dropdown-menu-dark">
                    <li><a class="dropdown-item"
                            href="{{ route('home_favorites', request()->except('category_id')) }}">Todas</a></li>
                    @foreach($categories as $category)
                        <li>
                            <a class="dropdown-item"
                                href="{{ route('home_favorites', array_merge(request()->query(), ['category_id' => $category->id])) }}">
                                {{ $category->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="dropdown">
                <button class="btn btn-outline-light dropdown-toggle px-4 rounded-0" type="button" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    @if(request('isMovie') === '1') Película
                    @elseif(request('isMovie') === '0') Serie
                    @else Tipo
                    @endif
                </button>
                <ul class="dropdown-menu dropdown-menu-dark">
                    <li><a class="dropdown-item"
                            href="{{ route('home_favorites', request()->except('isMovie')) }}">Todos</a></li>
                    <li><a class="dropdown-item"
                            href="{{ route('home_favorites', array_merge(request()->query(), ['isMovie' => '1'])) }}">Película</a>
                    </li>
                    <li><a class="dropdown-item"
                            href="{{ route('home_favorites', array_merge(request()->query(), ['isMovie' => '0'])) }}">Serie</a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-4">
            @forelse($favorites as $movie)
                <div class="col">
                    <div class="movie-item" style="cursor: pointer;"
                        onclick="window.location='{{ route('stream_show', $movie->id) }}'">
                        <div class="card bg-transparent text-white border-0 h-100 hover-scale">
                            <div class="overflow-hidden border border-secondary position-relative">
                                <img src="{{ Str::startsWith($movie->cover_img, 'http') ? $movie->cover_img : asset('storage/' . $movie->cover_img) }}"
                                    class="card-img-top" style="aspect-ratio: 2/3; object-fit: cover;"
                                    alt="{{ $movie->title }}">
                                @if(!$movie->isMovie)
                                    <span class="position-absolute top-0 end-0 badge bg-primary m-2">Serie</span>
                                @endif
                            </div>
                            <div class="card-body p-2">
                                <h6 class="card-title text-truncate">{{ $movie->title }}</h6>
                                <p class="card-text text-white-50 small">{{ $movie->year ?? '2023' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-white-50">
                    <p class="fs-4">No tienes favoritos aún.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection