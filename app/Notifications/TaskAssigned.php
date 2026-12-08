<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskAssigned extends Notification
{
    public $task;

    public function __construct(Task $task)
    {
        $this->task = $task;
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Nueva tarea asignada')
            ->greeting('Hola ' . $notifiable->name)
            ->line('Te asignaron la tarea ' . $this->task->name . ' en el proyecto ' . $this->task->project->name)
            ->action('Ver proyecto', route('projects.show', $this->task->project_id));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'message' => 'Te asignaron la tarea ' . $this->task->name
                       . ' en el proyecto ' . $this->task->project->name,
            'url'     => route('projects.show', $this->task->project_id),
        ];
    }
}
