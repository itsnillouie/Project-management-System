<?php

namespace App\Notifications;

use App\Models\Project;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ProjectCreatedNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly Project $project,
        private readonly User $actor
    ) {
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $actorName = $this->actor->full_name ?: $this->actor->name;

        return [
            'title' => 'New project created',
            'message' => sprintf('%s created a new project: "%s".', $actorName, $this->project->name),
            'type' => 'project_created',
            'action_url' => route('todos.index', ['project' => $this->project->id]),
            'entity_type' => 'project',
            'entity_id' => $this->project->id,
            'project_id' => $this->project->id,
            'project_name' => $this->project->name,
        ];
    }
}
