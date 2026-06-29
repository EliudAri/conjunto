<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class PasswordChangeController extends Controller
{
    public function showChangeForm()
    {
        return view('auth.change-password');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = auth()->user();

        // Verify current password
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'La contraseña actual es incorrecta.');
        }

        try {
            $user->password = Hash::make($request->password);
            $user->password_reset_required = false;
            $user->save();
        } catch (\Exception $e) {
            Log::error('Password change failed', ['user_id' => $user->id, 'error' => $e->getMessage()]);
            return back()->with('error', 'Error al cambiar la contraseña. Intente nuevamente.');
        }

        return redirect()->route('dashboard')->with('success', 'Contraseña cambiada exitosamente.');
    }
}
