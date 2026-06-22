<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index()
    {
        $properties = Property::with('propietarios')->get();
        return view('properties.index', compact('properties'));
    }

    public function create()
    {
        return view('properties.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tipo' => 'required|in:torre,casa',
            'torre' => 'required_if:tipo,torre|nullable|string|max:50',
            'apartamento' => 'required_if:tipo,torre|nullable|string|max:50',
            'casa_numero' => 'required_if:tipo,casa|nullable|string|max:50',
        ]);

        Property::create($request->all());

        return redirect()->route('properties.index')->with('success', 'Propiedad creada exitosamente.');
    }

    public function show(Property $property)
    {
        $property->load('propietarios');
        return view('properties.show', compact('property'));
    }

    public function edit(Property $property)
    {
        return view('properties.edit', compact('property'));
    }

    public function update(Request $request, Property $property)
    {
        $request->validate([
            'tipo' => 'required|in:torre,casa',
            'torre' => 'required_if:tipo,torre|nullable|string|max:50',
            'apartamento' => 'required_if:tipo,torre|nullable|string|max:50',
            'casa_numero' => 'required_if:tipo,casa|nullable|string|max:50',
        ]);

        $property->update($request->all());

        return redirect()->route('properties.index')->with('success', 'Propiedad actualizada exitosamente.');
    }

    public function destroy(Property $property)
    {
        $property->delete();
        return redirect()->route('properties.index')->with('success', 'Propiedad eliminada exitosamente.');
    }
}
