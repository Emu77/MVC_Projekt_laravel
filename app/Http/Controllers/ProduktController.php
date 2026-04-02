<?php

namespace App\Http\Controllers;

use App\Models\Produkt;
use Illuminate\Http\Request;

class ProduktController extends Controller
{
    public function index()
    {
        $produkte = Produkt::all();
        return view('produkte.index', compact('produkte'));
    }

    public function create()
    {
        return view('produkte.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'preis' => 'required|numeric|min:0',
        ]);

        Produkt::create($request->only('name', 'preis'));

        return redirect()->route('produkte.index')->with('success', 'Produkt erfolgreich erstellt!');
    }

    public function edit($id)
    {
        $produkt = Produkt::findOrFail($id);
        return view('produkte.edit', compact('produkt'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'preis' => 'required|numeric|min:0',
        ]);

        $produkt = Produkt::findOrFail($id);
        $produkt->update($request->only('name', 'preis'));

        return redirect()->route('produkte.index')->with('success', 'Produkt erfolgreich aktualisiert!');
    }

    public function destroy($id)
    {
        $produkt = Produkt::findOrFail($id);
        $produkt->delete();

        return redirect()->route('produkte.index')->with('success', 'Produkt erfolgreich gelöscht!');
    }
}