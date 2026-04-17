<?php

namespace App\Http\Controllers;

use App\Models\Exercici;
use App\Models\Muscul;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExerciciController extends Controller
{
    public function index()
    {
        $exercicis = Exercici::where('user_id', Auth::id())->with('muscul')->get();
        return view('exercicis.index', compact('exercicis'));
    }

    public function create()
    {
        $musculs = Muscul::all();
        return view('exercicis.create', compact('musculs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'         => 'required|max:100',
            'muscul_id'   => 'required|exists:musculs,id',
            'series'      => 'required|integer|min:1',
            'repeticions' => 'required|integer|min:1',
            'descripcio'  => 'nullable|max:500',
        ]);

        Exercici::create([
            'user_id'     => Auth::id(),
            'muscul_id'   => $request->muscul_id,
            'nom'         => $request->nom,
            'descripcio'  => $request->descripcio,
            'series'      => $request->series,
            'repeticions' => $request->repeticions,
        ]);

        return redirect()->route('exercicis.index')->with('success', 'Exercici creat correctament.');
    }

    public function edit(Exercici $exercici)
    {
        $this->authorize('update', $exercici);
        $musculs = Muscul::all();
        return view('exercicis.edit', compact('exercici', 'musculs'));
    }

    public function update(Request $request, Exercici $exercici)
    {
        $this->authorize('update', $exercici);

        $request->validate([
            'nom'         => 'required|max:100',
            'muscul_id'   => 'required|exists:musculs,id',
            'series'      => 'required|integer|min:1',
            'repeticions' => 'required|integer|min:1',
            'descripcio'  => 'nullable|max:500',
        ]);

        $exercici->update($request->all());
        return redirect()->route('exercicis.index')->with('success', 'Exercici actualitzat correctament.');
    }

    public function destroy(Exercici $exercici)
    {
        $this->authorize('update', $exercici);
        $exercici->delete();
        return redirect()->route('exercicis.index')->with('success', 'Exercici eliminat correctament.');
    }
}