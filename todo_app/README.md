# TaskFlow — Dynamic To-Do List

**Cynaris Full Stack Development Internship · Week 2 – Day 4: DOM Manipulation**

TaskFlow is a responsive, real-world To-Do List workspace built purely with **HTML5**, **CSS3**, and **Vanilla JavaScript**. It demonstrates core browser DOM APIs, single-listener event delegation, XSS-safe rendering with `textContent`, and automatic client-side persistence via `localStorage`.

---

## Project Structure

```text
todo_app/
├── index.html   # Semantic HTML markup and accessible dashboard layout
├── style.css    # Responsive design system, transitions, and polished UI
├── script.js    # Vanilla JS DOM manipulation, event delegation, and storage
└── README.md    # Project documentation
```

---

## Features

- **Dynamic Task Creation:** Add new tasks instantly using the **Add Task** button or by pressing `Enter`, complete with inline empty-input validation and a 140-character counter.
- **Mark Tasks as Completed:** Toggle any task between pending and completed states with clear visual feedback (emerald checkmark, muted strikethrough text, and subtle background shift).
- **Delete Individual Tasks:** Remove any task smoothly with animated exit feedback and automatic DOM cleanup.
- **Clear Completed Control:** Remove all completed tasks in one action. Automatically disabled when no completed tasks exist.
- **Live Task Counters & Progress Bar:** Real-time summary cards display **Total**, **Pending**, and **Completed** counts alongside a completion percentage badge and animated progress bar.
- **Filter Views:** Switch effortlessly between **All**, **Pending**, and **Completed** tasks.
- **Context-Aware Empty State:** Shows a custom SVG illustration and tailored message when the list is empty or when a filter has no matching items.
- **Automatic `localStorage` Persistence:** Tasks and their completion states are saved on every add, toggle, delete, or clear action and restored automatically on page reload.
- **Status Toast Feedback:** Brief, accessible (`aria-live="polite"`) notifications confirm user actions.
- **Responsive Design:** Adapts cleanly across desktop, tablet, and mobile screens with generous touch targets and reduced-motion support (`prefers-reduced-motion`).
- **XSS-Safe Rendering:** User-entered text is inserted strictly via `textContent` — never `innerHTML` — preventing unsafe HTML or script injection.

---

## Technologies Used

- **HTML5:** Semantic landmarks (`<header>`, `<main>`, `<section>`, `<footer>`), accessible form controls, ARIA attributes, and inline SVG iconography.
- **CSS3:** Custom properties (design tokens), Flexbox and CSS Grid layouts, smooth transitions and keyframe animations, `tabular-nums`, and responsive media queries.
- **Vanilla JavaScript (ES6+):** Strict mode, native DOM APIs, event delegation, safe ID generation, and `localStorage` with `JSON.stringify` / `JSON.parse` validation.
- **Zero External Dependencies:** No frameworks, libraries, or external CDN fonts required — runs cleanly offline with no console errors.

---

## DOM Methods Implemented

| DOM API / Property | Where & How It Is Used in `script.js` |
| --- | --- |
| `document.querySelector()` | Caches references to the form, input, validation error, character counter, task list, stat counters, progress bar, filter group, clear button, date label, empty state, and toast. |
| `document.createElement()` | Dynamically constructs each task `<li>`, toggle `<button>`, checkbox `<span>`, text and metadata elements, and delete `<button>` inside `createTaskElement()`. |
| `document.createElementNS()` | Safely constructs inline SVG checkmark and trash icons without using `innerHTML`. |
| `appendChild()` | Assembles child elements into each task `<li>`, batches initial rendering via a `DocumentFragment`, and inserts new task items into `#task-list`. |
| `removeChild()` | Removes individual deleted tasks from `#task-list`, removes completed task nodes in `handleClearCompleted()`, and clears existing nodes before re-rendering filtered views. |
| `classList.add()` | Applies styling and state classes (`task-item`, `completed`, `is-hidden`, `is-invalid`, `is-visible`, `task-item--entering`, `task-item--removing`). |
| `classList.remove()` | Removes `is-hidden`, `is-invalid`, `is-visible`, and `task-item--entering` to reveal states, clear errors, and trigger transitions. |
| `classList.toggle()` | Toggles `completed` on task items when checked/unchecked, `active` on filter buttons, and `is-near-limit` on the character counter. |
| `addEventListener()` | Registers handlers for `DOMContentLoaded`, form `submit`, input `input`, clear-completed `click`, filter group `click`, and the single delegated task list `click`. |
| `textContent` | Inserts all user-entered task text, timestamps, counters, toast messages, and empty-state copy safely without HTML parsing. |
| `localStorage.setItem()` | Serializes and persists the tasks array inside `saveTasks()`. |
| `localStorage.getItem()` | Retrieves and validates saved tasks inside `loadTasks()` on app initialization. |

---

## How Event Delegation Works in This Application

Instead of attaching separate `click` event listeners to every task's toggle button and delete button (which would grow linearly with task count and require re-binding for dynamically added items), TaskFlow registers **one single listener** on the parent `<ul id="task-list">` element:

```javascript
taskList.addEventListener("click", handleTaskListClick);
```

When a user clicks anywhere inside a task item:

1. The click event bubbles up from the clicked element (for example, an inner SVG icon or checkbox `<span>`) to `#task-list`.
2. `handleTaskListClick(event)` inspects `event.target.closest("[data-action]")` to find the nearest button carrying a `data-action` attribute (`"toggle"` or `"delete"`).
3. It verifies the button belongs inside `taskList` via `taskList.contains(actionButton)`.
4. It locates the enclosing `.task-item` using `actionButton.closest(".task-item")` and reads its `dataset.id`.
5. Based on `action`, it delegates to either `toggleTaskCompletion(taskId, taskElement)` or `deleteTask(taskId, taskElement)`.

Because the listener lives on the static parent container, newly added tasks and tasks restored from `localStorage` work immediately with minimal memory overhead. The same delegation pattern is also used on `#filter-group` for switching between **All**, **Pending**, and **Completed** views.

---

## How `localStorage` Persistence Works

Tasks are stored under the key `"taskflow_todo_tasks_v1"` as a JSON array of objects:

```json
[
  {
    "id": "550e8400-e29b-41d4-a716-446655440000",
    "text": "Review DOM event delegation notes",
    "completed": false,
    "createdAt": "2026-12-24T06:30:00.000Z"
  }
]
```

- **Saving (`saveTasks()`):** Called after every state mutation — adding a task, toggling completion, deleting a single task, or clearing completed tasks. It converts `tasks` to a JSON string using `JSON.stringify(tasks)` and writes it with `localStorage.setItem(STORAGE_KEY, ...)`.
- **Restoring (`loadTasks()`):** Called once during `initApp()` on `DOMContentLoaded`. It reads raw data with `localStorage.getItem(STORAGE_KEY)`, parses it inside a `try/catch` block, validates that it is an array of well-formed task objects, and restores the list automatically.
- **Fault Tolerance:** Wrapped in `try/catch` so private browsing restrictions, storage quota errors, or manually corrupted storage values cannot crash the interface.

---

## How to Run the Project

No build step or package installation is required.

### Option 1: Open Directly in a Browser
1. Navigate to the `todo_app/` folder.
2. Double-click `index.html` (or drag it into Chrome, Edge, Firefox, or Safari).

### Option 2: Run with a Local Development Server
- **VS Code Live Server:** Right-click `todo_app/index.html` and select **Open with Live Server**.
- **Python 3:**
  ```bash
  cd todo_app
  python -m http.server 8000
  ```
  Then open `http://localhost:8000` in your browser.

---

## Testing Checklist

- [x] Add multiple tasks (button click and `Enter` key)
- [x] Reject blank/whitespace-only submissions with inline validation
- [x] Complete and uncomplete tasks with immediate visual updates
- [x] Delete individual tasks and clear completed tasks
- [x] Refresh the page and confirm tasks persist
- [x] Refresh the page and confirm completed states persist
- [x] Delete all tasks and verify the empty-state illustration and message
- [x] Verify responsive layout on desktop and mobile viewports
- [x] Verify zero JavaScript errors or warnings in the browser console
