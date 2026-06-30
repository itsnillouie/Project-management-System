<?php

namespace App\Notifications;

use App\Models\Subtask;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SubtaskAssignedNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly Subtask $subtask,
        private readonly User $actor,
        private readonly bool $isUpdate = false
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
            'title' => $this->isUpdate ? 'Subtask assignment updated' : 'New subtask assigned',
            'message' => sprintf('%s assigned you subtask "%s".', $actorName, $this->subtask->title),
            'type' => $this->isUpdate ? 'subtask_reassigned' : 'subtask_assigned',
            'action_url' => route('todos.index', ['project' => $this->subtask->todo->project_id]),
            'entity_type' => 'subtask',
            'entity_id' => $this->subtask->id,
            'project_id' => $this->subtask->todo->project_id,
            'todo_id' => $this->subtask->todo_id,
            'subtask_id' => $this->subtask->id,
            'subtask_title' => $this->subtask->title,
        ];
    }
}
