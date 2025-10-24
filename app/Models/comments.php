<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = ['post_id', 'author', 'content'];

    // Post, pie kura pieder šis komentārs (One-to-Many Inverse)
    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
