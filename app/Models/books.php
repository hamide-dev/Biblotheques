<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class books extends Model
{
    protected $fillable = [
        'title',
        'author',
        'description',
        'genre',
        'publisher',
        'publication_year',
        'total_copies',
        'available_copies',
        'language',
        'cover_image',
        'status',
    ];

    public function getSlug()
    {
        return Str::slug($this->title);
    }
}
