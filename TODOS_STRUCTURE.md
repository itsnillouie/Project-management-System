# Project Todos & Subtasks Structure

## Overview
The project management system uses a hierarchical task structure with **Todos** as parent tasks and **Subtasks** as child tasks. Both support tracking completion rates, priorities, and multi-user assignment.

---

## 1. Todo Model Structure

### Location
[app/Models/Todo.php](app/Models/Todo.php)

### Database Fields (Fillable)
```
- title                (string, required)
- description          (string, nullable)
- priority             (enum: 'low', 'medium', 'high')
- status               (enum: 'pending', 'delay', 'in_progress', 'completed')
- due_date             (date, nullable)
- start_date           (date, nullable)
- created_at           (timestamp)
- completed_at         (timestamp, nullable)
- progress_updated_at  (datetime, nullable)
- user_id              (foreign key - creator)
- project_id           (foreign key - parent project)
- project_activity_id  (foreign key - associated activity, nullable)
- completion_rate      (decimal:2, 0-100%)
- task_weight          (decimal:2, 0-100%, part of project total)
- remarks              (text, nullable)
- completion_image     (string/path, nullable)
```

### Relationships
- **user()** - BelongsTo - User who created the todo
- **project()** - BelongsTo - Parent project
- **projectActivity()** - BelongsTo - Associated project activity
- **assignedUsers()** - BelongsToMany - Users assigned to this todo (pivot table: `todo_user`)
- **subtasks()** - HasMany - Child subtasks
- **statusHistory()** - HasMany - Status change history records

### Scopes (Query Filters)
```php
$todo->completed()      // where status = 'completed'
$todo->pending()        // where status = 'pending'
$todo->inProgress()     // where status = 'in_progress'
$todo->delayed()        // where status = 'delay'
```

---

## 2. Subtask Model Structure

### Location
[app/Models/Subtask.php](app/Models/Subtask.php)

### Database Fields (Fillable)
```
- title                (string, required)
- description          (string, nullable)
- priority             (enum: 'low', 'medium', 'high')
- status               (enum: 'pending', 'in_progress', 'completed')
- start_date           (date, nullable)
- due_date             (date, nullable)
- completed_at         (timestamp, nullable)
- progress_updated_at  (datetime, nullable)
- todo_id              (foreign key - parent todo, required)
- completion_rate      (decimal:2, 0-100%)
- task_weight          (decimal:2, 0-100%, part of parent todo)
- remarks              (text, nullable)
- completion_image     (string/path, nullable)
- created_by           (foreign key - creator)
```

### Relationships
- **todo()** - BelongsTo - Parent todo
- **assignedUsers()** - BelongsToMany - Users assigned to this subtask (pivot table: `subtask_user`)
- **createdByUser()** - BelongsTo - User who created the subtask

### Scopes (Query Filters)
```php
$subtask->completed()       // where status = 'completed'
$subtask->pending()         // where status = 'pending'
$subtask->inProgress()      // where status = 'in_progress'
$subtask->byPriority($p)    // where priority = $p
```

### Special Attributes (Computed)
```php
$subtask->priority_color    // CSS classes for priority display
$subtask->status_color      // CSS classes for status display
$subtask->status_text       // Human-readable status text
```

---

## 3. Editing Todos

### TodoController Methods
[app/Http/Controllers/TodoController.php](app/Http/Controllers/TodoController.php)

#### Create (store)
**Route:** `POST /todos` or project-specific  
**Validation Rules:**
```
- title: required|string|max:255
- description: nullable|string
- priority: required|in:low,medium,high
- status: nullable|in:pending,delay,in_progress,completed
- start_date: nullable|date|after_or_equal:today
- due_date: nullable|date
- remarks: nullable|string
- assigned_to: nullable|array of user IDs
- project_id: required|exists:projects,id
- project_activity_id: nullable|exists:project_activities,id
- completion_rate: nullable|numeric|0-100
- task_weight: nullable|numeric|0-100 (default: 10)
- progress_updated_at: nullable|date
```

**Important Logic:**
- All task weights in a project must total ≤ 100%
- Auto-assigns `progress_updated_at` to now() if not provided
- Normalizes completion fields based on status
- Records initial status in `TodoStatusHistory`
- Creates pivot table entries for assigned users
- Sends notifications to newly assigned users

#### Update (update)
**Route:** `PUT/PATCH /todos/{todo}`  
**Same validation as create**

**Important Logic:**
- Only managers/leads can edit todos assigned to others
- Members can only edit todos assigned to them or created by them
- Validates total project task weight hasn't exceeded
- Tracks status changes in `TodoStatusHistory`
- Only notifies users newly assigned (not existing)
- Syncs user assignments via pivot table

#### Read (show)
**Route:** `GET /todos/{todo}`  
**Returns:** JSON with all todo details and relationships

**Important Logic:**
- Enforces project access permissions
- Loads all relationships (project, activity, assigned users, subtasks)

#### Delete (destroy)
**Route:** `DELETE /todos/{todo}`

**Important Logic:**
- Members can only delete todos they created or are assigned to
- Managers/leads can delete any todo in their project

#### Toggle Status (toggleComplete)
**Route:** `PUT/PATCH /todos/{todo}/toggle-complete`  
**Accepts:** `status` parameter (pending, delay, in_progress, completed)

**Important Logic:**
- Same permission rules as update
- Can set specific status or cycle through statuses
- Sets `completed_at` automatically when status = completed

#### Update Completion Date
**Route:** `PUT/PATCH /todos/{todo}/completion-date`  
**Payload:** `{ "completed_at": "2026-05-06" }`

**Important Logic:**
- Setting `completed_at` automatically sets status to 'completed'
- Clears it sets status to 'in_progress'

#### List Todos (index)
**Route:** `GET /todos?project={projectId}`

**Important Logic:**
- Managers/leads see all project todos
- Members see only todos assigned to them or created by them
- Returns todos with subtasks, assigned users, and project activity info
- Separate query for subtasks based on user role

---

## 4. Editing Subtasks

### SubtaskController Methods
[app/Http/Controllers/SubtaskController.php](app/Http/Controllers/SubtaskController.php)

#### Create (store)
**Route:** `POST /subtasks`  
**Validation Rules:**
```
- title: required|string|max:255
- description: nullable|string
- priority: required|in:low,medium,high
- status: nullable|in:pending,in_progress,completed
- start_date: nullable|date
- due_date: nullable|date
- assigned_to: nullable|array of user IDs
- todo_id: required|exists:todos,id
- completion_rate: nullable|numeric|0-100
- task_weight: nullable|numeric|0-100 (default: 5)
- progress_updated_at: nullable|date
```

**Important Logic:**
- Subtask dates must fall within parent todo's date range
- Subtask weight must not exceed remaining parent todo weight allowance
- Only users assigned to parent todo can be assigned to subtask
- Members can only create subtasks for themselves
- Auto-calculates parent todo completion rate from all subtasks
- Auto-updates parent todo status based on subtask completion

#### Update (update)
**Route:** `PUT/PATCH /subtasks/{subtask}`  
**Same validation as create**

**Important Logic:**
- Same permission rules as create
- Members can only edit subtasks assigned to them or created by them
- Validates date windows and weight limits
- Syncs assigned users (pivot table)
- Only notifies newly assigned users
- Recalculates parent todo completion and status

#### Delete (destroy)
**Route:** `DELETE /subtasks/{subtask}`

**Important Logic:**
- Members can only delete subtasks they created or are assigned to
- Recalculates parent todo completion rate after deletion
- If no subtasks remain, resets parent todo to 'pending' status

#### Read (show)
**Route:** `GET /subtasks/{subtask}`  
**Returns:** Subtask with relationships

#### List (index)
**Route:** `GET /subtasks/{todo}`  
**Returns:** All subtasks for a specific todo

---

## 5. Key Business Logic

### Task Weight System
- **Project-level:** All todos in a project must total ≤ 100%
- **Todo-level:** All subtasks in a todo must total ≤ 100%
- Default todo weight: 10%
- Default subtask weight: 5%
- Prevents exceeding allocation with validation errors

### Completion Rate Calculation
**For Todos with Subtasks:**
```
completion_rate = (sum of (subtask_completion_rate * subtask_weight)) / total_weight * 100
```
If no weights assigned, falls back to simple percentage of completed subtasks.

**Parent-Child Auto-Sync:**
- When any subtask changes, parent todo recalculates automatically
- When all subtasks completed → parent automatically marked completed
- When no subtasks completed → parent marked pending
- When some subtasks completed → parent marked in_progress
- Exception: If parent manually set to 'delay', stays until manually changed

### User Assignment
- **Many-to-Many Model:** Via `todo_user` and `subtask_user` pivot tables
- **Restrictions:** 
  - Subtask assignees must be subset of parent todo assignees
  - Members can only assign to themselves
  - Managers/leads have full control
- **Notifications:** Sent only to newly assigned users (not existing)

### Status Values
**Todos:** `pending`, `delay`, `in_progress`, `completed`  
**Subtasks:** `pending`, `in_progress`, `completed`

### Access Control
- **Managers/Leads:** Can view, edit, delete all todos/subtasks
- **Members:** Can only see/edit todos assigned to them or created by them
- **Project Owners:** Can manage all project work
- **View-All Permission:** Global admin can see everything

### Progress Tracking
- `completion_rate` (0-100): Manual or calculated
- `completed_at`: Timestamp when marked complete
- `progress_updated_at`: Last time completion status changed
- `statusHistory()` relation: Tracks all status changes with user and timestamp

---

## 6. Relationships Diagram

```
Project
├── todos (HasMany)
│   ├── assigned_users (BelongsToMany → User via todo_user)
│   ├── subtasks (HasMany)
│   │   ├── assigned_users (BelongsToMany → User via subtask_user)
│   │   ├── created_by_user (BelongsTo → User)
│   │   └── todo (BelongsTo → Todo)
│   ├── user (BelongsTo → User, creator)
│   ├── project_activity (BelongsTo → ProjectActivity)
│   └── status_history (HasMany → TodoStatusHistory)
└── project_activities (HasMany)

Pivot Tables:
- todo_user (user_id, todo_id, timestamps)
- subtask_user (user_id, subtask_id, timestamps)
```

---

## 7. Common Workflows

### Creating a Todo with Multiple Assignments
```php
$todo = Todo::create([
    'title' => 'New Task',
    'priority' => 'high',
    'project_id' => $projectId,
    'user_id' => Auth::id(),
    'task_weight' => 15,
]);

$todo->assignedUsers()->attach([userId1, userId2, userId3]);
// Notifications sent automatically in controller
```

### Creating Subtasks for a Todo
```php
$subtask = Subtask::create([
    'title' => 'Subtask 1',
    'todo_id' => $todo->id,
    'created_by' => Auth::id(),
    'task_weight' => 25,
]);

$subtask->assignedUsers()->attach([userIdFromTodoAssignees]);
// Parent todo auto-recalculates completion rate
```

### Checking Completion
```php
// Manual check
if ($todo->completion_rate >= 100) {
    $todo->status = 'completed';
    $todo->save();
}

// Or let the system auto-calculate from subtasks
```

---

## 8. API Response Examples

### List Todos Response
```json
{
  "todos": [
    {
      "id": 1,
      "title": "Build Dashboard",
      "description": "Create main dashboard...",
      "priority": "high",
      "status": "in_progress",
      "completion_rate": 45.50,
      "task_weight": 20,
      "start_date": "2026-04-01",
      "due_date": "2026-05-15",
      "completed_at": null,
      "remarks": "On track",
      "user_id": 5,
      "project_id": 2,
      "assigned_users": [...],
      "subtasks": [...]
    }
  ]
}
```

### Subtask Response
```json
{
  "id": 42,
  "title": "Design UI mockups",
  "priority": "medium",
  "status": "pending",
  "completion_rate": 0,
  "task_weight": 10,
  "todo_id": 1,
  "created_by": 3,
  "assigned_users": [
    {
      "id": 7,
      "name": "John Doe"
    }
  ]
}
```

---

## 9. Validation Constraints Summary

| Field | Type | Rule | Notes |
|-------|------|------|-------|
| title | string | required, max 255 | Both todo & subtask |
| priority | enum | required, low/medium/high | Both |
| status | enum | Todo: pending/delay/in_progress/completed | Subtask: pending/in_progress/completed |
| completion_rate | number | 0-100 | Optional, auto-set if null |
| task_weight | number | 0-100 | Project total ≤ 100%, Todo total ≤ 100% |
| dates | date | start_date before due_date | Subtask dates within parent todo dates |
| assigned_to | array | exists:users,id | Subtask must be subset of todo assignees |
| project_id | ID | required, exists | Todo only |
| todo_id | ID | required, exists | Subtask only |

