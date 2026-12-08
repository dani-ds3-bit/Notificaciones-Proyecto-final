<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class ProjectController extends Controller
{
    // solo muestra proyectos donde participo
    public function index()
    {
        $projects = auth()->user()->allProjects();

        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(ProjectRequest $request)
    {
        $project = Project::create([
            'name'        => $request->name,
            'description' => $request->description,
            'status'      => 'agendado',
            'owner_id'    => auth()->id(), // el creador queda como encargado
        ]);

        $project->log('creo el proyecto');

        return redirect()->route('projects.show', $project)->with('success', 'Proyecto creado');
    }

    public function show(Project $project)
    {
        Gate::authorize('view', $project);

        $project->load('owner', 'collaborators', 'tasks.assignee');

        // usuarios que se pueden agregar (sin el encargado ni los que ya estan)
        $yaEstan = $project->collaborators->pluck('id');
        $yaEstan->push($project->owner_id);

        $availableUsers = User::whereNotIn('id', $yaEstan)->orderBy('name')->get();

        return view('projects.show', compact('project', 'availableUsers'));
    }

    public function edit(Project $project)
    {
        Gate::authorize('update', $project);

        return view('projects.edit', compact('project'));
    }

    public function update(ProjectRequest $request, Project $project)
    {
        Gate::authorize('update', $project);

        // valida que no queden tareas pendientes antes de finalizar
        if ($request->status == 'finalizado' && ! $project->canBeFinished()) {
            return back()
                ->withErrors(['status' => 'No puedes finalizar el proyecto: hay tareas sin terminar'])
                ->withInput();
        }

        $statusAnterior = $project->status;

        $project->fill($request->validated());
        $cambiaronDatos = $project->isDirty(['name', 'description']);
        $project->save();

        // guardo en el historial
        if ($cambiaronDatos) {
            $project->log('edito los datos del proyecto');
        }

        if ($statusAnterior != $project->status) {
            $project->log('cambio el status del proyecto de '
                . Project::STATUSES[$statusAnterior] . ' a ' . Project::STATUSES[$project->status]);
        }

        return redirect()->route('projects.show', $project)->with('success', 'Proyecto actualizado');
    }

    public function history(Project $project)
    {
        Gate::authorize('view', $project);

        $project->load('activities.user');

        return view('projects.history', compact('project'));
    }

    // las tareas y el historial se borran en cascada
    public function destroy(Project $project)
    {
        Gate::authorize('delete', $project);

        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Proyecto eliminado');
    }
}
