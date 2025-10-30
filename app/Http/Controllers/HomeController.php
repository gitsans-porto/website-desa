<?php

namespace App\Http\Controllers;

use App\Models\VillageProfile;
use App\Models\Post;
use App\Models\Apparatus;

class HomeController extends Controller
{
    public function index()
    {
        $profile = VillageProfile::first();
        $latestNews = Post::where('is_published', true)->latest()->take(3)->get();
        return view('home', compact('profile', 'latestNews'));
    }

    public function berita()
    {
        $posts = Post::where('is_published', true)->latest()->paginate(6);
        return view('berita.index', compact('posts'));
    }

    public function profil()
    {
        $profile = VillageProfile::first();
        return view('profil', compact('profile'));
    }

    public function pemerintahan()
    {
        $apparatuses = Apparatus::orderBy('order')->get();
        return view('pemerintahan', compact('apparatuses'));
    }
}
