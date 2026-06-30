<?php

namespace App\Services;

use App\Models\Project;
use App\Models\Subtask;
use App\Models\Todo;
use App\Models\User;
use App\Notifications\ProjectAssignedNotification;
use App\Notifications\ProjectCreatedNotification;
use App\Notifications\ProjectApprovalRequestedNotification;
use App\Notifications\SubtaskAssignedNotification;
use App\Notifications\TodoAssignedNotification;
use App\Notifications\ProjectRejectedNotification;
use Illuminate\Support\Collection;

class ProjectApprovalNotificationService
{
    /**
     * Kept for backward compatibility; approval workflow is optional.
     */
    public function getApproversForProject(Project $project): Collection
    {
        $project->loadMissing('user');
        $creatorDivisionId = $project->user?->division_id;

        return User::query()
            ->with('title')
            ->where('is_active', true)
            ->where(function ($query) use ($creatorDivisionId) {
                $query->where(function ($superAdminQuery) {
                    $superAdminQuery->where('is_superadmin', true);
                });

                if ($creatorDivisionId !== null) {
                    $query->orWhere(function ($divisionChiefQuery) use ($creatorDivisionId) {
                        $divisionChiefQuery
                            ->where('division_id', $creatorDivisionId)
                            ->whereHas('title', function ($titleQuery) {
                                $titleQuery->where('name', 'Division Chief');
                            });
                    });
                }
            })
            ->get()
            ->unique('id')
            ->values();
    }

    public function notifyProjectCreated(Project $project, User $actor): void
    {
        $project->loadMissing('members', 'user');

        $recipientIds = $project->members
            ->pluck('user_id')
            ->filter(fn ($id) => (int) $id !== (int) $actor->id)
            ->unique()
            ->values();

        if ($recipientIds->isEmpty()) {
            return;
        }

        User::whereIn('id', $recipientIds)->where('is_active', true)->get()
            ->each(fn (User $recipient) => $recipient->notify(new ProjectCreatedNotification($project, $actor)));
    }

    public function notifyProjectAssignments(Project $project, User $actor, array $userIds): void
    {
        $project->loadMissing('members');

        $recipientIds = collect($userIds)
            ->filter(fn ($id) => is_numeric($id) && (int) $id !== (int) $actor->id)
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        if ($recipientIds->isEmpty()) {
            return;
        }

        $memberRolesByUser = $project->members->pluck('role', 'user_id');

        User::whereIn('id', $recipientIds)->where('is_active', true)->get()
            ->each(function (User $recipient) use ($project, $actor, $memberRolesByUser) {
                $recipient->notify(new ProjectAssignedNotification(
                    $project,
                    $actor,
                    $memberRolesByUser->get($recipient->id)
                ));
            });
    }

    public function notifyTodoAssignments(Todo $todo, User $actor, array $userIds, bool $isUpdate = false): void
    {
        $recipientIds = collect($userIds)
            ->filter(fn ($id) => is_numeric($id) && (int) $id !== (int) $actor->id)
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        if ($recipientIds->isEmpty()) {
            return;
        }

        User::whereIn('id', $recipientIds)->where('is_active', true)->get()
            ->each(fn (User $recipient) => $recipient->notify(new TodoAssignedNotification($todo, $actor, $isUpdate)));
    }

    public function notifySubtaskAssignments(Subtask $subtask, User $actor, array $userIds, bool $isUpdate = false): void
    {
        $subtask->loadMissing('todo');

        $recipientIds = collect($userIds)
            ->filter(fn ($id) => is_numeric($id) && (int) $id !== (int) $actor->id)
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        if ($recipientIds->isEmpty()) {
            return;
        }

        User::whereIn('id', $recipientIds)->where('is_active', true)->get()
            ->each(fn (User $recipient) => $recipient->notify(new SubtaskAssignedNotification($subtask, $actor, $isUpdate)));
    }

    public function notifyProjectSubmitted(Project $project, bool $isResubmission = false): void
    {
        $project->loadMissing('user');
        $approvers = $this->getApproversForProject($project)->reject(function (User $user) use ($project) {
            return $user->id === $project->user_id;
        });

        foreach ($approvers as $approver) {
            $approver->notify(new ProjectApprovalRequestedNotification($project, $project->user, $isResubmission));
        }
    }

    public function notifyProjectApproved(Project $project, User $actor): void
    {
        // Approval notifications are now mapped to a project-created style alert
        // because project approval is automatic in the current workflow.
        $this->notifyProjectCreated($project, $actor);
    }

    public function notifyProjectRejected(Project $project, User $actor, ?string $reason): void
    {
        $project->loadMissing('user');

        if ($project->user && $project->user->id !== $actor->id) {
            $project->user->notify(new ProjectRejectedNotification($project, $actor, $reason));
        }
    }
}