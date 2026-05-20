@foreach ($streams as $movie)
    <div class="movie-item" style="min-width: 200px; cursor: pointer;"
        onclick="window.location='{{ route('stream_show', $movie->id) }}'">
        <div class="card bg-transparent text-white border-0" style="width: 100%;">
            <div class="overflow-hidden border border-secondary position-relative hover-scale">
                <img src="{{ Str::startsWith($movie->cover_img, 'http') ? $movie->cover_img : asset('storage/' . $movie->cover_img) }}"
                    class="card-img-top" style="aspect-ratio: 2/3; object-fit: cover;" alt="{{ $movie->title }}">
                @if(!$movie->isMovie) <span class="position-absolute top-0 end-0 badge bg-primary m-2">Serie</span>
                @endif
                <div
                    class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center bg-dark bg-opacity-50 opacity-0 hover-opacity-100 transition-opacity">
                    <i class="fas fa-play-circle fa-3x text-white"></i>
                </div>
            </div>
            <div class="card-body p-2">
                <h6 class="card-title text-truncate">{{ $movie->title }}</h6>
                <p class="card-text text-white-50 small">{{ $movie->year ?? '2023' }}</p>
            </div>
        </div>
    </div>
@endforeach