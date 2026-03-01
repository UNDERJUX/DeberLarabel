<?php

namespace App\Http\Controllers;

use App\Models\Boss;
use Illuminate\Http\Request;

/**
 * BossController
 * 
 * Controlador para manejar todas las operaciones CRUD relacionadas con los jefes.
 * Implementa los 7 métodos del patrón RESTful: index, create, store, show, edit, update, destroy.
 */
class BossController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bosses = Boss::all();
        return view('bosses.index', compact('bosses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('bosses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:bosses',
            'description' => 'required|string',
            'enemy_type' => 'required|string|max:100',
            'health_points' => 'required|integer|min:1',
            'difficulty' => 'required|in:Easy,Medium,Hard,Very Hard',
            'location' => 'required|string|max:255',
            'soul_reward' => 'required|numeric|min:0',
            'weakness' => 'nullable|string|max:255',
            'image_url' => 'nullable|url',
        ]);

        Boss::create($validated);
        return redirect()->route('bosses.index')->with('success', 'Boss creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $boss = Boss::findOrFail($id);
        return view('bosses.show', compact('boss'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $boss = Boss::findOrFail($id);
        return view('bosses.edit', compact('boss'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $boss = Boss::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:bosses,name,' . $boss->id,
            'description' => 'required|string',
            'enemy_type' => 'required|string|max:100',
            'health_points' => 'required|integer|min:1',
            'difficulty' => 'required|in:Easy,Medium,Hard,Very Hard',
            'location' => 'required|string|max:255',
            'soul_reward' => 'required|numeric|min:0',
            'weakness' => 'nullable|string|max:255',
            'image_url' => 'nullable|url',
        ]);

        $boss->update($validated);
        return redirect()->route('bosses.index')->with('success', 'Boss actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $boss = Boss::findOrFail($id);
        $boss->delete();
        return redirect()->route('bosses.index')->with('success', 'Boss eliminado exitosamente.');
    }
}
