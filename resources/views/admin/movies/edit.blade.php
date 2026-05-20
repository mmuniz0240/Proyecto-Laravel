@extends('layouts.home')

@section('content')
    <div class="container py-5 text-white">
        <h2 class="mb-4">Editar Contenido: {{ $stream->title }}</h2>

        <form action="{{ route('admin_movies_update', $stream) }}" method="POST" enctype="multipart/form-data"
            class="bg-dark p-4 rounded border border-secondary">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label text-white">Título</label>
                <input type="text" name="title"
                    class="form-control bg-dark text-white border-secondary @error('title') is-invalid @enderror"
                    value="{{ old('title', $stream->title) }}">
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label text-white">Descripción</label>
                <textarea name="description"
                    class="form-control bg-dark text-white border-secondary @error('description') is-invalid @enderror">{{ old('description', $stream->description) }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label text-white">Categoría</label>
                    <select name="category_id"
                        class="form-select bg-dark text-white border-secondary @error('category_id') is-invalid @enderror">
                        <option value="">Selecciona una categoría</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $stream->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label text-white">Tipo</label>
                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input bg-secondary border-secondary" type="checkbox" name="isMovie"
                            value="1" id="isMovie" {{ old('isMovie', $stream->isMovie) ? 'checked' : '' }}>
                        <label class="form-check-label text-white" for="isMovie">Es una Película (Desmarcar para
                            Serie)</label>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label text-white">Imagen de Portada (Dejar vacío para mantener la actual)</label>
                @if($stream->cover_img)
                    <div class="mb-2">
                        <img src="{{ Str::startsWith($stream->cover_img, 'http') ? $stream->cover_img : asset('storage/' . $stream->cover_img) }}"
                            class="img-thumbnail bg-dark border-secondary" style="height: 100px;">
                    </div>
                @endif
                <input type="file" name="cover_img"
                    class="form-control bg-dark text-white border-secondary @error('cover_img') is-invalid @enderror">
                @error('cover_img') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label text-white">Video (Dejar vacío para mantener el actual)</label>
                <input type="file" name="video"
                    class="form-control bg-dark text-white border-secondary @error('video') is-invalid @enderror">
                @error('video') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="{{ route('admin_movies_index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
@endsection