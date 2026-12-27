<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class AppointmentPolicy extends OfficePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Model $record): bool
    {
        return $user->managesOffice() || $record->user_id === $user->id;
    }

    public function delete(User $user, Model $record): bool
    {
        return $user->managesOffice();
    }
}
