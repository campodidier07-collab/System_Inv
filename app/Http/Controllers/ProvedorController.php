<?php

namespace App\Http\Controllers;

use App\Models\Provedor;
use Illuminate\Http\Request;

class ProvedorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.provedores.formprovedores');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.provedores.formprovedores');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'nit_documento' => 'required|string|max:255',
            'telefono' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'direccion' => 'nullable|string|max:255',
            'contacto' => 'nullable|string|max:255',
            'estado' => 'required|in:activo,inactivo',
        ]);

        $provedor = new Provedor();

        $provedor->nombre = $request->nombre;
        $provedor->nit_documento = $request->nit_documento;
        $provedor->telefono = $request->telefono;
        $provedor->email = $request->email;
        $provedor->direccion = $request->direccion;
        $provedor->contacto = $request->contacto;
        $provedor->estado = $request->estado;

        $provedor->save();

        return redirect()
            ->route('provedores.create')
            ->with('success', '¡Proveedor registrado exitosamente!');
    }
    
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
