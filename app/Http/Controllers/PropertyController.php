<?php

namespace App\Http\Controllers;

use App\Http\Requests\PropertyRequest;
use App\Models\Property;

class PropertyController extends Controller
{
    public function index()
    {
        $propiedades = Property::with('propietarios')->get();
        return view('propiedades.index', compact('propiedades'));
    }

    public function create()
    {
        return view('propiedades.create');
    }

    public function store(PropertyRequest $request)
    {
        // Verificar token de formulario para prevenir envíos duplicados
        $formToken = $request->input('form_token');
        if ($formToken && session()->has('form_token_' . $formToken)) {
            return redirect()->route('propiedades.index')->with('info', 'Este formulario ya fue enviado exitosamente. No se realizó ninguna acción adicional.');
        }

        // Marcar token como usado
        if ($formToken) {
            session()->put('form_token_' . $formToken, time());
        }

        // Verificar si ya existe una propiedad con los mismos datos
        if ($request->tipo == 'torre') {
            $existing = Property::where('tipo', 'torre')
                ->where('torre', $request->torre)
                ->where('apartamento', $request->apartamento)
                ->first();

            if ($existing) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Este apartamento ya está registrado en el sistema.');
            }
        } elseif ($request->tipo == 'casa') {
            $existing = Property::where('tipo', 'casa')
                ->where('casa_numero', $request->casa_numero)
                ->first();

            if ($existing) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Esta casa ya está registrada en el sistema.');
            }
        }

        try {
            Property::create($request->validated());
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == 23000) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Esta propiedad ya está registrada en el sistema.');
            }
            return redirect()->back()
                ->withInput()
                ->with('error', 'Ocurrió un error al crear la propiedad.');
        }

        return redirect()->route('propiedades.index')->with('success', 'Propiedad creada exitosamente.');
    }

    public function show(Property $property)
    {
        $property->load('propietarios');
        return view('propiedades.show', compact('property'));
    }

    public function edit(Property $property)
    {
        return view('propiedades.edit', compact('property'));
    }

    public function update(PropertyRequest $request, Property $property)
    {
        // Verificar si ya existe una propiedad con los mismos datos (excluyendo la actual)
        if ($request->tipo == 'torre') {
            $existing = Property::where('tipo', 'torre')
                ->where('torre', $request->torre)
                ->where('apartamento', $request->apartamento)
                ->where('id', '!=', $property->id)
                ->first();

            if ($existing) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Este apartamento ya está registrado en el sistema.');
            }
        } elseif ($request->tipo == 'casa') {
            $existing = Property::where('tipo', 'casa')
                ->where('casa_numero', $request->casa_numero)
                ->where('id', '!=', $property->id)
                ->first();

            if ($existing) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Esta casa ya está registrada en el sistema.');
            }
        }

        try {
            $property->update($request->validated());
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == 23000) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Esta propiedad ya está registrada en el sistema.');
            }
            return redirect()->back()
                ->withInput()
                ->with('error', 'Ocurrió un error al actualizar la propiedad.');
        }

        return redirect()->route('propiedades.index')->with('success', 'Propiedad actualizada exitosamente.');
    }

    public function destroy($id)
    {
        // Verificar token de formulario para prevenir envíos duplicados
        $formToken = request()->input('form_token');
        if ($formToken && session()->has('form_token_' . $formToken)) {
            return redirect()->route('propiedades.index')->with('info', 'Este formulario ya fue enviado exitosamente. No se realizó ninguna acción adicional.');
        }

        // Marcar token como usado ANTES de procesar
        if ($formToken) {
            session()->put('form_token_' . $formToken, time());
        }

        // Intentar encontrar la propiedad
        $property = Property::find($id);
        if (!$property) {
            return redirect()->route('propiedades.index')->with('info', 'Esta propiedad ya fue eliminada anteriormente.');
        }

        // Quitar rol de propietario a los usuarios asociados
        foreach ($property->propietarios as $propietario) {
            $user = $propietario->user;
            if ($user && $user->hasRole('propietario')) {
                $user->removeRole('propietario');
            }
        }

        $property->delete();
        return redirect()->route('propiedades.index')->with('success', 'Propiedad eliminada exitosamente.');
    }
}
