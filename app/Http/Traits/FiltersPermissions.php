<?php

namespace App\Http\Traits;

use Spatie\Permission\Models\Permission;

trait FiltersPermissions
{
    protected function getFilteredGroupedPermissions(): array
    {
        $permissions = Permission::all()->filter(function ($perm) {
            return !preg_match('/^(login|logout|register|password\.|user-profile-information|user-password|two-factor|livewire|sanctum|profile|api-tokens|email|verification|session|terms|privacy|default\.|passkey|storage\.)/', $perm->name);
        });

        $groupedPermissions = $permissions->groupBy(function ($permission) {
            $parts = explode('.', $permission->name);
            return $parts[0];
        })->sortKeys();

        return [$permissions, $groupedPermissions];
    }
}
