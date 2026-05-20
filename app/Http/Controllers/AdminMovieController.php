<?php

namespace App\Http\Controllers;

use App\Models\Stream;
use App\Models\Category;
use App\Http\Requests\StoreMovieRequest;
use App\Http\Requests\UpdateMovieRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminMovieController extends Controller
{
    public function index()
    {
        $streams = Stream::with('category')->latest()->paginate(10);
        return view('admin.movies.index', compact('streams'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.movies.create', compact('categories'));
    }

    public function store(StoreMovieRequest $request)
    {
        $data = $request->validated();


        if ($request->hasFile('cover_img')) {
            $data['cover_img'] = $request->file('cover_img')->store('cover', 'public');
        }

        if ($request->hasFile('video')) {
            $data['video_url'] = $request->file('video')->store('streams', 'public');
        }


        $data['isMovie'] = $request->boolean('isMovie');

        $stream = Stream::create($data);


        if (!$stream->isMovie) {
            for ($s = 1; $s <= 2; $s++) {
                for ($e = 1; $e <= 5; $e++) {
                    \App\Models\Episode::create([
                        'stream_id' => $stream->id,
                        'title' => "Capítulo $e: " . $stream->title,
                        'description' => "Esta es la descripción para la temporada $s episodio $e de la serie " . $stream->title . ".",
                        'season_number' => $s,
                        'episode_number' => $e,
                    ]);
                }
            }
        }

        return redirect()->route('admin_movies_index')->with('success', 'Contenido creado correctamente.');
    }

    public function edit(Stream $stream)
    {
        $categories = Category::all();
        return view('admin.movies.edit', compact('stream', 'categories'));
    }

    public function update(UpdateMovieRequest $request, Stream $stream)
    {
        $data = $request->validated();

        if ($request->hasFile('cover_img')) {

            if ($stream->cover_img && Storage::disk('public')->exists($stream->cover_img)) {
                Storage::disk('public')->delete($stream->cover_img);
            }
            $data['cover_img'] = $request->file('cover_img')->store('cover', 'public');
        }


        if ($request->hasFile('video')) {
            if ($stream->video_url && Storage::disk('public')->exists($stream->video_url)) {
                Storage::disk('public')->delete($stream->video_url);
            }
            $data['video_url'] = $request->file('video')->store('streams', 'public');
        }

        $data['isMovie'] = $request->boolean('isMovie');

        $stream->update($data);

        return redirect()->route('admin_movies_index')->with('success', 'Contenido actualizado correctamente.');
    }

    public function destroy(Stream $stream)
    {
        $stream->delete();
        return redirect()->route('admin_movies_index')->with('success', 'Contenido eliminado.');
    }
}
