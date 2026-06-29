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
        $synced = 0;
        $errors = 0;

        foreach ($routes as $route) {
            $name = $route->getName();
            if ($name) {
                try {
                    Permission::firstOrCreate([
                        'name' => $name,
                        'guard_name' => 'web',
                    ]);
                    $synced++;
                } catch (\Exception $e) {
                    $errors++;
                    $this->error("Error sincronizando permiso '{$name}': {$e->getMessage()}");
                }
            }
        }

        $this->info("Permisos sincronizados: {$synced} exitosos, {$errors} errores.");

        return $errors > 0 ? self::FAILURE : self::SUCCESS;
    }
}
