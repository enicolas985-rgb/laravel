<?php

namespace App\Http\Controllers;

use App\Models\Zonas;
use Illuminate\Http\Request;

class ZonasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $zonas =Zonas::all();
        return view('zonas.index',compact('zonas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('zonas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom_zona' => 'required|string|max:255',
        ]);

        Zonas::create($validated);

        return redirect()->route('zona.create')
            ->with('success', 'Zona registrada con éxito');
    }

    /**
     * Display the specified resource.
     */
    public function show(Zonas $zonas)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Zonas $zonas)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Zonas $zonas)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Zonas $zonas)
    {
        //
    }
}
