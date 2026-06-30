<?php

namespace App\Notifications;

use App\Models\Project;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ProjectRejectedNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly Project $project,
        private readonly User $actor,
        private readonly ?string $reason = null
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
            'title' => 'Project rejected',
            'message' => sprintf('%s rejected your project "%s".', $actorName, $this->project->name),
            'type' => 'project_rejected',
            'action_url' => route('projects.edit', $this->project),
            'entity_type' => 'project',
            'entity_id' => $this->project->id,
            'project_id' => $this->project->id,
            'project_name' => $this->project->name,
            'approval_status' => $this->project->approval_status,
            'rejection_reason' => $this->reason,
        ];
    }
}