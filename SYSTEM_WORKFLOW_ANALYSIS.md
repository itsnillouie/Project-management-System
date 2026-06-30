# Project Management System - Actual Workflow Analysis

## Executive Summary

This is a **hierarchical project management system** with organizational structure (Divisions/Sections) and multi-level access controls. The system tracks projects → todos → subtasks with status history and approval workflows. Projects are **auto-approved** immediately upon creation, but workflows are optimized for division/section-level oversight with role-based visibility.

---

## 1. PRIMARY USER ROLES & ACTORS

### A. **System Roles (By Permission Level)**

| Role | Title | Permissions | Visibility | Can CRUD |
|------|-------|-----------|-----------|----------|
| **Super Admin** | superadmin@todoapp.com | All system access, OJT management, user assignments | All system projects | Yes, all |
| **Command Group** | User with `module.cross-division.access` role | View all divisions, cross-division analytics, division health | All projects across all divisions | View only |
| **Division Chief** | User with title "Division Chief" | Manage division-level projects, view all section chiefs, personnel metrics | All projects in their division | Yes, division |
| **Section Chief** | User with title "Section Chief" | Manage section-scoped projects, view team members | Projects in their section | Yes, section |
| **Team Leader** | User with title "Team Leader" or role `role.team-leader` | Create/manage team tasks | Own projects + assigned | Yes |
| **Regular User** | Default authenticated user | Create personal projects, join assigned teams | Own + member projects | Yes, own only |

### B. **Project Member Roles (Within a Project)**

| Role | Permissions |
|------|-----------|
| **Manager** | Project owner equivalent; can add/remove members, update project, assign todos |
| **Lead** | Can manage project details and member assignments |
| **Member** | Can view assigned todos and contribute to project |

### C. **Organizational Hierarchy**

```
Organization
├── Division A (has Division Chief)
│   ├── Section A1 (has Section Chief)
│   │   ├── Team Leader 1 → manages projects
│   │   └── Regular Members → contribute to projects
│   └── Section A2 (has Section Chief)
├── Division B
└── [Cross-Division Access = Command Group]
```

---

## 2. MAIN WORKFLOW PROCESSES

### **WORKFLOW 1: PROJECT LIFECYCLE** (Primary User Flow)

```
┌─────────────────────────────────────────────────────────────────┐
│                    PROJECT LIFECYCLE                            │
└─────────────────────────────────────────────────────────────────┘

STEP 1: Project Creation (Regular User/Team Leader)
├─ User navigates to /projects
├─ Clicks "Create Project" → /projects/create
├─ Fills form: name, description, start_date, target_date, priority, type, category
├─ System auto-creates ProjectStatus = "Ongoing"
├─ APPROVAL: Auto-approved immediately ✓
│  └─ approval_status = 'approved'
│  └─ reviewed_by = Auth::id() (creator)
│  └─ reviewed_at = now()
└─ Project created with status "Ongoing"

STEP 2: Add Project Members
├─ Project owner/manager navigates to project members section
├─ Adds team members: /projects/{project}/members
├─ Assigns member role (manager/lead/member) and designations
├─ Notification sent to new members (ProjectApprovalRequestedNotification)
├─ Members can now access project and view todos
└─ Member data stored in ProjectMember table with joined_at timestamp

STEP 3: Create Todos (Tasks within Project)
├─ User navigates to /todos?project={id}
├─ Creates todo: title, description, priority, due_date, start_date
├─ Assigns status: pending → in_progress → completed
├─ Optional: Set completion_rate (%), task_weight
├─ Status history recorded in TodoStatusHistory table
└─ Can create default template tasks if "auto_create_tasks" setting enabled

STEP 4: Create Subtasks (Sub-items within Todo)
├─ For each todo, can create subtasks
├─ Subtasks have same fields: title, priority, status, due_date
├─ Assigned to subtask_user pivot table (many-to-many)
├─ Status tracked separately from parent todo
└─ Completion_rate can be updated for in_progress subtasks only

STEP 5: Project Snapshots (Weekly/Monthly Tracking)
├─ System captures project state at end of each week (1st-7th, 8th-14th, etc.)
├─ Snapshot includes:
│  ├─ Total todos count
│  ├─ Completed/in_progress/pending/delayed counts
│  ├─ Overall completion rate (weighted by task_weight)
│  └─ Individual todo statuses at that point in time
├─ Snapshots created via: /project-snapshots or auto-scheduled
├─ Monthly view available at: /projects/{project}/snapshots/monthly
└─ Historical status tracked via TodoStatusHistory model

STEP 6: Gantt Chart Visualization (Real-time)
├─ User navigates to /gantt-chart
├─ System fetches all accessible projects and todos
├─ Displays timeline with drag-and-drop scheduling
├─ Auto-refresh every 30 seconds (configurable)
├─ Manual refresh button available
├─ Refresh triggers on tab focus change
├─ Task updates sent to: /gantt-chart/update-task (updates due_date, start_date)
└─ Toast notifications show sync status

STEP 7: Project Completion
├─ When all todos reach status "completed"
├─ Project status can be updated to "Completed"
├─ ProjectStatus = "Completed" (from seeded statuses: Ongoing/Completed/On Hold)
└─ Final snapshot captured
```

---

### **WORKFLOW 2: TASK STATUS PROGRESSION**

```
┌─────────────────────────────────────────────────────────────────┐
│                    TODO/TASK STATUS FLOW                        │
└─────────────────────────────────────────────────────────────────┘

USER CREATES TODO
        ↓
STATUS = "pending" (default)
        ↓ [User starts work]
STATUS = "in_progress"
├─ Can update completion_rate (0-100%)
├─ Subtasks track individual progress
└─ Status history logged
        ↓ [Work ongoing or delayed]
    ┌─┴─┐
    │   └──→ STATUS = "delay" (if past due_date)
    │       └─ Visible in dashboard health metrics
    │
    └──→ [Work completed]
        STATUS = "completed"
        ├─ completed_at timestamp set
        ├─ Status history marked
        └─ Contributes to project completion rate

COMPLETION RATE CALCULATION:
├─ For each todo: effective_completion_rate = completion_rate (if in_progress)
├─ For each subtask: weighted by task_weight
├─ Project total = SUM(todo.completion_rate * todo.task_weight) / total_weights
└─ Default task_weight = 10 if not specified

STATUS HISTORY TRACKING:
├─ TodoStatusHistory record created for each state change
├─ Captures: old_status, new_status, changed_by, changed_at, reason
├─ Used for: snapshots, audit trails, historical reporting
└─ Available via: TodoStatusHistory::getStatusAtDate($todoId, $date)
```

---

### **WORKFLOW 3: HIERARCHICAL VISIBILITY & APPROVAL** (Background Process)

```
┌─────────────────────────────────────────────────────────────────┐
│              PERMISSION & VISIBILITY LOGIC                      │
└─────────────────────────────────────────────────────────────────┘

USER LOGS IN
    ↓
[DETERMINE USER TIER]
    ├─→ is_superadmin == true?
    │   └─ CAN SEE: Everything (all projects, users, OJT, divisions)
    │   └ CAN DO: Full CRUD on all entities + user assignments
    │
    ├─→ hasRole('module.cross-division.access')?  [Command Group]
    │   └─ CAN SEE: All divisions, all projects, division health analytics
    │   └─ CAN DO: View-only access to all projects
    │
    ├─→ isDivisionChief()?
    │   └─ CAN SEE: All projects in user's division
    │   └─       + All personnel in division
    │   └─       + All section chiefs in division
    │   └─ CAN DO: Manage division projects/personnel metrics
    │
    ├─→ isSectionChief()?
    │   └─ CAN SEE: Projects in user's section
    │   └─ CAN DO: Manage section projects
    │
    └─→ Regular User
        └─ CAN SEE: Own projects + member projects
        └─ CAN DO: CRUD own projects only

PROJECT VISIBILITY RULES:
├─ Project.canView(user) checks:
│  ├─ Is user super admin? → YES
│  ├─ Is user owner? → YES
│  ├─ Is user project member? → YES
│  ├─ Can user view division projects? → Check division_id match
│  └─ Can user view section projects? → Check section_id match
│
└─ Member Projects loaded from:
   ├─ ProjectMember pivot table (many-to-many relationship)
   └─ Users can be members without being owners

TODO VISIBILITY RULES (Within Project):
├─ Manager/Lead role: CAN SEE all todos in project
└─ Member role: CAN SEE only assigned-to-me todos OR created-by-me todos
   └─ Assignment via: todo_user pivot table (many-to-many)
```

---

### **WORKFLOW 4: USER & OJT MANAGEMENT** (Super Admin Only)

```
┌─────────────────────────────────────────────────────────────────┐
│            USER & OJT MANAGEMENT (Admin Flows)                  │
└─────────────────────────────────────────────────────────────────┘

SUPER ADMIN ACTIONS:

1. USER MANAGEMENT
   ├─ Route: /user-management (personnel officer or super admin only)
   ├─ Create users: /users [POST]
   ├─ Assign to Division/Section: Store division_id, section_id
   ├─ Assign Title (Rank): rank_id, title_id
   ├─ Activate/Inactivate: /users/{user}/inactivate or /activate
   ├─ Update user details: /users/{id} [PUT]
   └─ View all users table with sections/divisions

2. OJT MANAGEMENT
   ├─ Route: /ojt-management [Super Admin only]
   ├─ Create OJT records: /ojt-management [POST]
   ├─ Assign users to OJT: /team-members/assign-user
   ├─ Monitor OJT progress: /ojt-monitoring (if user has ojt.access role)
   └─ Track OJT hours/completion

3. ORGANIZATIONAL STRUCTURE
   ├─ Divisions: /divisions [CRUD]
   ├─ Sections: /sections [CRUD] (linked to Division)
   ├─ Toggle active status: PATCH /divisions/{id}/toggle
   ├─ Assign users to divisions: POST /divisions/assign-user
   └─ All changes logged in activity_logs

4. PROJECT DEFAULTS
   ├─ Default Tasks: /default-tasks [Create template tasks]
   ├─ Templates used when: auto_create_tasks setting = enabled
   ├─ Auto-restore: /default-tasks/restore-originals
   ├─ Bulk delete: POST /default-tasks/bulk-delete
   └─ When project created, if setting enabled:
      └─ System creates todos from default task template

5. ACTIVITY AUDIT
   ├─ All CRUD operations logged to: activity_logs table
   ├─ Logged data: user, username, model_type, action, changes, description
   ├─ Accessible via: /activity-logs route
   └─ Never throws exception (audit must not break operations)
```

---

### **WORKFLOW 5: PROJECT MEMBER MONITORING** (Manager/Lead Only)

```
┌─────────────────────────────────────────────────────────────────┐
│         PROJECT MEMBER MONITORING & DESIGNATIONS                │
└─────────────────────────────────────────────────────────────────┘

PROJECT MANAGER ACTIONS:

1. MONITOR TEAM MEMBERS
   ├─ Route: /project-member-monitoring
   ├─ View all project members and their:
   │  ├─ Role (manager/lead/member)
   │  ├─ Designations (e.g., "Frontend Dev", "QA", "PM")
   │  ├─ Assigned todos
   │  └─ Completion rates
   │
   ├─ Update member record: PUT /project-member-monitoring/{member}
   ├─ Remove member: DELETE /project-member-monitoring/{member}
   └─ All changes trigger notifications

2. PROJECT DESIGNATIONS
   ├─ Pre-configured roles: /project-designations
   ├─ Examples: "Frontend Developer", "QA Engineer", "Project Manager"
   ├─ Assigned to ProjectMembers via: project_member_designations pivot
   ├─ Used for: filtering team by expertise, visibility
   ├─ Toggle active: PATCH /project-designations/{id}/toggle
   └─ Visible in member list with checkmarks

3. NOTIFICATIONS
   ├─ When member added: ProjectApprovedNotification sent
   ├─ When member role changed: Notification sent
   └─ Notification tracks: project name, member name, role
```

---

### **WORKFLOW 6: REAL-TIME GANTT CHART SYNC** (Auto-Update Process)

```
┌─────────────────────────────────────────────────────────────────┐
│              GANTT CHART AUTO-SYNC WORKFLOW                     │
└─────────────────────────────────────────────────────────────────┘

USER NAVIGATES TO GANTT CHART: /gantt-chart

STEP 1: INITIAL LOAD
├─ Page loads /gantt-chart [GET]
├─ Controller fetches: getAllData() from /gantt-chart/data
├─ Data includes: All projects + todos with start_date, due_date, status
├─ Renders Gantt visualization with Dhtmlx Gantt library
└─ Toast shows: "Loaded: X tasks"

STEP 2: AUTO-REFRESH MECHANISM (Runs in Background)
├─ JavaScript sets setInterval(30000) [Every 30 seconds]
├─ Silently fetches latest data from /gantt-chart/data [GET]
├─ Compares with current data (Change detection)
├─ If data changed:
│  ├─ Updates Gantt chart
│  ├─ Toast notification: "Updated: X tasks found"
│  └─ Auto-dismisses in 2 seconds
└─ If no change: Silent (no notification spam)

STEP 3: TAB FOCUS DETECTION
├─ Event listener: document.visibilitychange
├─ When user returns to tab from other window:
│  ├─ Triggers immediate data fetch (bypass interval)
│  ├─ Updates Gantt chart with latest state
│  └─ Notification shown
└─ When user leaves tab: Auto-update pauses

STEP 4: MANUAL REFRESH BUTTON
├─ User clicks 🔄 Refresh button in toolbar
├─ Immediate fetch from /gantt-chart/data
├─ Forces update regardless of interval timing
└─ Toast shows update status

STEP 5: DRAG-AND-DROP UPDATE
├─ User drags task on Gantt chart to new date
├─ Triggers: POST /gantt-chart/update-task [middleware: 'crud']
├─ Payload: {task_id, start_date, due_date}
├─ Updates Todo record in database
├─ Next auto-refresh reflects change across all views
└─ Activity logged

STEP 6: AUTO-UPDATE TOGGLE
├─ User clicks "Auto-update: ON/OFF" indicator
├─ Toggles boolean: localStorage.autoUpdateEnabled
├─ If OFF: Polling stops, only manual refresh works
├─ If ON: Returns to 30-second interval
└─ Status color: Green (ON), Red (OFF)

DATA FLOW:
Browser (Client-Side) ←→ /gantt-chart/data (API)
        ↓
    [Polling every 30s or on trigger]
        ↓
    Laravel Controller → Database (todos, projects)
        ↓
    Return JSON: {projects: [...], todos: [...]}
        ↓
    Update Gantt Chart library visualization
        ↓
    Show toast notification
```

---

## 3. KEY DECISION POINTS (Where Workflows Branch)

| Decision Point | Condition | Path A | Path B |
|---|---|---|---|
| **User Login** | is_superadmin? | Show admin dashboard + all system tools | Show user dashboard (role-based) |
| **Project Creation** | User has CRUD permission? | Allow create → auto-approve | Deny access 403 |
| **View Projects** | User tier? | Super/Command Group → all | Division Chief → division only; Section Chief → section only; User → own only |
| **Todo Assignment** | User role in project? | Manager/Lead → assign to anyone | Member → can only edit own todos |
| **Status Change** | Todo status == "in_progress"? | Allow completion_rate update | Disable completion_rate field |
| **Member Visibility** | User is manager/lead? | See all project todos | See only assigned-to-me todos |
| **Default Tasks** | auto_create_tasks setting? | Auto-create todos on project creation | User must create todos manually |
| **Project Activity** | Approval needed? | (Deprecated) All projects approved immediately | - |
| **Gantt Auto-Refresh** | autoUpdateEnabled toggle? | Poll /gantt-chart/data every 30s | Manual refresh only |
| **Division Chief View** | User has project.view-division role? | Load division project metrics | Skip dashboard stats |

---

## 4. DATA FLOWS BETWEEN COMPONENTS

### **Data Flow Diagram (Main Systems)**

```
┌──────────────────────────────────────────────────────────────────────────┐
│                        PROJECT MANAGEMENT SYSTEM                         │
└──────────────────────────────────────────────────────────────────────────┘

          ┌─────────────────────────────────────────────────────┐
          │           USER & AUTHENTICATION                     │
          ├─────────────────────────────────────────────────────┤
          │ Users table (name, email, division_id, section_id)  │
          │ Roles: is_superadmin, roles_users pivot             │
          │ Titles: rank_id, title_id (Division/Section Chief)  │
          └──────────────────┬──────────────────────────────────┘
                             │
           ┌─────────────────┼─────────────────┐
           ▼                 ▼                 ▼
      ┌─────────┐      ┌────────────┐   ┌──────────────┐
      │ Projects │      │ Divisions  │   │  Sections    │
      ├─────────┤      ├────────────┤   ├──────────────┤
      │ user_id │      │ name, id   │   │ division_id  │
      │ status  │      │ is_active  │   │ name, id     │
      │ approval│      └────────────┘   │ is_active    │
      │ color   │           │           └──────────────┘
      └────┬────┘           │                 │
           │                │      ┌──────────┴──────────┐
           │                └─────→│ Users Assigned to   │
           │                       │ Divisions/Sections  │
           │                       └─────────────────────┘
           │
      ┌────┴─────────────────────────────────────────────┐
      ▼                                                   ▼
  ┌──────────────┐                               ┌──────────────────┐
  │   Todos      │                               │ ProjectMembers   │
  ├──────────────┤                               ├──────────────────┤
  │ project_id   │◄──────────┬────────────────┐  │ project_id       │
  │ user_id      │           │ Many-to-Many   │  │ user_id          │
  │ status       │           │ relationships  │  │ role             │
  │ priority     │           │                │  │ joined_at        │
  │ completion_  │◄──────────┤ todo_user      │  └────┬─────────────┘
  │ rate         │           │ subtask_user   │       │
  │ task_weight  │           │                │       ├────→ [Designations]
  └────┬─────────┘           │ project_member_│       │
       │                     │ designations   │       │
       │                     │                │       │
       └─────────────────────┤────────────────┤       │
           ┌──────────────────┴──────┐        │       │
           ▼                         ▼        ▼       ▼
      ┌──────────────┐         ┌──────────────────┐
      │  Subtasks    │         │ProjectDesignations
      ├──────────────┤         ├──────────────────┤
      │ todo_id      │         │ name             │
      │ status       │         │ is_active        │
      │ priority     │         └──────────────────┘
      │ completion_  │
      │ rate         │
      │ task_weight  │
      └────┬─────────┘
           │
           └──────────────────────┬──────────────────────┐
                                  ▼                      ▼
                           ┌──────────────┐      ┌──────────────────┐
                           │TodoStatusHist│      │ProjectSnapshots  │
                           ├──────────────┤      ├──────────────────┤
                           │ todo_id      │      │ project_id       │
                           │ old_status   │      │ month            │
                           │ new_status   │      │ week_number      │
                           │ changed_at   │      │ total_todos      │
                           │ changed_by   │      │ completed_count  │
                           └──────────────┘      │ completion_rate  │
                                                 └──────────────────┘
                                                        │
                                                        ▼
                                                ┌──────────────────┐
                                                │ ActivityLogs     │
                                                ├──────────────────┤
                                                │ model_type       │
                                                │ action           │
                                                │ changes (json)   │
                                                │ user_id          │
                                                └──────────────────┘
```

### **Key Data Relationships**

1. **User → Projects**: One user can own many projects (user_id on projects table)
2. **Project → Members**: Many users can be members of one project (ProjectMember pivot)
3. **User → Organizational**: User has division_id, section_id, title_id
4. **Project → Todos**: One project has many todos (project_id on todos table)
5. **Todo → Subtasks**: One todo has many subtasks (todo_id on subtasks table)
6. **Todo → Assigned Users**: Many users assigned to one todo (todo_user pivot)
7. **Subtask → Assigned Users**: Many users assigned to one subtask (subtask_user pivot)
8. **Todo → Status History**: Todo has many status changes (TodoStatusHistory records)
9. **Project → Snapshots**: Project has many snapshots (one per week/month)

---

## 5. APPROVAL WORKFLOWS & STATUS UPDATES

### **Project Approval Workflow** (Automated)

```
Project Creation
     ↓
[Check Route Middleware]
├─ Is user authenticated? (middleware: 'auth')
├─ Is user assigned to user? (middleware: 'assigned.user')
└─ Does user have CRUD permission? (middleware: 'crud')
     ↓ [All checks pass]
CREATE PROJECT
     ↓
SET approval_status = 'approved'  ✓ (AUTO-APPROVED)
SET reviewed_by = Auth::id()
SET reviewed_at = now()
     ↓
STORE IN DATABASE
     ↓
[NOTIFICATION SENT]
├─ ProjectApprovedNotification dispatched
├─ To: All new project members
├─ Via: Notification channel (email/in-app)
└─ Content: "You've been added to project X"
     ↓
PROJECT LIVE & READY TO USE
```

**Key Insight**: There is NO manual approval queue. All projects are auto-approved immediately by their creator. The system appears to have had a more complex approval workflow in the past (code comments reference "Remove approval process"), but currently it's fully automated.

---

### **Todo Status Update Flow**

```
CREATE TODO
    ↓
status = 'pending' (default)
completion_rate = 0
    ↓ [User clicks "Start Work"]
UPDATE TODO
    ↓
[VALIDATION]
├─ Is user authorized? (owner/manager/lead)
├─ Is completion_rate valid? (0-100 if status == in_progress)
└─ Is due_date in future? (optional check)
    ↓ [Validation passes]
UPDATE todos table
├─ Set status = 'in_progress'
├─ Set completion_rate = value
└─ created_at remains unchanged
    ↓
[RECORD STATUS CHANGE]
CREATE TodoStatusHistory record
├─ todo_id = todo.id
├─ old_status = 'pending'
├─ new_status = 'in_progress'
├─ changed_by = Auth::id()
├─ changed_at = now()
└─ reason = null (user update)
    ↓
[SNAPSHOT CALCULATION]
If week ends:
├─ Calculate project completion rate
├─ Create ProjectSnapshot record
├─ Store todo status at week end date
└─ Used for monthly view reporting
    ↓
ACTIVITY LOGGED
├─ ActivityLog::log('update', $todo, $changes)
├─ Records: old_status, new_status, timestamp
└─ Accessible via /activity-logs
```

---

### **Member Assignment & Notification Flow**

```
PROJECT MANAGER ADDS MEMBER
    ↓
POST /projects/{project}/members
    ├─ Validate: user exists, not already member
    ├─ Validate: role in [manager, lead, member]
    └─ Validate: designations exist (optional)
    ↓
CREATE ProjectMember record
    ├─ project_id = project.id
    ├─ user_id = selected_user.id
    ├─ role = selected_role
    └─ joined_at = now()
    ↓
IF designations provided:
    └─ SYNC project_member_designations pivot table
    ↓
[NOTIFY NEW MEMBER]
DISPATCH ProjectApprovalRequestedNotification
    ├─ To: Assigned user
    ├─ Subject: "You've been added to Project X"
    ├─ Body: "Project Manager Y added you as [role]"
    └─ Action: Link to project dashboard
    ↓
[ACTIVITY LOGGED]
ActivityLog::log('create', projectMember, [...])
    ↓
RESPONSE: "Member added successfully!"
```

---

## 6. ACTUAL IMPLEMENTATION NOTES

### **What's Different From Typical Project Management Systems**

1. **Auto-Approval**: Unlike many systems, there's NO approval queue or workflow. Projects are approved instantly.

2. **Hierarchical Access**: The system deeply integrates organizational structure (Division/Section/Title) to control visibility rather than simple role-based access.

3. **Dual Assignment Models**:
   - Old model: Single `user_id` on todos (owner/assignee)
   - New model: `todo_user` pivot table (many-to-many, multiple assignees)
   - Code handles both for backward compatibility

4. **Status History Tracking**: Every status change is recorded (not just final state). This enables:
   - Historical snapshots showing todo state at any point in time
   - Weekly/monthly reporting with progression tracking
   - Audit trails for compliance

5. **Real-Time Gantt Sync**: Instead of requiring page refreshes, the Gantt chart polls every 30 seconds AND detects tab focus, providing seamless multi-tab workflow.

6. **Auto-Task Creation**: When new projects created, if `auto_create_tasks` setting enabled, system automatically generates default todos from a template (DefaultTask model).

7. **Weighted Completion Rate**: Project completion isn't simple average - each todo has `task_weight` (default 10), so:
   - Completion = SUM(todo.completion_rate * todo.task_weight) / SUM(task_weights)
   - Allows prioritizing important tasks

8. **Soft Activity Logging**: ActivityLog never throws exceptions - a logging failure won't break the main operation. This ensures audit logs don't become a critical path dependency.

---

## 7. KEY TABLES & SCHEMAS

| Table | Primary Purpose | Key Columns | Relationships |
|-------|-----------------|-------------|-----------------|
| `users` | User accounts | id, email, division_id, section_id, is_superadmin | hasMany: projects, projectMemberships |
| `projects` | Projects | id, user_id, name, approval_status, project_status_id | belongsTo: user; hasMany: todos, members |
| `todos` | Tasks/Work items | id, project_id, user_id, status, completion_rate, task_weight | belongsTo: project; hasMany: subtasks, statusHistory |
| `subtasks` | Sub-items | id, todo_id, status, completion_rate, task_weight | belongsTo: todo |
| `project_members` | Team membership | project_id, user_id, role, joined_at | belongsTo: project, user |
| `todo_status_histories` | Status audit trail | todo_id, old_status, new_status, changed_by, changed_at | belongsTo: todo |
| `project_snapshots` | Weekly/monthly captures | id, project_id, month, week_number, completion_rate | belongsTo: project |
| `activity_logs` | System audit | id, user_id, model_type, action, changes (json), description | belongsTo: user |
| `divisions` | Organizational unit | id, name, is_active | hasMany: users, sections |
| `sections` | Sub-organizational | id, division_id, name, is_active | belongsTo: division; hasMany: users |
| `roles` | Permission roles | id, name | belongsToMany: users (via role_user) |

---

## 8. CRITICAL WORKFLOWS SUMMARY TABLE

| Workflow | Trigger | Main Steps | Output | Status |
|----------|---------|-----------|--------|--------|
| **Project Creation** | User clicks Create | Form submit → validate → create → auto-approve → notify members | Active Project | Implemented ✓ |
| **Todo Management** | Within project | Create → assign → status change → track history | Tracked todos | Implemented ✓ |
| **Hierarchical Viewing** | User login | Check tier → load division/section filter → fetch filtered projects | Role-based data | Implemented ✓ |
| **Member Monitoring** | Manager accesses team | Load project members → display roles → designations → notify | Team visibility | Implemented ✓ |
| **Status Snapshots** | Weekly/monthly | Calculate week dates → query status history → create snapshot record | Historical data | Implemented ✓ |
| **Gantt Sync** | User on chart page | Initial load → poll every 30s → detect tab focus → manual refresh | Real-time viz | Implemented ✓ |
| **OJT Management** | Super admin only | Create OJT → assign users → monitor progress → track hours | OJT tracking | Implemented ✓ |
| **Approval Flow** | Project/todo change | Validate → (Auto-approve for projects) → log → notify | Instant approval | Implemented ✓ |

---

## Conclusion

This is a **sophisticated hierarchical project management system** with:
- **Multi-level access control** based on organizational structure
- **Automatic status tracking** for compliance and reporting
- **Real-time synchronization** for distributed teams
- **Template-driven workflows** for consistency
- **Comprehensive audit logging** for accountability

The system prioritizes **organizational oversight** (Division/Section Chiefs monitor portfolio) and **team collaboration** (drag-and-drop Gantt, auto-refresh) over complex approval processes (which are now auto-approved).
