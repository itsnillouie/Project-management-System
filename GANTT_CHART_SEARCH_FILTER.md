# Gantt Chart Search & Filter Feature

## Overview
A comprehensive search and filter bar has been added to the Gantt Chart to help users quickly find specific projects and tasks.

## Features

### 1. **Real-Time Search**
- Search by project name, task name, or assignee
- Case-insensitive matching
- Results update instantly as you type
- Clear button (✕) appears when text is entered

### 2. **Filter Options**

#### a) Projects Only
- When checked, displays only project-level items
- Hides all sub-tasks

#### b) In Progress
- Shows only tasks/projects with "In Progress" status
- Can be combined with other filters

#### c) Completed
- Shows only tasks/projects with "Completed" status
- Can be combined with other filters

### 3. **Clear Filters Button**
- Clears all active filters with one click
- Automatically disabled when no filters are active
- Resets search input and all checkboxes

## User Interface

### Search Bar Location
Located between the Date Range Picker and the Gantt Chart, the search/filter section includes:

```
[🔍 Search input field with clear button] [✕]
[☐ Projects Only] [☐ In Progress] [☐ Completed] [Clear Filters]
```

### CSS Classes
- `.search-filter-bar` - Main container
- `.search-input-wrapper` - Input wrapper
- `.search-input` - Input field
- `.search-clear-btn` - Clear button
- `.filter-options` - Filter checkboxes container
- `.filter-checkbox` - Individual checkbox label
- `.btn-clear-filters` - Clear all filters button

## Implementation Details

### Files Modified
1. **resources/views/gantt-chart/gantt-chart.blade.php**
   - Added HTML markup for search/filter UI
   - Added state management for filters
   - Added search and filter functions
   - Added event listeners for user interactions

2. **resources/css/gantt-chart/20-search-filter.css** (New)
   - Styling for search bar and filters
   - Responsive design for mobile devices
   - Hover effects and transitions

3. **resources/css/gantt-chart/gantt-chart.css**
   - Added import for new CSS file

### State Management
The search/filter state is stored in the `state` object:
```javascript
state = {
    searchQuery: '',           // Current search text
    filterProjectsOnly: false, // Show projects only
    filterInProgress: false,   // Show in-progress items
    filterCompleted: false,    // Show completed items
    allTasks: []              // Original unfiltered tasks
}
```

### Key Functions

#### `applySearchAndFilters()`
- Applies all active filters to the task list
- Updates the display with filtered results
- Maintains original data in `state.allTasks`

#### `onSearchInput(event)`
- Handles search input changes
- Triggers filter update on each keystroke

#### `onFilterChange(filterName)`
- Returns event handler for filter checkboxes
- Updates corresponding filter state

#### `onClearAllFilters()`
- Resets all filter states
- Clears search input
- Updates UI to reflect changes

### How It Works

1. **Data Flow**
   - Fetch all tasks from server → Store in `state.allTasks`
   - User enters search term or changes filter → `applySearchAndFilters()`
   - Filtered tasks stored in `state.tasks`
   - Chart re-renders with filtered data

2. **Combining Filters**
   - Search + Status Filters: Results match search term AND selected statuses
   - Projects Only + Other Filters: First filters to projects, then applies other filters
   - Multiple status filters: Shows items matching ANY selected status

## Keyboard Shortcuts

| Key | Action |
|-----|--------|
| `Esc` | Clear search input |

## Responsive Design

The search bar is fully responsive:
- **Desktop**: Horizontal layout with filters inline
- **Tablet**: Flexible wrap layout
- **Mobile**: Stacked vertical layout with full-width elements

## Performance Considerations

- Filtering is done client-side (fast, no server requests)
- Original data (`state.allTasks`) is preserved
- Charts re-render only with filtered data
- No memory leaks - old timers cleared on page unload

## Future Enhancements (Optional)

1. **Advanced Filters**
   - Date range picker
   - Priority level filtering
   - Assignee selection dropdown

2. **Search History**
   - Recent searches dropdown
   - Frequently searched terms

3. **Filter Presets**
   - Save custom filter combinations
   - Quick access buttons for common filters

4. **Export Filtered View**
   - Export filtered results as CSV/PDF
   - Share filtered view via URL

## Styling Customization

All colors and sizing can be customized through CSS variables in `01-variables.css`:

```css
--primary-color: #3b82f6;      /* Button hover effects */
--text-color: #1f2937;          /* Label text */
--text-muted: #6b7280;          /* Placeholder text */
--border-color: #e5e7eb;        /* Input border */
--input-bg: #ffffff;            /* Input background */
--card-bg: #ffffff;             /* Search bar background */
```
