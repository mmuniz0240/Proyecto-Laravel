@extends('layouts.home')

@section('content')
    <div class="content">
        <div class="content">
            @php
                // $streams is passed from controller
                $carouselMovies = $streams->count() >= 5 ? $streams->random(5) : $streams;
            @endphp
            <div id="carouselMovies" class="carousel slide mb-5" data-bs-ride="carousel" data-bs-interval="5000">
                <div class="carousel-inner rounded">
                    @foreach ($carouselMovies as $movie)
                        <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                            <img src="{{ Str::startsWith($movie->cover_img, 'http') ? $movie->cover_img : asset('storage/' . $movie->cover_img) }}"
                                class="d-block w-100 carousel-img"
                                style="aspect-ratio: 16/9; object-fit: cover; object-position: center;"
                                alt="{{ $movie->title }}">
                            <div class="carousel-caption">
                                <h5>{{ $movie->title }}</h5>
                                <p>{{ Str::limit($movie->description, 100) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselMovies" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselMovies" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>

            <!-- Category Filter Section -->
            <div class="d-flex justify-content-center mb-4 gap-2">
                <a href="{{ route('home_list') }}"
                    class="category-link btn btn-outline-light btn-sm rounded-pill {{ !request('category') ? 'active' : '' }}">Todo</a>
                @foreach(\App\Models\Category::all() as $cat)
                    <a href="{{ route('home_list', ['category' => $cat->id]) }}"
                        class="category-link btn btn-outline-light btn-sm rounded-pill {{ request('category') == $cat->id ? 'active' : '' }}"
                        data-id="{{ $cat->id }}">{{ $cat->name }}</a>
                @endforeach
            </div>

            <div class="container position-relative">
                <div id="movieScroll" class="d-flex flex-nowrap overflow-x-auto gap-4 py-5"
                    style="scroll-behavior: smooth;">
                    @include('home.partials.movie_grid')
                </div>
                <button id="scrollPrev" class="carousel-control-prev scroll-control prev" type="button">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button id="scrollNext" class="carousel-control-next scroll-control next" type="button">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
@endsection