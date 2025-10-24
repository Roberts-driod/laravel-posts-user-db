<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    // Norāda, ka šis modelis izmanto esošo 'posts' tabulu datubāzē 'blog'
    protected $connection = 'mysql';  // Šī līnija nodrošina, ka izmantos `mysql` savienojumu
    protected $table = 'posts';  // Definē tabulu nosaukumu
    protected $fillable = ['title', 'content', 'user_id'];  // Atļauj pievienot vērtības šajos laukos
}
