<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // Parāda visus postus
    public function index()
    {
        // Iegūst visus postus no 'posts' tabulas
        $posts = Post::all();

        // Atgriež skatu ar visiem postiem
        return view('posts.index', compact('posts'));
    }

    // Saglabā jaunu postu
    public function store(Request $request)
    {
        // Validē datus
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        // Izveido jaunu postu
        Post::create([
            'title' => $request->title,
            'content' => $request->content,
            'user_id' => 1,  // Pievieno lietotāju ar ID 1
        ]);

        // Atgriežas uz postu sarakstu
        return redirect()->route('posts.index');
    }

    // Dzēš konkrētu postu
    public function destroy($id)
    {
        // Atrod postu un dzēš
        $post = Post::findOrFail($id);
        $post->delete();

        // Atgriežas uz postu sarakstu
        return redirect()->route('posts.index');
    }
}

