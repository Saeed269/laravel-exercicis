<?php

namespace App\Http\Controllers;

use App\Models\Muscul;
use Illuminate\Http\Request;

class MusculController extends Controller
{
    public function index()
    {
        $musculs = Muscul::all();
        return view('musculs.index', compact('musculs'));
    }

    public function create()
    {
        return view('musculs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|max:100',
        ]);

        Muscul::create($request->all());
        return redirect()->route('musculs.index')->with('success', 'Múscul creat correctament.');
    }

    public function edit(Muscul $muscul)
    {
        return view('musculs.edit', compact('muscul'));
    }

    public function update(Request $request, Muscul $muscul)
    {
        $request->validate([
            'nom' => 'required|max:100',
        ]);

        $muscul->update($request->all());
        return redirect()->route('musculs.index')->with('success', 'Múscul actualitzat correctament.');
    }

    public function destroy(Muscul $muscul)
    {
        $muscul->delete();
        return redirect()->route('musculs.index')->with('success', 'Múscul eliminat correctament.');
    }
}