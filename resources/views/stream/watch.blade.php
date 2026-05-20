<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Viendo: {{ $stream->title }}</title>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="watch-page-body">
    <a href="{{ route('stream_show', $stream->id) }}" class="back-button">
        &larr; Volver
    </a>

    <div class="player-container">
        @if (str_contains($videoUrl, 'http'))
            <iframe src="{{ $videoUrl }}" allowfullscreen allow="autoplay"></iframe>
        @else
            <video controls autoplay>
                <source src="{{ asset('storage/' . $videoUrl) }}" type="video/mp4">
                Tu navegador no soporta video HTML5.
            </video>
        @endif
    </div>
</body>

</html>