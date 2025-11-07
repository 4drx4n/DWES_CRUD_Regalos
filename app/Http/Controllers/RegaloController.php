<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegaloController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $listado = DB::table('regalos')
        ->get();
        return view('regalos.index',compact('listado'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('regalos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        DB::table('regalos')
        ->insert([
            'nombre_regalo' => $request -> nombre_regalo,
            'precio_regalo' => $request -> precio_regalo
        ]);

        return redirect()->route('regalos.index')->with('success', 'regalo añadido correctamente.');
    }

    /**
     * Display the specified resource.
     */
public function show(string $id)
{
    $searchRegalo = DB::table('regalos')
        ->where('id', $id)
        ->first();

    return view('regalos.show', compact('searchRegalo'));
}

public function edit(string $id)
{
    $editRegalo = DB::table('regalos')
        ->where('id', $id)
        ->first();

    return view('regalos.edit', compact('editRegalo'));
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        DB::table('regalos')
            ->where('id', $id)
            ->update([
                'nombre_regalo' => $request -> nombre_regalo,
                'precio_regalo' => $request -> precio_regalo
            ]);

        return redirect()->route('regalos.index')->with('success', 'regalo editado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::table('regalos')
            ->where('id', $id)
            ->delete();

            return redirect()->route('regalos.index')->with('success', 'regalo eliminado correctamente.');
    }
}