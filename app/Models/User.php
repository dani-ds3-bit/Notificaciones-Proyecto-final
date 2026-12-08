<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'last_name',
        'username',
        'phone',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // proyectos donde soy el encargado
    public function ownedProjects()
    {
        return $this->hasMany(Project::class, 'owner_id');
    }

    // proyectos donde soy colaborador
    public function projects()
    {
        return $this->belongsToMany(Project::class)->withTimestamps();
    }

    public function assignedTasks()
    {
        return $this->hasMany(Task::class, 'assignee_id');
    }

    // junta los proyectos propios y en los que colaboro
    public function allProjects()
    {
        $comoEncargado   = $this->ownedProjects;
        $comoColaborador = $this->projects;

        return $comoEncargado->merge($comoColaborador)->sortByDesc('created_at');
    }

    public function fullName()
    {
        return $this->name . ' ' . $this->last_name;
    }
}