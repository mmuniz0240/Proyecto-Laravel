@extends('layouts.home')

@section('content')
    <div class="container py-5 text-white">
        <h2 class="mb-4">Nueva Película / Serie</h2>

        <form action="{{ route('admin_movies_store') }}" method="POST" enctype="multipart/form-data"
            class="bg-dark p-4 rounded border border-secondary">
            @csrf

            <div class="mb-3">
                <label class="form-label">Título</label>
                <input type="text" name="title"
                    class="form-control bg-black text-white @error('title') is-invalid @enderror"
                    value="{{ old('title') }}">
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Descripción</label>
                <textarea name="description"
                    class="form-control bg-black text-white @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Categoría</label>
                    <select name="category_id"
                        class="form-select bg-black text-white @error('category_id') is-invalid @enderror">
                        <option value="">Selecciona una categoría</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tipo</label>
                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" name="isMovie" value="1" id="isMovie" {{ old('isMovie') ? 'checked' : '' }}>
                        <label class="form-check-label" for="isMovie">Es una Película (Desmarcar para Serie)</label>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Imagen de Portada</label>
                <input type="file" name="cover_img"
                    class="form-control bg-black text-white @error('cover_img') is-invalid @enderror">
                @error('cover_img') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Video (Opcional si es serie)</label>
                <input type="file" name="video"
                    class="form-control bg-black text-white @error('video') is-invalid @enderror">
                @error('video') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="{{ route('admin_movies_index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
@endsection