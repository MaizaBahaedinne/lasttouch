<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class ClientPolicy extends OfficePolicy
{
    public function delete(User $user, Model $record): bool
    {
        return $user->isAdmin() && ! $record->hasHistory();
    }
}
