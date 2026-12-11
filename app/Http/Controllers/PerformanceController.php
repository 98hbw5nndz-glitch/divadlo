<?php

namespace App\Http\Controllers;

use App\Models\Performance;

class PerformanceController extends Controller
{
    public function index()
    {
        $performances = Performance::all();

        return view('predstaveni.index', ['performances' => $performances]);
    }

    // představení se najde podle id v URL, pokud není, vrátí 404
    public function show(Performance $performance)
    {
        $showings = $performance->showings()->where('starts_at', '>=', now())->get();

        return view('predstaveni.show', ['performance' => $performance, 'showings' => $showings]);
    }
}
