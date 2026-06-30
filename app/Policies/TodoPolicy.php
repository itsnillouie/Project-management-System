<?php

namespace App\Policies;

use App\Models\Todo;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TodoPolicy
{
    /**
     * Determine whether the user can view any todos.
     */
    public function viewAny(User $user): bool
    {
        // Any authenticated user can see todos they are part of
        return true;
    }

    /**
     * Determine whether the user can view the todo.
     */
    public function view(User $user, Todo $todo): bool
    {
        // Managers of the project or assigned users can view
        return $user->id === $todo->user_id
            || $todo->assignedUsers->contains($user)
            || $todo->project->canManage($user->id);
    }

    /**
     * Determine whether the user can create todos.
     */
    public function create(User $user, $project = null): bool
    {
        // Only project managers or members can create in a project
        if ($project) {
            return $project->canManage($user->id) || $project->isMember($user->id);
        }
        return true; // fallback
    }

    /**
     * Determine whether the user can update the todo.
     */
    public function update(User $user, Todo $todo): bool
    {
        // Managers or assigned users can update
        return $user->id === $todo->user_id
            || $todo->assignedUsers->contains($user)
            || $todo->project->canManage($user->id);
    }

    /**
     * Determine whether the user can delete the todo.
     */
    public function delete(User $user, Todo $todo): bool
    {
        // Only managers can delete
        return $todo->project->canManage($user->id);
    }

    /**
     * Determine whether the user can toggle the todo completion status.
     */
    public function toggle(User $user, Todo $todo): bool
    {
        // Assigned users and managers can toggle
        return $user->id === $todo->user_id
            || $todo->assignedUsers->contains($user)
            || $todo->project->canManage($user->id);
    }

    /**
     * Determine whether the user can restore the todo.
     */
    public function restore(User $user, Todo $todo): bool
    {
        return $todo->project->canManage($user->id);
    }

    /**
     * Determine whether the user can permanently delete the todo.
     */
    public function forceDelete(User $user, Todo $todo): bool
    {
        return $todo->project->canManage($user->id);
    }
}