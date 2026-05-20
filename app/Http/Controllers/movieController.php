<?php

namespace App\Http\Controllers;

use App\Models\Stream;
use App\Models\Episode;
use Illuminate\Support\Facades\Storage;

class movieController extends Controller
{
    public function list()
    {
        $query = Stream::query();

        if (request('category')) {
            $query->where('category_id', request('category'));
        }

        $streams = $query->get();

        if (request()->ajax()) {
            return view('home.partials.movie_grid')->with('streams', $streams);
        }

        return view('home.list')->with('streams', $streams);
    }


    public function search()
    {
        $query = Stream::query();

        if (request('search')) {
            $query->where('title', 'like', '%' . request('search') . '%');
        }

        if (request('category_id')) {
            $query->where('category_id', request('category_id'));
        }

        if (request('isMovie') !== null) {
            $query->where('isMovie', request('isMovie'));
        }

        $streams = $query->get();
        $categories = \App\Models\Category::all();

        return view('home.search', compact('streams', 'categories'));
    }

    public function show($id)
    {
        $stream = Stream::with('episodes')->findOrFail($id);


        $related_streams = Stream::where('category_id', $stream->category_id)
            ->where('id', '!=', $id)
            ->inRandomOrder()
            ->limit(5)
            ->get();

        return view('stream.show', compact('stream', 'related_streams'));
    }

    public function watch($id, $episode_id = null)
    {
        $stream = Stream::findOrFail($id);


        if (\Illuminate\Support\Facades\Auth::check()) {
            \App\Models\View::firstOrCreate([
                'user_id' => \Illuminate\Support\Facades\Auth::id(),
                'stream_id' => $stream->id
            ]);
        }

        $videoUrl = $stream->video_url;

        if (!$stream->isMovie && $episode_id) {
            $episode = Episode::where('stream_id', $id)->where('id', $episode_id)->firstOrFail();
            $videoUrl = $episode->video_url ?? $stream->video_url;
            return view('stream.watch', compact('stream', 'videoUrl', 'episode'));
        }

        return view('stream.watch', compact('stream', 'videoUrl'));
    }
}
