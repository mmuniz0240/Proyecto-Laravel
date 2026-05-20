<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stream extends Model
{
    protected $fillable = [
        'category_id',
        'title',
        'description',
        'video_url',
        'cover_img',
        'isMovie',
    ];
    public function episodes()
    {
        return $this->hasMany(Episode::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
