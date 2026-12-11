<?php

namespace App\Http\Controllers;

use App\Models\Actor;

class ActorController extends Controller
{
    public function index()
    {
        $actors = Actor::all();

        return view('herci.index', ['actors' => $actors]);
    }

    public function show(Actor $actor)
    {
        return view('herci.show', ['actor' => $actor]);
    }
}
