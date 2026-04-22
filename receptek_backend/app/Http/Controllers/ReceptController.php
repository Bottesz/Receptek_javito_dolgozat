<?php

namespace App\Http\Controllers;

use App\Models\Recept;
use App\Http\Requests\StoreReceptRequest;
use App\Http\Requests\UpdateReceptRequest;

class ReceptController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Recept::with('kategoria')->get();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated=$request->validate([
            'nev' => 'required|string|max:255',
            'kat_id' => 'required|exists:kategoriak,id',
            'kep_eleresi_ut' => 'nullable|string|max:255',
            'leiras' => 'required|string',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Recept $recept)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Recept $recept)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateReceptRequest $request, Recept $recept)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy()
    {
        
    }
}
