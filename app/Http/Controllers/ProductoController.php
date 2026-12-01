<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

use App\Http\Requests\ProductoRequest;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource
     */
    public function index(Request $request)
    {
        return $request->query();   
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('producto.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    
    public function store(ProductoRequest $request)
    {
        $producto = new Producto();
        $producto->descripcion=$request->input('descripcion');
        $producto->unidad_medida=$request->input('unidad_medida');
        $producto->precio=$request->input('precio');
        $producto->categoria_codigo=$request->input('categoria_codigo');
        $producto->save();

        return redirect()->route('producto.create')->with ('success','Producto registrado con éxito');
    }


    /**
     * Display the specified resource.
     */
    public function show(Producto $producto)
    {
        return "Show";
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Producto $producto)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Producto $producto)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Producto $producto)
    {
        //
    }
}
