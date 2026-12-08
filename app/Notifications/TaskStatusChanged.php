<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskStatusChanged extends Notification
{
    public $task;
    public $oldStatus;

    // oldStatus es el estado que tenia antes del cambio
    public function __construct(Task $task, $oldStatus)
    {
        $this->task = $task;
        $this->oldStatus = $oldStatus;
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $antes   = Task::STATUSES[$this->oldStatus];
        $despues = Task::STATUSES[$this->task->status];

        return (new MailMessage)
            ->subject('Cambio de estado en tu tarea')
            ->greeting('Hola ' . $notifiable->name)
            ->line('Tu tarea ' . $this->task->name . ' cambio de ' . $antes . ' a ' . $despues)
            ->action('Ver proyecto', route('projects.show', $this->task->project_id));
    }

    public function toArray(object $notifiable): array
    {
        $antes   = Task::STATUSES[$this->oldStatus];
        $despues = Task::STATUSES[$this->task->status];

        return [
            'message' => 'Tu tarea ' . $this->task->name . ' cambio de ' . $antes . ' a ' . $despues,
            'url'     => route('projects.show', $this->task->project_id),
        ];
    }
}
