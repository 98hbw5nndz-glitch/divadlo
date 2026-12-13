<?php

namespace App\Http\Controllers;

use App\Models\Showing;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function create(Showing $showing)
    {
        return view('objednavka', ['showing' => $showing]);
    }

    public function store(Request $request, Showing $showing)
    {
        // validace na serveru, při chybě se vrátí zpět na formulář
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'tickets' => 'required|integer|min:1|max:10',
        ], [
            'name.required' => 'Vyplňte jméno.',
            'email.required' => 'Vyplňte e-mail.',
            'email.email' => 'E-mail nemá správný tvar.',
            'tickets' => 'Počet vstupenek musí být číslo od 1 do 10.',
        ]);

        $showing->orders()->create($data);

        return redirect('/program')->with('message', 'Objednávka byla přijata.');
    }
}
