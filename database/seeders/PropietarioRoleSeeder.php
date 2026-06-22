<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PropietarioRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $propietarioRole = Role::firstOrCreate(['name' => 'propietario', 'guard_name' => 'web']);

        $permissions = [
            'dashboard',
            'propietarios.show',
        ];

        foreach ($permissions as $permission) {
            $perm = Permission::where('name', $permission)->where('guard_name', 'web')->first();
            if ($perm) {
                $propietarioRole->givePermissionTo($perm);
            }
        }

        $this->command->info('Propietario role created and permissions assigned.');
    }
}
