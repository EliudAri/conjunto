<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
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
        $admin = User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Administrador',
                'password' => bcrypt('123456789'),
            ]
        );

        // Asignar rol administrador al usuario
        $admin->assignRole('administrador');

        $this->command->info('Rol administrador y usuario admin creados exitosamente.');
    }
}
