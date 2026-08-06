<?php

namespace App\Http\Controllers;

use App\Models\Experiencia;
use App\Models\Perfil;
use App\Models\Proyecto;
use App\Models\Skill;
use Illuminate\Http\Request;

class PortafolioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('portafolio.index', [
            'perfil' => Perfil::first(),
            'proyectos' => Proyecto::orderBy('order')->get(),
            'experiencias' => Experiencia::orderBy('order')->get(),
            'skills' => Skill::orderBy('order')->get(),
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
        //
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
