<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Episode extends Model
{
    protected $fillable = [
        'stream_id',
        'title',
        'description',
        'season_number',
        'episode_number',
    ];

    public function stream()
    {
        return $this->belongsTo(Stream::class);
    }
}
