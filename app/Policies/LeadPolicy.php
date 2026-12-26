<?php

namespace App\Policies;

use App\Models\Lead;
use App\Models\User;

class LeadPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->managesOffice();
    }

    public function view(User $user, Lead $lead): bool
    {
        return $user->managesOffice();
    }

    public function create(User $user): bool
    {
        return $user->managesOffice();
    }

    public function update(User $user, Lead $lead): bool
    {
        return $user->managesOffice();
    }

    public function reorder(User $user): bool
    {
        return $user->managesOffice();
    }

    public function delete(User $user, Lead $lead): bool
    {
        return $user->isAdmin();
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }
}
