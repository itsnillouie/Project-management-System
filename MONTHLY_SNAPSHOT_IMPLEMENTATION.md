# Monthly-Based Weekly Snapshot Implementation

## Overview
This implementation updates the weekly snapshot system to be based on a monthly calendar, where weeks are calculated from the 1st day of each month (1st-7th = Week 1, 8th-14th = Week 2, etc.), and tracks the historical status of todos at each week.

## Key Features

### 1. **Monthly Week Calculation**
- Week 1: Days 1-7 of the month
- Week 2: Days 8-14 of the month
- Week 3: Days 15-21 of the month
- Week 4: Days 22-28 of the month
- Week 5: Days 29-end of month (if applicable)

### 2. **Historical Status Tracking**
- Every status change is recorded in the `todo_status_histories` table
- Snapshots show the status of todos at the end of each week
- If a todo was "In Progress" in Week 1 and "Completed" in Week 2, the snapshots will correctly reflect this progression

### 3. **Status History Model**
- New `TodoStatusHistory` model tracks all status changes
- Records: old_status, new_status, changed_by, changed_at, reason
- Provides methods to query status at any point in time

## Database Changes

### New Table: `todo_status_histories`
```sql
- id (primary key)
- todo_id (foreign key to todos)
- old_status (nullable)
- new_status (string)
- changed_by (foreign key to users)
- changed_at (timestamp)
- reason (nullable text)
- created_at, updated_at (timestamps)
```

## API Endpoints

### New Endpoint: Monthly Snapshots
```
GET /projects/{project}/snapshots/monthly?month=YYYY-MM
```

**Response:**
```json
{
  "success": true,
  "data": {
    "month": "2026-04",
    "month_name": "April 2026",
    "weeks": [
      {
        "week_number": 1,
        "week_label": "Week 1",
        "start_date": "2026-04-01",
        "end_date": "2026-04-07",
        "overall_completion": 45.50,
        "total_todos": 10,
        "completed_todos": 2,
        "in_progress_todos": 3,
        "pending_todos": 5,
        "delayed_todos": 0,
        "todos": [
          {
            "id": 1,
            "title": "Task Title",
            "status": "in_progress",
            "status_text": "In-progress",
            "completion_rate": 50.00,
            "task_weight": 10,
            "assigned_to": "John Doe",
            "due_date": "2026-04-05",
            "start_date": "2026-04-01"
          }
        ]
      }
    ]
  }
}
```

## Controller Changes

### ProjectSnapshotController
- Added `monthlySnapshots()` method
- Added `generateMonthlySnapshotData()` private method
- Added `calculateMonthlyWeeks()` helper method
- Added `getStatusAtDate()` helper method
- Added `getCompletionRateAtDate()` helper method

### TodoController
- Modified `store()` to record initial status in history
- Modified `update()` to record status changes
- Modified `toggleComplete()` to record status changes

## JavaScript Changes

### New Functions in `todos.js`
- `loadMonthlySnapshots(month)` - Loads monthly snapshot data
- `displayMonthlySnapshots(monthlyData)` - Displays the monthly breakdown

## Usage Example

### Viewing Monthly Snapshots
```javascript
// Load current month's snapshots
loadMonthlySnapshots();

// Load specific month (YYYY-MM format)
loadMonthlySnapshots('2026-04');
```

### Status History Tracking
When a todo status changes, the system automatically:
1. Records the old status
2. Records the new status
3. Stores the timestamp
4. Records who made the change
5. Optionally records a reason

## Benefits

1. **Accurate Historical Tracking**: See exactly what status a todo had at any point in time
2. **Monthly Perspective**: View project progress in monthly chunks
3. **Weekly Breakdown**: Understand week-by-week progress within a month
4. **Audit Trail**: Know who changed what and when
5. **Better Reporting**: Generate accurate progress reports for any time period

## Example Scenario

**Timeline:**
- April 3: Todo created as "Pending"
- April 5: Status changed to "In Progress"
- April 12: Status changed to "Completed"

**Monthly Snapshot View:**
- **Week 1 (Apr 1-7)**: Shows "In Progress" (status at end of week)
- **Week 2 (Apr 8-14)**: Shows "Completed" (status at end of week)

This accurately reflects the progression of work throughout the month.

## Migration

The migration has been run successfully:
```bash
php artisan migrate
```

The `todo_status_histories` table is now available in the database.

## Testing

To test the implementation:

1. Create a new todo
2. Change its status multiple times
3. View the monthly snapshots for the current month
4. Verify that each week shows the correct status at that point in time

## Future Enhancements

Potential improvements:
1. Track completion rate changes over time (not just status)
2. Add filters for date ranges
3. Export monthly reports to PDF/Excel
4. Add notifications for status changes
5. Add comments/notes to status changes

## Files Modified

1. `database/migrations/2026_04_28_000001_create_todo_status_histories_table.php` - New migration
2. `app/Models/TodoStatusHistory.php` - New model
3. `app/Models/Todo.php` - Added relationship and helper method
4. `app/Http/Controllers/TodoController.php` - Added status history recording
5. `app/Http/Controllers/ProjectSnapshotController.php` - Added monthly snapshot logic
6. `routes/web.php` - Added monthly snapshots route
7. `resources/js/todos.js` - Added monthly snapshot display functions

## Implementation Complete ✅

The monthly-based weekly snapshot system is now fully implemented and ready for use!