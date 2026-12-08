<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = ['name', 'description', 'status', 'owner_id'];

    // estados posibles del proyecto
    const STATUSES = [
        'agendado'   => 'Agendado',
        'en_proceso' => 'En proceso',
        'finalizado' => 'Finalizado',
    ];

    // encargado del proyecto
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function collaborators()
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    // historial, lo mas nuevo primero
    public function activities()
    {
        return $this->hasMany(Activity::class)->latest();
    }

    public function isOwner(User $user)
    {
        if ($this->owner_id == $user->id) {
            return true;
        }

        return false;
    }

    // checa si es encargado o colaborador
    public function isMember(User $user)
    {
        if ($this->isOwner($user)) {
            return true;
        }

        if ($this->collaborators->contains($user)) {
            return true;
        }

        return false;
    }

    // encargado + colaboradores, para el select de asignar tarea
    public function members()
    {
        return collect([$this->owner])->merge($this->collaborators);
    }

    // no deja finalizar si todavia hay tareas sin terminar
    public function canBeFinished()
    {
        $pendientes = $this->tasks()->where('status', '!=', 'finalizado')->count();

        if ($pendientes == 0) {
            return true;
        }

        return false;
    }

    public function isFinished()
    {
        return $this->status == 'finalizado';
    }

    // registra un movimiento en el historial del proyecto
    public function log($description)
    {
        Activity::create([
            'project_id'  => $this->id,
            'user_id'     => auth()->id(),
            'description' => $description,
        ]);
    }
}