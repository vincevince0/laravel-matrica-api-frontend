<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vignette;

class VignetteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vignettes = Vignette::all();
        return response()->json([
            'vignettes' => $vignettes,
        ]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       // 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $vignette = Vignette::create($request->all());
        return response()->json(['vignette' => $vignette]);
    }

    /**
     * Display the specified resource.
     */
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
        $vignette = Vignette::findOrFail($id);
        $vignette->update($request->all());
        return response()->json(['vignette' => $vignette]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $vignette = Vignette::findOrFail($id);
        $vignette->delete();
        
        return response()->json(['message' => 'Deleted'], 410);
    }
}
