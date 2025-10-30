<?php

namespace App\Http\Controllers;

use App\Models\Post;

class PostController extends Controller
{
    public function __invoke(Post $post)
    {
        // Pastikan post yang diakses sudah dipublikasi
        if (!$post->is_published) {
            abort(404);
        }
        return view('berita.show', compact('post'));
    }
}
