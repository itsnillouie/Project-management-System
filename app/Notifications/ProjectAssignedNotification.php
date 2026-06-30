<?php

namespace App\Notifications;

use App\Models\Project;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ProjectAssignedNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly Project $project,
        private readonly User $actor,
        private readonly ?string $projectRole = null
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
        $roleSegment = $this->projectRole ? sprintf(' as %s', $this->projectRole) : '';

        return [
            'title' => 'You were assigned to a project',
            'message' => sprintf('%s assigned you to "%s"%s.', $actorName, $this->project->name, $roleSegment),
            'type' => 'project_assigned',
            'action_url' => route('todos.index', ['project' => $this->project->id]),
            'entity_type' => 'project',
            'entity_id' => $this->project->id,
            'project_id' => $this->project->id,
            'project_name' => $this->project->name,
            'project_role' => $this->projectRole,
        ];
    }
}
