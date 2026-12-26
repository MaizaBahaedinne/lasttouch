<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->managesOffice();
    }

    public function view(User $user, Project $project): bool
    {
        return $user->managesOffice();
    }

    public function create(User $user): bool
    {
        return $user->managesOffice();
    }

    public function update(User $user, Project $project): bool
    {
        return $user->managesOffice();
    }

    public function reorder(User $user): bool
    {
        return $user->managesOffice();
    }

    public function delete(User $user, Project $project): bool
    {
        return $user->managesOffice();
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }
}
