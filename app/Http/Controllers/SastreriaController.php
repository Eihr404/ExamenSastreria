<?php

namespace App\Http\Controllers;

use App\Models\Sastreria;
use Illuminate\Http\Request;

class SastreriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sastrerias = Sastreria::getSastrerias();
        return view('prendas.index', compact('sastrerias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('prendas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'cedula' => 'required|max:10',
            'tipo' => 'required',
            'arreglo' => 'required',
            'estado' => 'required',
        ]);

        Sastreria::create($request->all());

        return redirect()->route('sastreria.index')
            ->with('success','Prenda registrada corrrectamente.');

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sastreria $sastreria)
    {
        return view('prendas.edit', compact('sastreria'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sastreria $sastreria)
    {
        $request -> validate([
            'cedula' => 'required|max:10',
            'tipo' => 'required',
            'arreglo' => 'required',
            'estado' => 'required',
        ]);

        $sastreria->update($request->all());

        return redirect()->route('sastreria.index')
            ->with('success','Prenda actualizada correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sastreria $sastreria)
    {
        $sastreria->update([
            'fechaEntrega' => now()->format('Y-m-d')
        ]);

        return redirect()->route('sastreria.index')
            ->with('success', 'Salida registrada correctamente');
    }
}
