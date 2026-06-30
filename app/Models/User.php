<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Schema;
use App\Models\ActivityLog;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'first_name',
        'last_name',
        'rank_id',
        'title_id',
        'division_id',
        'section_id',
        'is_superadmin',
        'is_active',
        'email',
        'phone_number',
        'address',
        'bio',  
        'password',
        'google2fa',
        'isBound',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_superadmin' => 'boolean',
        'is_active' => 'boolean',
        'isBound' => 'boolean',
    ];

    /**
     * Get the user's full name.
     */
    public function getFullNameAttribute(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    /**
     * Get the user's display name (first name or full name if last name exists).
     */
    public function getDisplayNameAttribute(): string
    {
        if (!empty($this->last_name)) {
            return $this->first_name;
        }
        return $this->name ?? $this->first_name;
    }

    /**
     * Get the todos for the user.
     */
    public function todos(): HasMany
    {
        return $this->hasMany(Todo::class);
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function projectMemberships(): HasMany
    {
        return $this->hasMany(ProjectMember::class);
    }

    public function memberProjectsList()
    {
        try {
            $memberships = $this->projectMemberships()->with('project')->get();
            
            // Filter out any memberships with null projects (database inconsistency)
            $validMemberships = $memberships->filter(function($membership) {
                return $membership->project !== null;
            });
            
            $projects = $validMemberships->pluck('project')->values();
            
            return $projects;
        } catch (\Exception $e) {
            // Log the error and return empty collection
            \Log::error('Error fetching member projects:', [
                'user_id' => $this->id,
                'error' => $e->getMessage()
            ]);
            return collect();
        }
    }

    public function assignedTodos(): HasMany
    {
        // The current schema stores todos in the todos table with user_id as owner/assignee.
        // If you need a separate assignment pivot, add a migration for todo_user and adjust accordingly.
        return $this->hasMany(Todo::class, 'user_id');
    }

    public function assignedSubtasks(): BelongsToMany
    {
        return $this->belongsToMany(Subtask::class, 'subtask_user')->withTimestamps();
    }

        public function roles(): BelongsToMany
        {
            return $this->belongsToMany(Role::class, 'role_user')->withTimestamps();
        }

    public function isProjectMember($projectId)
    {
        return $this->projectMemberships()->where('project_id', $projectId)->exists();
    }

    public function getProjectRole($projectId)
    {
        $member = $this->projectMemberships()->where('project_id', $projectId)->first();
        return $member ? $member->role : null;
    }

    public function rank(): BelongsTo
    {
        return $this->belongsTo(Title::class, 'rank_id');
    }

    public function title(): BelongsTo
    {
        return $this->belongsTo(Title::class);
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    /**
     * Return the user's effective division ID.
     * Falls back to the section's division when division_id is not set directly.
     */
    public function getEffectiveDivisionId(): ?int
    {
        if ($this->division_id !== null) {
            return (int) $this->division_id;
        }

        $this->loadMissing('section');
        return $this->section?->division_id ? (int) $this->section->division_id : null;
    }

    /**
     * Return the user's effective section ID.
     */
    public function getEffectiveSectionId(): ?int
    {
        return $this->section_id !== null ? (int) $this->section_id : null;
    }

    /**
     * Get the tasks assigned to the user.
     */
    public function assignedTasks(): HasMany
    {
        return $this->hasMany(Task::class, 'assigned_to');
    }

    /**
 * Get the tasks created by the user.
 */
public function createdTasks(): HasMany
{
    return $this->hasMany(Task::class, 'created_by');
}

/**
 * Get the project snapshots created by the user.
 */
public function projectSnapshots()
{
    return $this->hasMany(ProjectSnapshot::class, 'created_by');
}

public function isSuperAdmin(): bool
{
    return (bool) $this->is_superadmin;
}

/**
 * Check if user is a Command Group member (view-only, no CRUD).
 */
public function isCommandGroup(): bool
{
    return $this->title && $this->title->name === 'Command Group' && !$this->isSuperAdmin();
}

/**
 * Check if user is a Division Chief (view-only, no CRUD).
 */
public function isDivisionChief(): bool
{
    return $this->title && $this->title->name === 'Division Chief' && !$this->isSuperAdmin();
}

/**
 * Check if user is a Section Chief.
 */
public function isSectionChief(): bool
{
    return $this->title && $this->title->name === 'Section Chief' && !$this->isSuperAdmin();
}

/**
 * Check if user is a Team Leader.
 */
public function isTeamLeader(): bool
{
    return (
        ($this->title && in_array($this->title->name, ['Team Leader', 'Section Chief'], true))
        || $this->hasRole('role.team-leader')
    ) && !$this->isSuperAdmin();
}

/**
 * Check if user can view all projects regardless of owner/member status.
 */
public function canViewAllSystemProjects(): bool
{
    return $this->isSuperAdmin()
        || $this->isCommandGroup()
        || $this->hasRole('project.view-all')
        || $this->hasRole('module.cross-division.access');
}

/**
 * Check if user can view division-wide projects.
 */
public function canViewDivisionProjects(): bool
{
    return $this->isDivisionChief() || $this->hasRole('project.view-division');
}

/**
 * Check if user can view section-scoped projects (projects owned by someone in same section).
 */
public function canViewSectionProjects(): bool
{
    return $this->isSectionChief() || $this->hasRole('project.view-section');
}

/**
 * Check whether the given section ID matches this user's section.
 */
public function canAccessSection(?int $sectionId): bool
{
    if ($this->isSuperAdmin() || $this->hasRole('module.cross-division.access')) {
        return true;
    }

    $effectiveSectionId = $this->getEffectiveSectionId();

    if ($sectionId === null || $effectiveSectionId === null) {
        return false;
    }

    return $effectiveSectionId === (int) $sectionId;
}

/**
 * Backward-compatible alias used by existing code.
 */
public function canViewAllProjects(): bool
{
    return $this->canViewAllSystemProjects() || $this->canViewDivisionProjects() || $this->canViewSectionProjects();
}

/**
 * Check if user can approve projects.
 */
public function canApproveProjects(): bool
{
    return $this->isSuperAdmin() || $this->isDivisionChief();
}

/**
 * Check if user can approve a specific project.
 */
public function canApproveProject(Project $project): bool
{
    if ($this->isSuperAdmin()) {
        return true;
    }

    if (!$this->isDivisionChief()) {
        return false;
    }

    $project->loadMissing('user');

    return $this->division_id !== null
        && $project->user?->division_id !== null
        && $this->division_id === $project->user->division_id;
}

/**
 * Check if user can perform CRUD operations.
 * Command Group and Division Chief users (non-superadmin) can only view.
 */
public function canPerformCRUD(): bool
{
    if (!$this->is_active || !$this->isAssignedUser()) {
        return false;
    }

    return !$this->isCommandGroup() && !$this->isDivisionChief();
}

    /**
     * Determine if the account has at least one system assignment.
     */
    public function isAssignedUser(): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        if ($this->title_id !== null) {
            return true;
        }

        if (!Schema::hasTable('role_user')) {
            return false;
        }

        return $this->roles()->exists();
    }

    /**
     * Get role slugs implied by title (user type).
     */
    public function impliedRoleSlugs(): array
    {
        return self::defaultRoleSlugsForTitleName($this->title?->name);
    }

    /**
     * Get default role slugs for a title name.
     */
    public static function defaultRoleSlugsForTitleName(?string $titleName): array
    {
        return match ($titleName) {
            'Command Group' => [
                'module.cross-division.access',
                'project.view-all',
                'role.team-leader',
            ],
            'Division Chief' => [
                'project.view-division',
                'role.team-leader',
            ],
            'Section Chief' => [
                'project.view-section',
                'role.team-leader',
            ],
            'Team Leader' => [
                'role.team-leader',
            ],
            default => [],
        };
    }

    /**
     * Merge requested explicit role slugs with title defaults.
     */
    public function roleSlugsWithTitleDefaults(array $roleSlugs = []): array
    {
        return array_values(array_unique(array_merge(
            $roleSlugs,
            self::defaultRoleSlugsForTitleName($this->title?->name)
        )));
    }

    /**
     * Get explicit role slugs from role assignments.
     */
    public function explicitRoleSlugs(): array
    {
        if (!Schema::hasTable('roles') || !Schema::hasTable('role_user')) {
            return [];
        }

        if (!$this->relationLoaded('roles')) {
            $this->load('roles');
        }

        return $this->roles->pluck('slug')->filter()->values()->all();
    }

    /**
     * Get all role slugs from explicit assignments plus title-derived roles.
     */
    public function allRoleSlugs(): array
    {
        return array_values(array_unique(array_merge(
            $this->explicitRoleSlugs(),
            $this->impliedRoleSlugs()
        )));
    }

    public function hasRole(string $slug): bool
    {
        return in_array($slug, $this->allRoleSlugs(), true);
    }

    public function hasAnyRole(array $slugs): bool
    {
        if (empty($slugs)) {
            return false;
        }

        return count(array_intersect($this->allRoleSlugs(), $slugs)) > 0;
    }

    /**
     * Sync explicit role assignments by slug.
     */
    public function syncRolesBySlugs(array $slugs): void
    {
        if (!Schema::hasTable('roles') || !Schema::hasTable('role_user')) {
            return;
        }

        $normalized = collect($slugs)
            ->filter(fn ($slug) => is_string($slug) && trim($slug) !== '')
            ->map(fn ($slug) => trim($slug))
            ->unique()
            ->values();

        $roleIds = Role::whereIn('slug', $normalized)->pluck('id')->all();

        $this->roles()->sync($roleIds);
    }

        /**
         * Sync roles and emit a single human-readable activity log entry when the set changes.
         */
        public function syncRolesBySlugsWithLog(array $slugs): void
        {
            if (!Schema::hasTable('roles') || !Schema::hasTable('role_user')) {
                return;
            }

            $normalized = collect($slugs)
                ->filter(fn ($slug) => is_string($slug) && trim($slug) !== '')
                ->map(fn ($slug) => trim($slug))
                ->unique()
                ->values();

            $oldRoleNames = $this->roles()->pluck('name')->sort()->values()->all();

            $roleIds = Role::whereIn('slug', $normalized)->pluck('id')->all();
            $this->roles()->sync($roleIds);

            $newRoleNames = $this->roles()->pluck('name')->sort()->values()->all();

            if ($oldRoleNames !== $newRoleNames) {
                ActivityLog::log('update', $this, [
                    'roles' => [
                        'old' => implode(', ', $oldRoleNames) ?: '(none)',
                        'new' => implode(', ', $newRoleNames) ?: '(none)',
                    ],
                ]);
            }
        }
    /**
     * Check whether user can access division-scoped module data.
     */
    public function canAccessDivision(?int $divisionId): bool
    {
        if ($this->isSuperAdmin() || $this->hasRole('module.cross-division.access')) {
            return true;
        }

        $effectiveDivisionId = $this->getEffectiveDivisionId();

        if ($divisionId === null || $effectiveDivisionId === null) {
            return false;
        }

        return $effectiveDivisionId === (int) $divisionId;
    }

    /**
     * Check if user can access OJT Monitoring module.
     */
    public function canAccessOjtMonitoring(): bool
    {
        return $this->hasRole('module.ojt-monitoring.view');
    }

    public function canManageOjt(): bool
    {
        return $this->isSuperAdmin() || $this->hasRole('module.ojt-monitoring.view');
    }

    /**
     * Get the user's hierarchy level from title.
     */
    public function getHierarchyLevel(): ?int
    {
        return $this->title?->hierarchy_level;
    }

    /**
     * Check if user is within allowed max hierarchy level (1 is highest).
     */
    public function hasHierarchyAccess(int $maxHierarchyLevel): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        $userHierarchyLevel = $this->getHierarchyLevel();

        if ($userHierarchyLevel === null) {
            return false;
        }

        return $userHierarchyLevel <= $maxHierarchyLevel;
    }

    /**
     * Evaluate access rules coming from a menu item JSON object.
     */
    public function canAccessMenuItem($menuItem): bool
    {
        $requiresSuperAdmin = (bool) ($menuItem->requires_superadmin ?? false);
        $maxHierarchyLevel = $menuItem->max_hierarchy_level ?? null;
        $requiredRoles = $menuItem->required_roles ?? [];

        if ($requiresSuperAdmin) {
            return $this->isSuperAdmin();
        }

        if ($maxHierarchyLevel === null) {
                if (is_array($requiredRoles) && !empty($requiredRoles) && !$this->isSuperAdmin() && !$this->hasAnyRole($requiredRoles)) {
                    return false;
                }

                return true;
        }

            if (!$this->hasHierarchyAccess((int) $maxHierarchyLevel)) {
                return false;
            }

            if (is_array($requiredRoles) && !empty($requiredRoles) && !$this->isSuperAdmin() && !$this->hasAnyRole($requiredRoles)) {
                return false;
            }

            return true;
    }

    /**
     * Check if this user can assign tasks to another user
     */
    public function canAssignTo($targetUser): bool
    {
            if (!$targetUser || !$targetUser->is_active) {
            return false;
        }

            if ($this->isSuperAdmin()) {
                return true;
            }

            // Explicit cross-division assignment capability.
            if ($this->hasRole('module.cross-division.access')) {
            return true;
        }

            // Command Group can assign to anyone.
            if ($this->isCommandGroup()) {
                return true;
            }

            // Division Chief can assign within own division.
            if ($this->isDivisionChief()) {
            return $this->division_id === $targetUser->division_id;
        }

            // Team leader capability can assign inside same section.
            if ($this->isTeamLeader()) {
            return $this->division_id === $targetUser->division_id &&
                       $this->section_id === $targetUser->section_id;
        }

        return false;
    }
}

