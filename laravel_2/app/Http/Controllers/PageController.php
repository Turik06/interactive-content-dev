<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Developer;
use App\Models\Genre;

class PageController extends Controller
{
    public function home()
    {
        $gamesCount = Game::published()->count();
        $developersCount = Developer::count();
        $genresCount = Genre::count();
        $recentGames = Game::published()->with(['developer', 'genres'])->recent()->take(3)->get();

        return view('home', compact('gamesCount', 'developersCount', 'genresCount', 'recentGames'));
    }

    public function about()
    {
        return view('about');
    }
}
