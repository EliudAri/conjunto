<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Crear rol administrador
        $adminRole = Role::firstOrCreate([
            'name' => 'administrador',
            'guard_name' => 'web',
        ]);

        // Obtener todos los permisos
        $permissions = Permission::all();

        // Asignar todos los permisos al rol administrador
        $adminRole->syncPermissions($permissions);

        // Crear usuario administrador
        $password = env('ADMIN_PASSWORD', Str::random(16));
        $admin = User::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@admin.com')],
            [
                'name' => 'Administrador',
                'password' => bcrypt($password),
                'password_reset_required' => true,
            ]
        );

        if ($admin->wasRecentlyCreated) {
            $this->command->warn("Admin password: {$password} — change it immediately.");
        }

        // Asignar rol administrador al usuario
        $admin->assignRole('administrador');

        $this->command->info('Rol administrador y usuario admin creados exitosamente.');
    }
}
