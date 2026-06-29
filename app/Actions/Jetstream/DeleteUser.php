<?php

namespace App\Actions\Jetstream;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Laravel\Jetstream\Contracts\DeletesUsers;

class DeleteUser implements DeletesUsers
{
    /**
     * Delete the given user.
     */
    public function delete(User $user): void
    {
        DB::beginTransaction();
        try {
            $user->deleteProfilePhoto();
            $user->tokens->each->delete();
            $user->delete();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('User deletion failed', ['user_id' => $user->id, 'error' => $e->getMessage()]);
            throw $e;
        }
    }
}
