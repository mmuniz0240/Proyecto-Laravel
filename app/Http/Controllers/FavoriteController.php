<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Stream;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function index(Request $request)
    {
        $query = Favorite::where('user_id', Auth::id())
            ->with('stream');

        // Filter by Category
        if ($request->has('category_id') && $request->category_id != '') {
            $query->whereHas('stream', function ($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

        // Filter by Type (Movie/Series)
        if ($request->has('isMovie') && $request->isMovie != '') {
            $query->whereHas('stream', function ($q) use ($request) {
                $q->where('isMovie', $request->isMovie);
            });
        }

        $favorites = $query->get()->pluck('stream');

        $categories = \App\Models\Category::all();

        return view('home.favorites', compact('favorites', 'categories'));
    }

    public function toggle($stream_id)
    {
        $user = Auth::user();
        $stream = Stream::findOrFail($stream_id);

        $favorite = Favorite::where('user_id', $user->id)
            ->where('stream_id', $stream->id)
            ->first();

        if ($favorite) {
            $favorite->delete();
            $message = 'Eliminado de favoritos';
        } else {
            Favorite::create([
                'user_id' => $user->id,
                'stream_id' => $stream->id
            ]);
            $message = 'Añadido a favoritos';
        }

        return back()->with('success', $message);
    }
}
