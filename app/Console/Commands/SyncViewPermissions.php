<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Permission;

class SyncViewPermissions extends Command
{
    protected $signature = 'permissions:sync-views';
    protected $description = 'Sincroniza permisos de vistas según las rutas con nombre';

    public function handle()
    {
        $routes = Route::getRoutes();
        foreach ($routes as $route) {
            $name = $route->getName();
            if ($name) {
                Permission::firstOrCreate([
                    'name' => $name,
                    'guard_name' => 'web',
                ]);
            }
        }
        $this->info('Permisos sincronizados.');
    }
}
