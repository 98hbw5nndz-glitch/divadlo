<?php

namespace App\Http\Controllers;

use App\Models\Showing;

class ShowingController extends Controller
{
    public function index()
    {
        // jen nadcházející termíny
        $showings = Showing::where('starts_at', '>=', now())->orderBy('starts_at')->get();

        return view('program', ['showings' => $showings]);
    }
}
