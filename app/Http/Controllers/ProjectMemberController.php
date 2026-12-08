<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use App\Notifications\ProjectAssigned;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ProjectMemberController extends Controller
{
    // agregar colaborador al proyecto
    public function store(Request $request, Project $project)
    {
        Gate::authorize('manageMembers', $project);

        $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        $user = User::find($request->user_id);

        if ($project->isMember($user)) {
            return back()->with('error', 'Ese usuario ya es parte del proyecto');
        }

        $project->collaborators()->attach($user->id);

        $user->notify(new ProjectAssigned($project));

        $project->log('agrego a ' . $user->username . ' como colaborador');

        return back()->with('success', 'Colaborador agregado');
    }

    public function destroy(Project $project, User $user)
    {
        Gate::authorize('manageMembers', $project);

        $project->collaborators()->detach($user->id);

        // sus tareas de este proyecto se quedan sin asignar
        $project->tasks()->where('assignee_id', $user->id)->update(['assignee_id' => null]);

        $project->log('quito a ' . $user->username . ' del proyecto');

        return back()->with('success', 'Colaborador eliminado');
    }
}
