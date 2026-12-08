<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskAssigned;
use App\Notifications\TaskStatusChanged;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    // cualquier miembro del proyecto puede crear tareas
    public function store(TaskRequest $request, Project $project)
    {
        Gate::authorize('view', $project); // si no es del proyecto da error 403

        if ($project->isFinished()) { // revisa si el proyecto ya termino
            return back()->with('error', 'El proyecto ya esta finalizado');
        }

        $error = $this->checkAssignee($project, $request->assignee_id); // revisa a quien se le puede asignar
        if ($error) {
            return back()->with('error', $error)->withInput();
        }


        // se crea y se guarda la tarea
        $task = $project->tasks()->create([
            'name'            => $request->name,
            'description'     => $request->description,
            'estimated_hours' => $request->estimated_hours,
            'assignee_id'     => $request->assignee_id,
            'status'          => 'agendado',
        ]);

        $project->log('creo la tarea ' . $task->name);

        $this->notifyAssignee($task); // se le avisa al asignado

        return back()->with('success', 'Tarea creada');
    }

    // solo el encargado o el asignado pueden editar
    public function edit(Task $task)
    {
        $project = $task->project;
        Gate::authorize('view', $project);

        if (! $this->canEdit($task)) {
            return back()->with('error', 'Solo el encargado del proyecto o el asignado pueden editar la tarea');
        }

        $members = $project->members();

        return view('tasks.edit', compact('task', 'project', 'members'));
    }

    public function update(TaskRequest $request, Task $task)
    {
        $project = $task->project;
        Gate::authorize('view', $project);

        if (! $this->canEdit($task)) {
            return back()->with('error', 'Solo el encargado del proyecto o el asignado pueden editar la tarea');
        }

        $data = [
            'name'            => $request->name,
            'description'     => $request->description,
            'estimated_hours' => $request->estimated_hours,
        ];

        // el asignado solo lo cambia el encargado
        $asignadoAnterior = $task->assignee_id;

        if ($project->isOwner(auth()->user())) {
            $error = $this->checkAssignee($project, $request->assignee_id);
            if ($error) {
                return back()->with('error', $error)->withInput();
            }
            $data['assignee_id'] = $request->assignee_id;
        }

        $task->update($data);

        $project->log('edito la tarea ' . $task->name);

        if ($task->assignee_id != $asignadoAnterior) {
            $this->notifyAssignee($task);
        }

        return redirect()->route('projects.show', $project)->with('success', 'Tarea actualizada');
    }

    public function destroy(Task $task)
    {
        $project = $task->project;
        Gate::authorize('update', $project);   // solo el encargado

        $project->log('elimino la tarea ' . $task->name);

        $task->delete();

        return back()->with('success', 'Tarea eliminada');
    }

    // cambia el estado de la tarea (solo el encargado puede finalizarla)
    public function updateStatus(Request $request, Task $task)
    {
        $project = $task->project;
        Gate::authorize('view', $project);

        if ($project->isFinished()) {
            return back()->with('error', 'El proyecto ya esta finalizado');
        }

        // al finalizar pide las horas reales
        $request->validate([
            'status'       => ['required', 'in:agendado,en_proceso,en_revision,finalizado'],
            'actual_hours' => ['required_if:status,finalizado', 'nullable', 'numeric', 'min:0.1', 'max:999'],
        ]);

        if ($request->status == 'finalizado' && ! $project->isOwner(auth()->user())) {
            return back()->with('error', 'Solo el encargado del proyecto puede finalizar tareas');
        }

        if ($request->status == $task->status) {
            return back()->with('error', 'La tarea ya tiene ese estado');
        }

        $estadoAnterior = $task->status;

        $task->status = $request->status;

        if ($request->status == 'finalizado') {
            $task->actual_hours = $request->actual_hours;
        } else {
            // si se regresa de estado se borran las horas reales
            $task->actual_hours = null;
        }

        $task->save();

        $texto = 'cambio la tarea ' . $task->name . ' de ' . Task::STATUSES[$estadoAnterior]
               . ' a ' . Task::STATUSES[$task->status];

        if ($task->status == 'finalizado') {
            $texto = $texto . ' (' . $task->actual_hours . ' h reales de ' . $task->estimated_hours . ' h estimadas)';
        }

        $project->log($texto);

        // aviso al asignado si no fue el quien la cambio
        if ($task->assignee && $task->assignee_id != auth()->id()) {
            $task->assignee->notify(new TaskStatusChanged($task, $estadoAnterior));
        }

        return back()->with('success', 'Estado actualizado');
    }

    // el encargado puede asignar a cualquiera; un colaborador solo a si mismo si esta libre
    public function assign(Request $request, Task $task)
    {
        $project = $task->project;
        Gate::authorize('view', $project);

        if ($project->isFinished()) {
            return back()->with('error', 'El proyecto ya esta finalizado');
        }

        $request->validate([
            'assignee_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $esJefe = $project->isOwner(auth()->user());

        if (! $esJefe && $task->assignee_id && $task->assignee_id != auth()->id()) {
            return back()->with('error', 'Esa tarea ya esta asignada a otra persona');
        }

        $error = $this->checkAssignee($project, $request->assignee_id);
        if ($error) {
            return back()->with('error', $error);
        }

        $task->assignee_id = $request->assignee_id;
        $task->save();
        $task->load('assignee');

        if ($task->assignee) {
            $project->log('asigno la tarea ' . $task->name . ' a ' . $task->assignee->username);
        } else {
            $project->log('dejo sin asignar la tarea ' . $task->name);
        }

        $this->notifyAssignee($task);

        return back()->with('success', 'Asignacion actualizada');
    }

    // regresa el mensaje de error o null si se puede asignar
    private function checkAssignee(Project $project, $assigneeId)
    {
        if (! $assigneeId) {
            return null;
        }

        $assignee = User::find($assigneeId);

        if (! $project->isMember($assignee)) {
            return 'Ese usuario no es miembro del proyecto';
        }

        if (! $project->isOwner(auth()->user()) && $assigneeId != auth()->id()) {
            return 'Solo puedes asignarte tareas a ti mismo';
        }

        return null;
    }

    private function canEdit(Task $task)
    {
        $user = auth()->user();

        if ($task->project->isOwner($user)) {
            return true;
        }

        if ($task->assignee_id == $user->id) {
            return true;
        }

        return false;
    }

    // no avisa si se la asigno el mismo
    private function notifyAssignee(Task $task)
    {
        if ($task->assignee_id && $task->assignee_id != auth()->id()) {
            $task->assignee->notify(new TaskAssigned($task));
        }
    }
}
