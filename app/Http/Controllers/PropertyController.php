<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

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

    public function store(Request $request)
    {
        // Verificar token de formulario para prevenir envíos duplicados
        $formToken = $request->input('form_token');
        if ($formToken && session()->has('form_token_' . $formToken)) {
            return redirect()->route('propiedades.index')->with('info', 'Este formulario ya fue enviado exitosamente. No se realizó ninguna acción adicional.');
        }

        $request->validate([
            'tipo' => 'required|in:torre,casa',
            'torre' => 'required_if:tipo,torre|nullable|string|max:50',
            'apartamento' => 'required_if:tipo,torre|nullable|string|max:50',
            'casa_numero' => 'required_if:tipo,casa|nullable|string|max:50',
        ]);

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
            Property::create($request->all());
        } catch (\Illuminate\Database\QueryException $e) {
            Log::error('Property creation failed', ['error' => $e->getMessage()]);
            if ($e->getCode() == 23000) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Esta propiedad ya está registrada en el sistema.');
            }
            return redirect()->back()
                ->withInput()
                ->with('error', 'Ocurrió un error al crear la propiedad.');
        } catch (\Exception $e) {
            Log::error('Property creation failed', ['error' => $e->getMessage()]);
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error al crear la propiedad: ' . $e->getMessage());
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

    public function update(Request $request, Property $property)
    {
        $request->validate([
            'tipo' => 'required|in:torre,casa',
            'torre' => 'required_if:tipo,torre|nullable|string|max:50',
            'apartamento' => 'required_if:tipo,torre|nullable|string|max:50',
            'casa_numero' => 'required_if:tipo,casa|nullable|string|max:50',
        ]);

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
            $property->update($request->all());
        } catch (\Illuminate\Database\QueryException $e) {
            Log::error('Property update failed', ['id' => $property->id, 'error' => $e->getMessage()]);
            if ($e->getCode() == 23000) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Esta propiedad ya está registrada en el sistema.');
            }
            return redirect()->back()
                ->withInput()
                ->with('error', 'Ocurrió un error al actualizar la propiedad.');
        } catch (\Exception $e) {
            Log::error('Property update failed', ['id' => $property->id, 'error' => $e->getMessage()]);
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error al actualizar la propiedad: ' . $e->getMessage());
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

        try {
            // Quitar rol de propietario a los usuarios asociados
            foreach ($property->propietarios as $propietario) {
                $user = $propietario->user;
                if ($user && $user->hasRole('propietario')) {
                    $user->removeRole('propietario');
                }
            }

            $property->delete();
        } catch (\Exception $e) {
            Log::error('Property deletion failed', ['id' => $id, 'error' => $e->getMessage()]);
            return redirect()->route('propiedades.index')->with('error', 'Error al eliminar la propiedad: ' . $e->getMessage());
        }

        return redirect()->route('propiedades.index')->with('success', 'Propiedad eliminada exitosamente.');
    }
}
