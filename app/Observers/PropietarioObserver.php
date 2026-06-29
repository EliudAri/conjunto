<?php

namespace App\Observers;

use App\Models\Propietario;

class PropietarioObserver
{
    /**
     * Handle the Propietario "created" event.
     */
    public function created(Propietario $propietario): void
    {
        // Eliminado logging para mejorar rendimiento
    }

    /**
     * Handle the Propietario "updated" event.
     */
    public function updated(Propietario $propietario): void
    {
        //
    }

    /**
     * Handle the Propietario "deleted" event.
     */
    public function deleted(Propietario $propietario): void
    {
        // Quitar rol de propietario al usuario cuando se elimina el registro
        if ($propietario->user && $propietario->user->hasRole('propietario')) {
            $propietario->user->removeRole('propietario');
        }
    }

    /**
     * Handle the Propietario "restored" event.
     */
    public function restored(Propietario $propietario): void
    {
        //
    }

    /**
     * Handle the Propietario "force deleted" event.
     */
    public function forceDeleted(Propietario $propietario): void
    {
        //
    }
}
