<?php

namespace App\Http\Controllers;

use App\Mail\SendPasswordEmail;
use App\Models\Propietario;
use App\Models\Property;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class PropietarioController extends Controller
{
    public function index()
    {
        $propietarios = Propietario::with('property')->get();
        return view('propietarios.index', compact('propietarios'));
    }

    public function create()
    {
        return view('propietarios.create');
    }

    public function store(Request $request)
    {
        // Verificar token de formulario para prevenir envíos duplicados
        $formToken = $request->input('form_token');
        if ($formToken && session()->has('form_token_' . $formToken)) {
            return redirect()->route('propietarios.index')->with('info', 'Este formulario ya fue enviado exitosamente. No se realizó ninguna acción adicional.');
        }

        $validator = \Validator::make($request->all(), [
            // User fields
            'email' => 'required|email|unique:users,email',
            // Propietario fields
            'nombres' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'telefono' => 'required|string|max:20',
            'correo' => 'required|email|unique:propietarios,correo',
            // Property fields
            'tipo' => 'required|in:casa,torre',
            'torre' => 'nullable|required_if:tipo,torre|string|max:255',
            'apartamento' => 'nullable|required_if:tipo,torre|string|max:255',
            'casa_numero' => 'nullable|required_if:tipo,casa|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Marcar token como usado
        if ($formToken) {
            session()->put('form_token_' . $formToken, time());
        }

        DB::beginTransaction();
        try {
            // Generate random password
            $password = Str::random(12);

            // Create User
            $user = User::create([
                'name' => $request->nombres . ' ' . $request->apellidos,
                'email' => $request->email,
                'password' => bcrypt($password),
                'password_reset_required' => true,
            ]);

            // Assign 'propietario' role to the user
            $user->assignRole('propietario');

            // Send password email
            $emailSent = true;
            try {
                Mail::to($user->email)->send(new SendPasswordEmail($password, $user->name));
            } catch (\Exception $e) {
                $emailSent = false;
                \Log::error('Email sending failed', ['error' => $e->getMessage()]);
            }

            // Create Property
            try {
                $property = Property::create([
                    'tipo' => $request->tipo,
                    'torre' => $request->tipo === 'torre' ? $request->torre : null,
                    'apartamento' => $request->tipo === 'torre' ? $request->apartamento : null,
                    'casa_numero' => $request->tipo === 'casa' ? $request->casa_numero : null,
                ]);
            } catch (\Illuminate\Database\QueryException $e) {
                DB::rollBack();
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Esta propiedad ya está registrada en el sistema.');
            }

            // Create Propietario
            $propietario = Propietario::create([
                'user_id' => $user->id,
                'nombres' => $request->nombres,
                'apellidos' => $request->apellidos,
                'telefono' => $request->telefono,
                'correo' => $request->correo,
                'property_id' => $property->id,
            ]);

            DB::commit();

            $message = 'Propietario creado exitosamente.';
            if ($emailSent) {
                $message .= ' Se ha enviado un correo con la contraseña al usuario.';
            } else {
                $message .= ' Advertencia: no se pudo enviar el correo con la contraseña.';
            }

            return redirect()->route('propietarios.index')
                ->with('success', $message)
                ->with($emailSent ? [] : ['warning' => 'El correo con la contraseña no pudo ser enviado. Verifique la configuración de correo.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error al crear el propietario: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Propietario $propietario)
    {
        $propietario->load('property');
        return view('propietarios.show', compact('propietario'));
    }

    public function edit(Propietario $propietario)
    {
        $propiedades = Property::whereDoesntHave('propietarios')
            ->orWhere('id', $propietario->property_id)
            ->get();
        $propietario->load('property');
        return view('propietarios.edit', compact('propietario', 'propiedades'));
    }

    public function update(Request $request, Propietario $propietario)
    {
        $request->validate([
            'nombres' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'telefono' => 'required|string|max:20',
            'correo' => 'required|email|unique:propietarios,correo,' . $propietario->id,
            'property_id' => 'required|exists:properties,id|unique:propietarios,property_id,' . $propietario->id,
        ], [
            'property_id.unique' => 'Esta propiedad ya tiene un propietario asignado. Cada propiedad solo puede tener un propietario.',
        ]);

        try {
            $propietario->update($request->all());
        } catch (\Exception $e) {
            \Log::error('Propietario update failed', ['id' => $propietario->id, 'error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Error al actualizar el propietario: ' . $e->getMessage())->withInput();
        }

        return redirect()->route('propietarios.index')->with('success', 'Propietario actualizado exitosamente.');
    }

    public function destroy($id)
    {
        // Verificar token de formulario para prevenir envíos duplicados
        $formToken = request()->input('form_token');
        if ($formToken && session()->has('form_token_' . $formToken)) {
            return redirect()->route('propietarios.index')->with('info', 'Este formulario ya fue enviado exitosamente. No se realizó ninguna acción adicional.');
        }

        // Marcar token como usado ANTES de procesar
        if ($formToken) {
            session()->put('form_token_' . $formToken, time());
        }

        // Intentar encontrar el propietario
        $propietario = Propietario::find($id);
        if (!$propietario) {
            return redirect()->route('propietarios.index')->with('info', 'Este propietario ya fue eliminado anteriormente.');
        }

        // Verificar si el propietario tiene propiedades asignadas
        if ($propietario->property_id) {
            return redirect()->back()->with('error', 'No se puede eliminar este propietario porque tiene una propiedad asignada. Primero debe asignar la propiedad a otro propietario.');
        }

        DB::beginTransaction();
        try {
            // Remover el rol propietario del usuario asociado
            if ($propietario->user) {
                $propietario->user->removeRole('propietario');
            }

            $propietario->delete();

            DB::commit();
            return redirect()->route('propietarios.index')->with('success', 'Propietario eliminado exitosamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Propietario deletion failed', ['id' => $id, 'error' => $e->getMessage()]);
            return redirect()->route('propietarios.index')->with('error', 'Error al eliminar el propietario: ' . $e->getMessage());
        }
    }
}
