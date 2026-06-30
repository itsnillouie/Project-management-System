<?php

namespace App\Notifications;

use App\Models\Project;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ProjectApprovalRequestedNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly Project $project,
        private readonly User $actor,
        private readonly bool $isResubmission = false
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
            'title' => $this->isResubmission ? 'Project resubmitted for approval' : 'Project awaiting approval',
            'message' => sprintf(
                '%s %s "%s" and it is waiting for your approval.',
                $actorName,
                $this->isResubmission ? 'resubmitted' : 'submitted',
                $this->project->name
            ),
            'type' => $this->isResubmission ? 'project_resubmitted' : 'project_approval_requested',
            'action_url' => route('projects.index'),
            'entity_type' => 'project',
            'entity_id' => $this->project->id,
            'project_id' => $this->project->id,
            'project_name' => $this->project->name,
            'approval_status' => $this->project->approval_status,
        ];
    }
}