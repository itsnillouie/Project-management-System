# System Workflow - Quick Reference Guide

## 🎯 User Roles at a Glance

```
┌────────────────────────────────────────────────────────────┐
│ SUPER ADMIN (superadmin@todoapp.com)                      │
│ └─ Can: Everything (all projects, users, OJT, divisions)  │
├────────────────────────────────────────────────────────────┤
│ COMMAND GROUP (cross-division.access role)                │
│ └─ Can: View all divisions/projects (read-only)           │
├────────────────────────────────────────────────────────────┤
│ DIVISION CHIEF (Title: "Division Chief")                  │
│ └─ Can: Manage division projects + view all personnel     │
├────────────────────────────────────────────────────────────┤
│ SECTION CHIEF (Title: "Section Chief")                    │
│ └─ Can: Manage section projects                           │
├────────────────────────────────────────────────────────────┤
│ TEAM LEADER (Title: "Team Leader")                        │
│ └─ Can: Create/manage team tasks and projects             │
├────────────────────────────────────────────────────────────┤
│ REGULAR USER (Default)                                     │
│ └─ Can: Own projects + join assigned projects             │
└────────────────────────────────────────────────────────────┘
```

---

## 📊 Project Lifecycle (High Level)

```
CREATE → AUTO-APPROVE → ADD MEMBERS → CREATE TODOS → UPDATE STATUS
   (1s)      (instant)       (5m)         (varies)      (ongoing)
                                              ↓
                                        WEEKLY SNAPSHOT
                                              ↓
                                        MONTHLY REPORTS
                                              ↓
                                        GANTT CHART SYNC
                                       (every 30 seconds)
```

---

## 👥 Who Can See What?

```
┌─ Super Admin
│   └─ ALL projects + ALL users + ALL divisions/sections
│
├─ Command Group
│   └─ ALL projects (any division) → read-only
│
├─ Division Chief
│   └─ Projects in OWN division + personnel list
│
├─ Section Chief  
│   └─ Projects in OWN section
│
├─ Team Leader
│   └─ OWN projects + assigned projects
│
└─ Regular User
    └─ OWN projects + projects I'm a member of
```

---

## 🔄 Key Decision Points

| If User Is... | They Can... |
|---|---|
| Project Owner | Add/remove members, edit project, assign todos to anyone |
| Project Manager (role) | Same as owner within that project |
| Project Lead (role) | Add members, update todos, limited editing |
| Project Member (role) | View assigned todos, update completion rate |
| Department Head (Division Chief) | View/manage all division projects + analytics |
| System Admin | Everything, everywhere |

---

## 📝 Todo Workflow

```
┌─ PENDING (Initial State)
│  └─ User clicks "Start Work"
│
├─ IN_PROGRESS
│  ├─ User can update: completion_rate (0-100%)
│  ├─ Visible in: Gantt Chart, Dashboard, Project Metrics
│  └─ User marks done
│
├─ COMPLETED ✓
│  ├─ Contributes to: project completion %
│  ├─ Recorded: completed_at timestamp
│  └─ Status history saved
│
└─ DELAYED ⚠️
   └─ If past due_date (auto-calculated)
```

**Completion Rate Calculation:**
```
Project Completion % = 
  SUM(todo.completion_rate % × todo.task_weight) / SUM(all_task_weights)
```

---

## 🔔 Notifications & Events

```
When                          → Who Gets Notified        → What They See
────────────────────────────────────────────────────────────────────────
Member added to project      → New member              → "You've been added to Project X"
Project created              → Project manager         → Activity log entry
Todo status changes          → Assigned users          → Status update
Todo completion_rate updates → Project manager/leads   → Progress indicator update
Gantt chart auto-syncs       → (No notification)       → Silent update or toast
Week/month snapshot created  → Division chief          → Available for reporting
```

---

## 🔐 Access Control Middleware

| Middleware | Purpose | Blocks If... |
|---|---|---|
| `auth` | Require login | User not authenticated |
| `assigned.user` | Require section/division assignment | User has no organizational placement |
| `crud` | Require CRUD permission | User is view-only (Command Group) |
| `superadmin` | Require super admin | User is not super admin |
| `personnel` | Require personnel officer role | User doesn't have personnel role |
| `ojt.access` | Require OJT access role | User not assigned to OJT role |

---

## 🗂️ Data Hierarchy

```
Organization (System)
│
├─ Divisions (Sales, Engineering, HR)
│  │
│  ├─ Sections (Frontend, Backend, QA)
│  │  │
│  │  ├─ Users (Engineers, QA, PM)
│  │  │  │
│  │  │  ├─ Projects (Owned or Member)
│  │  │  │  │
│  │  │  │  ├─ Todos (Tasks)
│  │  │  │  │  │
│  │  │  │  │  └─ Subtasks (Sub-items)
│  │  │  │  │
│  │  │  │  └─ Snapshots (Weekly/Monthly)
│  │  │  │
│  │  │  └─ Status History (Audit Trail)
│  │  │
│  │  └─ Project Members (Roles: manager/lead/member)
│  │
│  └─ Section Chief (Oversees all sections)
│
└─ Titles/Roles (Division Chief, Section Chief, etc.)
```

---

## 📡 API Endpoints by Feature

### Projects
```
GET    /projects              - List all accessible projects
GET    /projects/data         - DataTable format
POST   /projects              - Create new project
PUT    /projects/{id}         - Update project
DELETE /projects/{id}         - Delete project
```

### Todos (Tasks)
```
GET    /todos?project={id}    - List project todos
POST   /todos                 - Create todo
PUT    /todos/{id}            - Update todo
DELETE /todos/{id}            - Delete todo
PUT    /todos/{id}/toggle     - Toggle complete status
```

### Subtasks
```
GET    /todos/{id}/subtasks   - List subtasks
POST   /subtasks              - Create subtask
PUT    /subtasks/{id}         - Update subtask
DELETE /subtasks/{id}         - Delete subtask
```

### Members
```
GET    /projects/{id}/members - List team members
POST   /projects/{id}/members - Add member
PUT    /projects/{id}/members/{memberId} - Update member
DELETE /projects/{id}/members/{memberId} - Remove member
```

### Gantt Chart
```
GET    /gantt-chart           - View Gantt
GET    /gantt-chart/data      - Fetch task data (auto-sync)
POST   /gantt-chart/update-task - Update task dates
```

### Snapshots
```
GET    /projects/{id}/snapshots - All snapshots
GET    /projects/{id}/snapshots/latest - Latest
GET    /projects/{id}/snapshots/monthly - Monthly data
```

### Admin Routes (Super Admin Only)
```
GET    /divisions             - Manage divisions
POST   /divisions             - Create division
GET    /sections              - Manage sections
GET    /default-tasks         - Manage default task templates
GET    /ojt-management        - OJT management
GET    /user-management       - User administration
```

---

## ⚡ Real-Time Features

### Auto-Refresh (Gantt Chart)
```
Initial Load → 30s Interval → Tab Focus Change → Manual Refresh
     ↓              ↓               ↓                 ↓
   Full Load   Silent Update   Forced Update     Toast Notify
```

### Status History
```
Every Status Change → Recorded in TodoStatusHistory
                  → Used for Snapshots
                  → Available for Audits
                  → Monthly Reports
```

---

## 🎯 Common User Flows

### Flow 1: Create a Project and Assign Tasks
```
1. User at /projects
2. Click "Create Project"
3. Fill form (name, dates, priority, type)
4. POST /projects → Auto-approved ✓
5. Project created, user becomes manager
6. Go to project details
7. Click "Add Members" → Add team
8. Click "Create Todos" → Add tasks
9. Assign todos to team members
10. Team members see todos in their dashboard
11. Gantt auto-refreshes within 30 seconds
```

### Flow 2: Division Chief Monitors Performance
```
1. Division Chief logs in → Dashboard
2. Sees: All projects in division, completion %, personnel metrics
3. Click on project → See all todos + team
4. See blocked tasks (red/delayed)
5. Can drill down to individual member performance
6. Export monthly snapshots for reporting
```

### Flow 3: Super Admin Sets Up Organization
```
1. Super Admin → /divisions (create divisions)
2. → /sections (create sections under divisions)
3. → /user-management (assign users to sections)
4. → /default-tasks (create task templates)
5. → /project-designations (define team roles)
6. → Settings (enable auto-create-tasks)
7. Now when users create projects, tasks auto-populate
```

---

## 🔍 What Gets Logged

```
Activity Logs Track:
├─ User ID + Name
├─ Model Type (Project, Todo, Subtask, etc.)
├─ Action (create, update, delete)
├─ Changes (JSON: what changed + old/new values)
├─ Description (human-readable: "User X created Project Y")
├─ IP Address
├─ User Agent
└─ Timestamp

Status Histories Track:
├─ Todo ID
├─ Old Status
├─ New Status
├─ Changed By (User ID)
├─ Changed At (Timestamp)
└─ Reason (Optional)

Available at:
├─ /activity-logs (view all system activity)
└─ /projects/{id}/snapshots/monthly (view project progression)
```

---

## 🎨 Status Colors/Badges

| Status | Color | Meaning |
|--------|-------|---------|
| **Pending** | Yellow | Not started |
| **In Progress** | Blue | Currently being worked on |
| **Completed** | Green | Finished ✓ |
| **Delayed** | Red | Past due date ⚠️ |
| **Ongoing** | (Project) | Active project |
| **Completed** | (Project) | Project finished |
| **On Hold** | (Project) | Paused project |

---

## 💡 Key System Behaviors

1. **Auto-Approval**: Projects don't need manual approval - instantly live
2. **Auto-Refresh**: Gantt chart updates every 30s + on tab focus
3. **Auto-Create**: If setting enabled, new projects auto-populate with template tasks
4. **Smart Visibility**: User only sees projects/data they're authorized for
5. **Weighted Completion**: Important tasks count more toward project %
6. **Historical Tracking**: Every status change recorded for reporting
7. **Non-Breaking Logging**: Audit logs never crash operations
8. **Dual Assignment**: Both single-user and multi-user assignment supported

---

## 🚀 Most Common Operations

### As a Project Manager:
1. Create project (auto-approved)
2. Add team members
3. Create todos from template
4. Assign todos to team
5. Monitor progress in Gantt
6. Update project status

### As a Team Member:
1. Login → see assigned projects
2. View assigned todos
3. Update completion %
4. Mark complete
5. See completion in Gantt
6. View project snapshots

### As Division Chief:
1. Login → see division dashboard
2. View all division projects
3. See completion metrics
4. Monitor personnel workload
5. Export monthly reports
6. Manage section chiefs

### As Super Admin:
1. Create divisions/sections
2. Assign users to org structure
3. Manage default task templates
4. Define project designations
5. Monitor OJT programs
6. Audit all system activity
