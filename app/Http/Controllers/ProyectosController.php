<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProyectosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $proyecto = DB::table('proyectos')->get();
        return view('projects/index', ['proyectos' => $proyecto]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('projects/new');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Proyecto::create($request->all());
        return redirect('projects/')
            ->with('success', 'Proyecto creado exitosamente.');
    }   

    /**
     * Display the specified resource.
     */
    public function show(Proyecto $proyecto)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $proyecto = Proyecto::find($id);
        return view('projects/new2', compact('proyecto'));
    }

    /**
     * Update the specified resource in storage.
     */
  public function update(Request $request, $id)
{
    $request->validate([
        'nombre' => 'required|max:255',
        'descripcion' => 'required'
    ]);

    $proyecto= Proyecto::findOrFail($id);
    $proyecto->update($request->all());

    return redirect('projects/')
        ->with('success', 'Proyecto actualizado exitosamente.');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    $proyecto = Proyecto::findOrFail($id);
    $proyecto->delete();
    return redirect()->route('projects.index')
        ->with('success', 'Proyecto eliminado exitosamente.');
}

    public function showDelete($id)
    {
        $proyecto = Proyecto::findOrFail($id);
        return view('projects.delete', compact('proyecto'));
    }
}