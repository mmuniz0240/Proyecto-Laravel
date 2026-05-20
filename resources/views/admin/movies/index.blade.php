@extends('layouts.home')

@section('content')
    <div class="container py-5 text-white">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Gestión de Películas y Series</h2>
            <a href="{{ route('admin_movies_create') }}" class="btn btn-primary">Nueva Película/Serie</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-dark table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Categoría</th>
                        <th>Tipo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($streams as $stream)
                        <tr>
                            <td>{{ $stream->id }}</td>
                            <td>{{ $stream->title }}</td>
                            <td>{{ $stream->category->name }}</td>
                            <td>{{ $stream->isMovie ? 'Película' : 'Serie' }}</td>
                            <td>
                                <a href="{{ route('admin_movies_edit', $stream) }}" class="btn btn-sm btn-warning">Editar</a>
                                <form action="{{ route('admin_movies_destroy', $stream) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('¿Estás seguro?')">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-4 custom-pagination-container">
            {{ $streams->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection