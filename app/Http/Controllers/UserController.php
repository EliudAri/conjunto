<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Property;
use App\Models\Propietario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->get();
        $adminCount = User::role('admin')->count();
        $propietarioCount = User::role('propietario')->count();
        return view('usuarios.index', compact('users', 'adminCount', 'propietarioCount'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('usuarios.create', compact('roles'));
    }

    public function store(Request $request)
    {
        // Verificar token de formulario para prevenir envíos duplicados
        $formToken = $request->input('form_token');
        if ($formToken && session()->has('form_token_' . $formToken)) {
            return redirect()->route('usuarios.index')->with('info', 'Este formulario ya fue enviado exitosamente. No se realizó ninguna acción adicional.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'roles' => 'array',
            'roles.*' => 'exists:roles,name',
        ]);

        // Marcar token como usado
        if ($formToken) {
            session()->put('form_token_' . $formToken, time());
        }

        // Generar contraseña aleatoria
        $password = \Illuminate\Support\Str::random(12);

        DB::beginTransaction();
        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt($password),
                'password_reset_required' => true,
            ]);

            if ($request->roles) {
                $user->syncRoles($request->roles);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('User creation failed', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Error al crear el usuario: ' . $e->getMessage())->withInput();
        }

        // Enviar contraseña por correo
        $emailSent = true;
        try {
            \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\SendPasswordEmail($password, $user->name));
        } catch (\Exception $e) {
            $emailSent = false;
            \Log::error('Error al enviar correo de contraseña', ['error' => $e->getMessage()]);
        }

        $message = 'Usuario creado exitosamente.';
        if ($emailSent) {
            $message .= ' Se ha enviado un correo con la contraseña al usuario.';
        } else {
            $message .= ' Advertencia: no se pudo enviar el correo con la contraseña.';
        }

        return redirect()->route('usuarios.index')->with('success', $message);
    }

    public function show(User $user)
    {
        $user->load(['roles', 'propietario']);
        return view('usuarios.show', compact('user'));
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        $user->load('roles');
        return view('usuarios.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'roles' => 'array',
            'roles.*' => 'exists:roles,name',
        ]);

        DB::beginTransaction();
        try {
            $user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            $oldRoles = $user->roles->pluck('name')->toArray();
            $newRoles = $request->roles ?? [];

            $user->syncRoles($newRoles);

            DB::commit();

            // Si se asignó el rol de propietario y no tenía antes
            if (in_array('propietario', $newRoles) && !in_array('propietario', $oldRoles)) {
                // Verificar si ya tiene registro en propietarios
                if (!$user->propietario) {
                    return redirect()->route('usuarios.assign-property', $user->id)
                        ->with('info', 'Para completar la asignación del rol de propietario, debes asignar una propiedad al usuario.');
                }
            }
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('User update failed', ['id' => $user->id, 'error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Error al actualizar el usuario: ' . $e->getMessage())->withInput();
        }

        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado exitosamente.');
    }

    public function destroy($id)
    {
        // Verificar token de formulario para prevenir envíos duplicados
        $formToken = request()->input('form_token');
        if ($formToken && session()->has('form_token_' . $formToken)) {
            return redirect()->route('usuarios.index')->with('info', 'Este formulario ya fue enviado exitosamente. No se realizó ninguna acción adicional.');
        }

        // Marcar token como usado ANTES de procesar
        if ($formToken) {
            session()->put('form_token_' . $formToken, time());
        }

        // Intentar encontrar el usuario
        $user = User::find($id);
        if (!$user) {
            return redirect()->route('usuarios.index')->with('info', 'Este usuario ya fue eliminado anteriormente.');
        }

        // Verificar si es el último administrador
        if ($user->hasRole('admin')) {
            $adminCount = User::role('admin')->count();
            if ($adminCount <= 1) {
                return redirect()->back()->with('error', 'No se puede eliminar el último administrador del sistema.');
            }
        }

        try {
            $user->delete();
        } catch (\Exception $e) {
            Log::error('User deletion failed', ['id' => $id, 'error' => $e->getMessage()]);
            return redirect()->route('usuarios.index')->with('error', 'Error al eliminar el usuario: ' . $e->getMessage());
        }

        return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado exitosamente.');
    }

    public function assignPropertyForm(User $user)
    {
        $propiedades = Property::whereDoesntHave('propietarios')->get();
        return view('usuarios.assign-property', compact('user', 'propiedades'));
    }

    public function assignProperty(Request $request, User $user)
    {
        // Verificar token de formulario para prevenir envíos duplicados
        $formToken = $request->input('form_token');
        if ($formToken && session()->has('form_token_' . $formToken)) {
            return redirect()->route('usuarios.index')->with('info', 'Este formulario ya fue enviado exitosamente. No se realizó ninguna acción adicional.');
        }

        $rules = [
            'action' => 'required|in:existing,new',
        ];

        if ($request->action == 'existing') {
            $rules['property_id'] = 'required|exists:properties,id';
        } elseif ($request->action == 'new') {
            $rules['tipo'] = 'required|in:torre,casa';
            $rules['torre'] = 'nullable|string|max:255';
            $rules['apartamento'] = 'nullable|string|max:255';
            $rules['casa_numero'] = 'nullable|string|max:255';
        }

        $request->validate($rules);

        // Marcar token como usado
        if ($formToken) {
            session()->put('form_token_' . $formToken, time());
        }

        // Validación adicional para campos requeridos según tipo
        if ($request->action == 'new') {
            if ($request->tipo == 'torre' && (empty($request->torre) || empty($request->apartamento))) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Para tipo torre, debes especificar torre y apartamento.');
            }
            if ($request->tipo == 'casa' && empty($request->casa_numero)) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Para tipo casa, debes especificar el número de casa.');
            }
        }

        DB::beginTransaction();
        try {
            if ($request->action == 'existing') {
                $property = Property::findOrFail($request->property_id);
            } else {
                // Crear nueva propiedad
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
            }

            // Crear registro de propietario usando datos del usuario existente
            $nameParts = explode(' ', $user->name, 2);
            $nombres = $nameParts[0];
            $apellidos = isset($nameParts[1]) ? $nameParts[1] : '';

            Propietario::create([
                'user_id' => $user->id,
                'nombres' => $nombres,
                'apellidos' => $apellidos,
                'telefono' => '',
                'correo' => $user->email,
                'property_id' => $property->id,
            ]);

            DB::commit();
            return redirect()->route('usuarios.index')->with('success', 'Propiedad asignada exitosamente al usuario.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Property assignment failed', ['user_id' => $user->id, 'error' => $e->getMessage()]);
            return redirect()->back()
                ->withInput()
                ->with('error', 'Ocurrió un error al asignar la propiedad: ' . $e->getMessage());
        }
    }
}
