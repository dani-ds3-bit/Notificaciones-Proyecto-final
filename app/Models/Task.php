<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'project_id',
        'name',
        'description',
        'assignee_id',
        'status',
        'estimated_hours',
        'actual_hours',
    ];

    const STATUSES = [
        'agendado'    => 'Agendado',
        'en_proceso'  => 'En proceso',
        'en_revision' => 'En revision',
        'finalizado'  => 'Finalizado',
    ];

    protected function casts(): array
    {
        return [
            'estimated_hours' => 'decimal:2',
            'actual_hours'    => 'decimal:2',
        ];
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    // usuario asignado a la tarea (puede ir vacio al inicio)
    public function assignee()
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    public function isFinished()
    {
        return $this->status == 'finalizado';
    }

    // diferencia entre horas reales y estimadas
    public function hoursDifference()
    {
        if ($this->actual_hours === null) {
            return null;
        }

        return (float) $this->actual_hours - (float) $this->estimated_hours;
    }
}