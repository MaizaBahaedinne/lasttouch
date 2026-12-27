<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class QuotePolicy extends OfficePolicy
{
    public function update(User $user, Model $record): bool
    {
        return $user->managesOffice() && $record->isEditable();
    }

    public function delete(User $user, Model $record): bool
    {
        return $user->isAdmin() && ! $record->invoices()->exists();
    }
}
