<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/** Administrateur et bureau gerent ; seul l'administrateur supprime ; rien pour les techniciens. */
abstract class OfficePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->managesOffice();
    }

    public function view(User $user, Model $record): bool
    {
        return $user->managesOffice();
    }

    public function create(User $user): bool
    {
        return $user->managesOffice();
    }

    public function update(User $user, Model $record): bool
    {
        return $user->managesOffice();
    }

    public function delete(User $user, Model $record): bool
    {
        return $user->isAdmin();
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }
}
