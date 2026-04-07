<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use GuzzleHttp\Psr7\UploadedFile;
use Illuminate\Http\Request;


class EmpleadoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
            $empleados = Empleado::all();
            return view('empleados.index', compact('empleados'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
       return view('empleados.create');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    $request->validate([
        'nombre'=> 'required|string|max:255',
        'telefono'=> 'required|numeric|min:11',
        'email'=> 'required|string|max:255',
        'direccion'=> 'required|string|max:255',
        'foto'=> 'nullable|string|max:255',
    ]);

    Empleado::create($request->all());

    return redirect()->route('empleados.index')
        ->with('success','Empleado creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Empleado $empleado)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Empleado $empleado)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Empleado $empleado)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Empleado $empleado)
    {
        //
    }
}
