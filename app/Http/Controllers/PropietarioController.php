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
        \Log::info('Propietario store attempt', ['request' => $request->all()]);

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
            \Log::error('Validation failed', ['errors' => $validator->errors()->toArray()]);
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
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

            \Log::info('User created', ['user_id' => $user->id]);

            // Assign 'propietario' role to the user
            $user->assignRole('propietario');

            \Log::info('Role assigned');

            // Send password email
            try {
                Mail::to($user->email)->send(new SendPasswordEmail($password, $user->name));
                \Log::info('Email sent successfully');
            } catch (\Exception $e) {
                \Log::error('Email sending failed', ['error' => $e->getMessage()]);
                // Continue even if email fails
            }

            // Create Property
            $property = Property::create([
                'tipo' => $request->tipo,
                'torre' => $request->tipo === 'torre' ? $request->torre : null,
                'apartamento' => $request->tipo === 'torre' ? $request->apartamento : null,
                'casa_numero' => $request->tipo === 'casa' ? $request->casa_numero : null,
            ]);

            \Log::info('Property created', ['property_id' => $property->id]);

            // Create Propietario
            $propietario = Propietario::create([
                'user_id' => $user->id,
                'nombres' => $request->nombres,
                'apellidos' => $request->apellidos,
                'telefono' => $request->telefono,
                'correo' => $request->correo,
                'property_id' => $property->id,
            ]);

            \Log::info('Propietario created', ['propietario_id' => $propietario->id]);

            DB::commit();

            \Log::info('Transaction committed successfully');

            return redirect()->route('propietarios.index')->with('success', 'Propietario creado exitosamente. Se ha enviado un correo con la contraseña al usuario.');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Propietario creation failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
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
        $properties = Property::whereDoesntHave('propietarios')
            ->orWhere('id', $propietario->property_id)
            ->get();
        $propietario->load('property');
        return view('propietarios.edit', compact('propietario', 'properties'));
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

        $propietario->update($request->all());

        return redirect()->route('propietarios.index')->with('success', 'Propietario actualizado exitosamente.');
    }

    public function destroy(Propietario $propietario)
    {
        $propietario->delete();
        return redirect()->route('propietarios.index')->with('success', 'Propietario eliminado exitosamente.');
    }
}
