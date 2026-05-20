@extends('layouts.home')

@section('content')
    <div style="position: relative; min-height: 80vh;">
        <!-- Hero Background -->
        @php
            $bgImage = Str::startsWith($stream->cover_img, 'http') ? $stream->cover_img : asset('storage/' . $stream->cover_img);
        @endphp
        <div style="
                            background-image: url('{{ $bgImage }}');
                            background-size: cover;
                            background-position: center top;
                            position: absolute;
                            top: 0;
                            left: 0;
                            width: 100%;
                            height: 80vh;
                            z-index: -1;
                            mask-image: linear-gradient(to bottom, rgba(0,0,0,1) 50%, rgba(0,0,0,0));
                            -webkit-mask-image: linear-gradient(to bottom, rgba(0,0,0,1) 50%, rgba(0,0,0,0));
                        ">
            <div style="
                                position: absolute;
                                top: 0;
                                left: 0;
                                width: 100%;
                                height: 100%;
                                background: linear-gradient(to right, #121212 10%, rgba(18,18,18,0.8) 50%, rgba(18,18,18,0) 100%);
                            ">
            </div>
            <div style="
                                position: absolute;
                                bottom: 0;
                                left: 0;
                                width: 100%;
                                height: 200px;
                                background: linear-gradient(to top, #121212, transparent);
                            ">
            </div>
        </div>

        <!-- Content Overlay -->
        <div class="container py-5">
            <div class="col-lg-6 mt-5 pt-5">
                <h1 class="display-3 fw-bold text-white mb-3">{{ $stream->title }}</h1>
                <div class="d-flex align-items-center gap-3 mb-4 text-white-50">
                    <span class="badge bg-secondary">{{ $stream->isMovie ? 'Película' : 'Serie' }}</span>
                    <span>2023</span>
                    <span>{{ $stream->category->name ?? 'General' }}</span>
                </div>
                <p class="lead text-white mb-5" style="max-width: 600px;">{{ $stream->description }}</p>

                <div class="d-flex gap-3">
                    <a href="{{ route('stream_watch', $stream->id) }}"
                        class="btn btn-light btn-lg rounded-pill px-5 fw-bold">
                        &#9658; Reproducir
                    </a>

                    <form action="{{ route('stream_favorite', $stream->id) }}" method="POST">
                        @csrf
                        @php
                            $isFavorite = \App\Models\Favorite::where('user_id', Auth::id())
                                ->where('stream_id', $stream->id)
                                ->exists();
                        @endphp
                        <button type="submit"
                            class="btn btn-lg rounded-circle d-flex align-items-center justify-content-center border-secondary"
                            style="width: 50px; height: 50px; background: rgba(255,255,255,0.1); color: {{ $isFavorite ? '#ffc107' : 'white' }};"
                            title="{{ $isFavorite ? 'Quitar de Favoritos' : 'Añadir a Favoritos' }}">
                            <i class="{{ $isFavorite ? 'fas' : 'far' }} fa-star fa-lg"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Episodes Section (Only for Series) -->
    @if (!$stream->isMovie && $stream->episodes->count() > 0)
        <div class="container pb-5">
            <h3 class="mb-4 sticky-top py-2 text-white">Episodios</h3>
            <div class="row">
                <div class="col-md-12">
                    <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                        @foreach ($stream->episodes->groupBy('season_number') as $season => $episodes)
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ $loop->first ? 'active' : '' }} text-white" id="season-{{ $season }}-tab"
                                    data-bs-toggle="pill" data-bs-target="#season-{{ $season }}" type="button" role="tab"
                                    aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                                    Temporada {{ $season }}
                                </button>
                            </li>
                        @endforeach
                    </ul>
                    <div class="tab-content" id="pills-tabContent">
                        @foreach ($stream->episodes->groupBy('season_number') as $season => $episodes)
                            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="season-{{ $season }}"
                                role="tabpanel">
                                <div class="list-group list-group-flush">
                                    @foreach ($episodes as $episode)
                                        <a href="{{ route('stream_watch', ['id' => $stream->id, 'episode_id' => $episode->id]) }}"
                                            class="list-group-item list-group-item-action bg-transparent text-white border-secondary d-flex align-items-center gap-3 py-3">
                                            <div class="fs-4 text-white-50 ms-2">{{ $episode->episode_number }}</div>
                                            <div class="flex-grow-1">
                                                <h5 class="mb-1">{{ $episode->title }}</h5>
                                                <p class="mb-0 small text-white-50">{{ Str::limit($episode->description, 150) }}</p>
                                            </div>
                                            <div class="text-white-50">
                                                &#9658;
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif


    <!-- Recommendations Section -->
    @if(isset($related_streams) && $related_streams->count() > 0)
        <div class="container pb-5">
            <h3 class="mb-4 text-white">Recomendaciones</h3>
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-4">
                @foreach($related_streams as $related)
                    <div class="col">
                        <div class="movie-item bg-transparent" style="cursor: pointer;"
                            onclick="window.location='{{ route('stream_show', $related->id) }}'">
                            <div class="position-relative hover-scale">
                                <img src="{{ Str::startsWith($related->cover_img, 'http') ? $related->cover_img : asset('storage/' . $related->cover_img) }}"
                                    class="w-100 rounded" style="aspect-ratio: 2/3; object-fit: cover;" alt="{{ $related->title }}">
                            </div>
                            <h6 class="text-white mt-2 mb-0 text-truncate">{{ $related->title }}</h6>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
@endsection