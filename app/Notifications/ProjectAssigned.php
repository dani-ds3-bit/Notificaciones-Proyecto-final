<?php

namespace App\Notifications;

use App\Models\Project;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

// aviso cuando agregan al usuario a un proyecto
class ProjectAssigned extends Notification
{
    public $project;

    public function __construct(Project $project)
    {
        $this->project = $project;
    }

    // se guarda en bd con campanita y tambien se envia por correo
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Te agregaron a un proyecto')
            ->greeting('Hola ' . $notifiable->name)
            ->line('Te agregaron al proyecto ' . $this->project->name)
            ->action('Ver proyecto', route('projects.show', $this->project));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'message' => 'Te agregaron al proyecto ' . $this->project->name,
            'url'     => route('projects.show', $this->project),
        ];
    }
}
