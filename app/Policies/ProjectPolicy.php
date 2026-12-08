<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    // solo miembros del proyecto pueden verlo
    public function view(User $user, Project $project)
    {
        return $project->isMember($user);
    }

    // editar, eliminar y manejar colaboradores solo el encargado
    public function update(User $user, Project $project)
    {
        return $project->isOwner($user);
    }

    public function delete(User $user, Project $project)
    {
        return $project->isOwner($user);
    }

    public function manageMembers(User $user, Project $project)
    {
        return $project->isOwner($user);
    }
}