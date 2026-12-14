<?php

namespace App\Http\Controllers;

use App\Models\Calificacion;
use Illuminate\Http\Request;

class CalificacionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', Calificacion::class);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Calificacion::class);

        $validated = $request->validate([

        ]);

        return '';
    }

    /**
     * Display the specified resource.
     */
    public function show(Calificacion $calificacion)
    {
        $this->authorize('view', Calificacion::class);

        return '';
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Calificacion $calificacion)
    {
        $this->authorize('update', Calificacion::class);

        return '';
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Calificacion $calificacion)
    {
        //
    }
}
