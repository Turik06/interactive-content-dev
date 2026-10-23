<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Главная страница приложения.
     */
    public function home()
    {
        return view('home');
    }

    /**
     * Страница «О проекте» / об авторе.
     */
    public function about()
    {
        return view('about');
    }
}
