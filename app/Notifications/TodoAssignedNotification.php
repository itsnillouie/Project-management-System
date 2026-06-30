<?php

namespace App\Notifications;

use App\Models\Todo;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TodoAssignedNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly Todo $todo,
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
            'title' => $this->isUpdate ? 'Task assignment updated' : 'New task assigned',
            'message' => sprintf('%s assigned you task "%s".', $actorName, $this->todo->title),
            'type' => $this->isUpdate ? 'todo_reassigned' : 'todo_assigned',
            'action_url' => route('todos.index', ['project' => $this->todo->project_id]),
            'entity_type' => 'todo',
            'entity_id' => $this->todo->id,
            'project_id' => $this->todo->project_id,
            'todo_id' => $this->todo->id,
            'todo_title' => $this->todo->title,
        ];
    }
}
