/**
 * TaskFlow — Dynamic To-Do List Application
 * Cynaris Full Stack Development Internship · Week 2 – Day 4 (DOM Manipulation)
 *
 * Demonstrates:
 *  - document.querySelector()
 *  - document.createElement()
 *  - appendChild() / removeChild()
 *  - classList.add() / classList.remove() / classList.toggle()
 *  - addEventListener()
 *  - Event delegation on the task list (single listener)
 *  - localStorage.setItem() / localStorage.getItem()
 *  - textContent for XSS-safe rendering of user input
 */

"use strict";

/* ==========================================================================
   Constants & Application State
   ========================================================================== */

const STORAGE_KEY = "taskflow_todo_tasks_v1";
const MAX_TASK_LENGTH = 140;
const REMOVE_ANIMATION_MS = 190;
const TOAST_DURATION_MS = 2400;
const SVG_NS = "http://www.w3.org/2000/svg";

let tasks = [];
let currentFilter = "all";
let toastTimerId = null;

/* ==========================================================================
   DOM Element References (using document.querySelector)
   ========================================================================== */

const taskForm = document.querySelector("#task-form");
const taskInput = document.querySelector("#task-input");
const inputError = document.querySelector("#input-error");
const charCount = document.querySelector("#char-count");
const taskList = document.querySelector("#task-list");
const emptyState = document.querySelector("#empty-state");
const emptyTitle = document.querySelector("#empty-title");
const emptyDescription = document.querySelector("#empty-description");
const totalCountEl = document.querySelector("#total-count");
const pendingCountEl = document.querySelector("#pending-count");
const completedCountEl = document.querySelector("#completed-count");
const progressBar = document.querySelector("#progress-bar");
const progressFill = document.querySelector("#progress-fill");
const progressLabel = document.querySelector("#progress-label");
const filterGroup = document.querySelector("#filter-group");
const clearCompletedBtn = document.querySelector("#clear-completed-btn");
const currentDateEl = document.querySelector("#current-date");
const toastEl = document.querySelector("#toast");

/* ==========================================================================
   Helper Utilities
   ========================================================================== */

/**
 * Generates a unique task ID safely across both secure (https/localhost)
 * and local file:// contexts.
 */
function generateTaskId() {
  if (
    typeof crypto !== "undefined" &&
    typeof crypto.randomUUID === "function"
  ) {
    return crypto.randomUUID();
  }
  return `${Date.now()}-${Math.random().toString(36).slice(2, 9)}`;
}

/**
 * Formats an ISO timestamp into a concise, readable label.
 */
function formatTimestamp(isoString) {
  const date = new Date(isoString);
  if (Number.isNaN(date.getTime())) {
    return "Added recently";
  }
  return `Added ${date.toLocaleString(undefined, {
    month: "short",
    day: "numeric",
    hour: "numeric",
    minute: "2-digit",
  })}`;
}

/**
 * Creates a crisp inline SVG icon via createElementNS so no innerHTML is used.
 */
function createSvgIcon(type) {
  const svg = document.createElementNS(SVG_NS, "svg");
  svg.setAttribute("viewBox", "0 0 24 24");
  svg.setAttribute("fill", "none");
  svg.setAttribute("stroke", "currentColor");
  svg.setAttribute("stroke-linecap", "round");
  svg.setAttribute("stroke-linejoin", "round");
  svg.setAttribute("aria-hidden", "true");

  if (type === "check") {
    svg.setAttribute("width", "13");
    svg.setAttribute("height", "13");
    svg.setAttribute("stroke-width", "3.2");

    const polyline = document.createElementNS(SVG_NS, "polyline");
    polyline.setAttribute("points", "20 6 9 17 4 12");
    svg.appendChild(polyline);
  } else if (type === "trash") {
    svg.setAttribute("width", "16");
    svg.setAttribute("height", "16");
    svg.setAttribute("stroke-width", "2");

    const topLine = document.createElementNS(SVG_NS, "polyline");
    topLine.setAttribute("points", "3 6 5 6 21 6");
    const body = document.createElementNS(SVG_NS, "path");
    body.setAttribute("d", "M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6");
    const lid = document.createElementNS(SVG_NS, "path");
    lid.setAttribute("d", "M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2");

    svg.appendChild(topLine);
    svg.appendChild(body);
    svg.appendChild(lid);
  }

  return svg;
}

/**
 * Displays a brief status toast using classList.add() and classList.remove().
 */
function showToast(message) {
  if (toastTimerId !== null) {
    window.clearTimeout(toastTimerId);
  }

  toastEl.textContent = message;
  toastEl.classList.add("is-visible");

  toastTimerId = window.setTimeout(() => {
    toastEl.classList.remove("is-visible");
    toastTimerId = null;
  }, TOAST_DURATION_MS);
}

/**
 * Shows an inline validation message beneath the task input.
 */
function showInputError(message) {
  inputError.textContent = message;
  inputError.classList.remove("is-hidden");
  taskInput.classList.add("is-invalid");
  taskInput.setAttribute("aria-invalid", "true");
}

/**
 * Clears the inline validation message and invalid input styling.
 */
function clearInputError() {
  inputError.textContent = "";
  inputError.classList.add("is-hidden");
  taskInput.classList.remove("is-invalid");
  taskInput.removeAttribute("aria-invalid");
}

/**
 * Updates the character counter and highlights when nearing the max length.
 */
function updateCharCounter() {
  const length = taskInput.value.length;
  charCount.textContent = `${length}/${MAX_TASK_LENGTH}`;
  charCount.classList.toggle("is-near-limit", length >= MAX_TASK_LENGTH - 20);
}

/* ==========================================================================
   localStorage Persistence
   ========================================================================== */

/**
 * Saves the current tasks array to localStorage using localStorage.setItem().
 */
function saveTasks() {
  try {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(tasks));
  } catch (error) {
    console.warn("TaskFlow: Unable to save tasks to localStorage.", error);
  }
}

/**
 * Restores saved tasks from localStorage using localStorage.getItem().
 * Validates the parsed payload so corrupted storage cannot break the app.
 */
function loadTasks() {
  try {
    const rawData = localStorage.getItem(STORAGE_KEY);
    if (!rawData) {
      return [];
    }

    const parsed = JSON.parse(rawData);
    if (!Array.isArray(parsed)) {
      return [];
    }

    return parsed
      .filter(
        (item) =>
          item &&
          typeof item.id === "string" &&
          typeof item.text === "string" &&
          item.text.trim().length > 0 &&
          typeof item.completed === "boolean"
      )
      .map((item) => ({
        id: item.id,
        text: item.text.trim().slice(0, MAX_TASK_LENGTH),
        completed: item.completed,
        createdAt:
          typeof item.createdAt === "string"
            ? item.createdAt
            : new Date().toISOString(),
      }));
  } catch (error) {
    console.warn("TaskFlow: Unable to restore tasks from localStorage.", error);
    return [];
  }
}

/* ==========================================================================
   DOM Rendering (createElement, appendChild, removeChild, textContent)
   ========================================================================== */

/**
 * Builds a single task <li> element using document.createElement() and
 * appendChild(). User-entered task text is inserted strictly via textContent
 * to prevent HTML/script injection.
 */
function createTaskElement(task) {
  const listItem = document.createElement("li");
  listItem.classList.add("task-item");
  listItem.dataset.id = task.id;

  if (task.completed) {
    listItem.classList.add("completed");
  }

  // Toggle completion button
  const toggleBtn = document.createElement("button");
  toggleBtn.type = "button";
  toggleBtn.classList.add("task-toggle");
  toggleBtn.dataset.action = "toggle";
  toggleBtn.setAttribute("aria-pressed", String(task.completed));
  toggleBtn.setAttribute(
    "aria-label",
    task.completed
      ? `Mark "${task.text}" as pending`
      : `Mark "${task.text}" as completed`
  );

  const checkboxVisual = document.createElement("span");
  checkboxVisual.classList.add("task-checkbox");
  checkboxVisual.appendChild(createSvgIcon("check"));
  toggleBtn.appendChild(checkboxVisual);

  // Task content wrapper (safe textContent + timestamp)
  const contentWrapper = document.createElement("div");
  contentWrapper.classList.add("task-content");

  const textSpan = document.createElement("span");
  textSpan.classList.add("task-text");
  textSpan.textContent = task.text; // Safe insertion — prevents XSS

  const metaSpan = document.createElement("span");
  metaSpan.classList.add("task-meta");
  metaSpan.textContent = formatTimestamp(task.createdAt);

  contentWrapper.appendChild(textSpan);
  contentWrapper.appendChild(metaSpan);

  // Delete task button
  const deleteBtn = document.createElement("button");
  deleteBtn.type = "button";
  deleteBtn.classList.add("task-delete");
  deleteBtn.dataset.action = "delete";
  deleteBtn.setAttribute("aria-label", `Delete task "${task.text}"`);
  deleteBtn.title = "Delete task";
  deleteBtn.appendChild(createSvgIcon("trash"));

  // Assemble the list item
  listItem.appendChild(toggleBtn);
  listItem.appendChild(contentWrapper);
  listItem.appendChild(deleteBtn);

  return listItem;
}

/**
 * Filters tasks based on the active toolbar filter tab.
 */
function getFilteredTasks() {
  if (currentFilter === "pending") {
    return tasks.filter((task) => !task.completed);
  }
  if (currentFilter === "completed") {
    return tasks.filter((task) => task.completed);
  }
  return tasks;
}

/**
 * Updates counters, completion progress bar, and toolbar button states.
 */
function updateStatsAndControls() {
  const total = tasks.length;
  const completed = tasks.filter((task) => task.completed).length;
  const pending = total - completed;
  const percent = total === 0 ? 0 : Math.round((completed / total) * 100);

  totalCountEl.textContent = String(total);
  pendingCountEl.textContent = String(pending);
  completedCountEl.textContent = String(completed);

  progressFill.style.width = `${percent}%`;
  progressLabel.textContent = `${percent}% complete`;
  progressBar.setAttribute("aria-valuenow", String(percent));

  clearCompletedBtn.disabled = completed === 0;
}

/**
 * Displays or hides the empty state with context-aware copy.
 */
function updateEmptyState(visibleCount) {
  if (visibleCount > 0) {
    emptyState.classList.add("is-hidden");
    return;
  }

  emptyState.classList.remove("is-hidden");

  if (tasks.length === 0) {
    emptyTitle.textContent = "Your workspace is clear";
    emptyDescription.textContent =
      "Add your first task above to start organizing your day.";
  } else if (currentFilter === "pending") {
    emptyTitle.textContent = "All caught up!";
    emptyDescription.textContent =
      "You have no pending tasks right now. Great momentum.";
  } else if (currentFilter === "completed") {
    emptyTitle.textContent = "No completed tasks yet";
    emptyDescription.textContent =
      "Check off a task to track your completed work here.";
  }
}

/**
 * Clears all existing task nodes using removeChild(), then renders the
 * currently filtered tasks via DocumentFragment + appendChild().
 */
function renderTasks() {
  while (taskList.firstChild) {
    taskList.removeChild(taskList.firstChild);
  }

  const visibleTasks = getFilteredTasks();
  const fragment = document.createDocumentFragment();

  visibleTasks.forEach((task) => {
    fragment.appendChild(createTaskElement(task));
  });

  taskList.appendChild(fragment);
  updateStatsAndControls();
  updateEmptyState(visibleTasks.length);
}

/* ==========================================================================
   Task Actions & Event Handlers
   ========================================================================== */

/**
 * Handles form submission to validate and add a new task dynamically.
 */
function handleAddTask(event) {
  event.preventDefault();

  const text = taskInput.value.trim();

  if (text.length === 0) {
    showInputError("Please enter a task before adding it to your list.");
    taskInput.focus();
    return;
  }

  clearInputError();

  const newTask = {
    id: generateTaskId(),
    text: text.slice(0, MAX_TASK_LENGTH),
    completed: false,
    createdAt: new Date().toISOString(),
  };

  tasks.unshift(newTask);
  saveTasks();

  // Reset form controls
  taskInput.value = "";
  updateCharCounter();
  taskInput.focus();

  // Insert directly into the DOM when the active filter displays pending tasks
  if (currentFilter === "completed") {
    updateStatsAndControls();
    updateEmptyState(getFilteredTasks().length);
  } else {
    const newElement = createTaskElement(newTask);
    newElement.classList.add("task-item--entering");

    if (taskList.firstChild) {
      taskList.insertBefore(newElement, taskList.firstChild);
    } else {
      taskList.appendChild(newElement);
    }

    // Trigger smooth entry transition on the next animation frame
    window.requestAnimationFrame(() => {
      newElement.classList.remove("task-item--entering");
    });

    updateStatsAndControls();
    updateEmptyState(getFilteredTasks().length);
  }

  showToast("Task added");
}

/**
 * Toggles a task's completed state using classList.toggle() and persists it.
 */
function toggleTaskCompletion(taskId, taskElement) {
  const targetTask = tasks.find((task) => task.id === taskId);
  if (!targetTask) {
    return;
  }

  targetTask.completed = !targetTask.completed;
  saveTasks();

  // Update visual state immediately using classList.toggle()
  taskElement.classList.toggle("completed", targetTask.completed);

  const toggleBtn = taskElement.querySelector('[data-action="toggle"]');
  if (toggleBtn) {
    toggleBtn.setAttribute("aria-pressed", String(targetTask.completed));
    toggleBtn.setAttribute(
      "aria-label",
      targetTask.completed
        ? `Mark "${targetTask.text}" as pending`
        : `Mark "${targetTask.text}" as completed`
    );
  }

  // If viewing a filtered subset, remove the item cleanly once toggled out
  if (
    (currentFilter === "pending" && targetTask.completed) ||
    (currentFilter === "completed" && !targetTask.completed)
  ) {
    taskElement.classList.add("task-item--removing");
    window.setTimeout(() => {
      if (taskElement.parentNode === taskList) {
        taskList.removeChild(taskElement);
      }
      updateEmptyState(getFilteredTasks().length);
    }, REMOVE_ANIMATION_MS);
  }

  updateStatsAndControls();
  showToast(
    targetTask.completed ? "Task marked completed" : "Task marked pending"
  );
}

/**
 * Deletes a single task from state, localStorage, and the DOM (via removeChild).
 */
function deleteTask(taskId, taskElement) {
  if (taskElement.classList.contains("task-item--removing")) {
    return;
  }

  const index = tasks.findIndex((task) => task.id === taskId);
  if (index === -1) {
    return;
  }

  tasks.splice(index, 1);
  saveTasks();
  updateStatsAndControls();

  taskElement.classList.add("task-item--removing");
  window.setTimeout(() => {
    if (taskElement.parentNode === taskList) {
      taskList.removeChild(taskElement);
    }
    updateEmptyState(getFilteredTasks().length);
  }, REMOVE_ANIMATION_MS);

  showToast("Task deleted");
}

/**
 * Single event delegation handler attached to #task-list.
 * Routes both completion toggles and delete actions without attaching
 * individual listeners to every dynamically created task item.
 */
function handleTaskListClick(event) {
  const actionButton = event.target.closest("[data-action]");
  if (!actionButton || !taskList.contains(actionButton)) {
    return;
  }

  const taskElement = actionButton.closest(".task-item");
  if (!taskElement) {
    return;
  }

  const taskId = taskElement.dataset.id;
  const action = actionButton.dataset.action;

  if (action === "toggle") {
    toggleTaskCompletion(taskId, taskElement);
  } else if (action === "delete") {
    deleteTask(taskId, taskElement);
  }
}

/**
 * Switches the active filter tab using event delegation and classList.toggle().
 */
function handleFilterClick(event) {
  const filterBtn = event.target.closest("[data-filter]");
  if (!filterBtn || !filterGroup.contains(filterBtn)) {
    return;
  }

  const nextFilter = filterBtn.dataset.filter;
  if (nextFilter === currentFilter) {
    return;
  }

  currentFilter = nextFilter;

  const buttons = filterGroup.querySelectorAll(".filter-btn");
  buttons.forEach((btn) => {
    const isActive = btn === filterBtn;
    btn.classList.toggle("active", isActive);
    btn.setAttribute("aria-pressed", String(isActive));
  });

  renderTasks();
}

/**
 * Removes all completed tasks from state, localStorage, and the DOM.
 */
function handleClearCompleted() {
  const completedCount = tasks.filter((task) => task.completed).length;
  if (completedCount === 0) {
    return;
  }

  tasks = tasks.filter((task) => !task.completed);
  saveTasks();

  // Remove completed DOM nodes directly via removeChild()
  const completedElements = taskList.querySelectorAll(".task-item.completed");
  completedElements.forEach((el) => {
    taskList.removeChild(el);
  });

  updateStatsAndControls();
  updateEmptyState(getFilteredTasks().length);

  showToast(
    completedCount === 1
      ? "Cleared 1 completed task"
      : `Cleared ${completedCount} completed tasks`
  );
}

/**
 * Clears validation errors and updates the character counter while typing.
 */
function handleInputChange() {
  if (taskInput.value.trim().length > 0 && !inputError.classList.contains("is-hidden")) {
    clearInputError();
  }
  updateCharCounter();
}

/* ==========================================================================
   Initialization
   ========================================================================== */

function renderCurrentDate() {
  const today = new Date();
  currentDateEl.textContent = today.toLocaleDateString(undefined, {
    weekday: "long",
    month: "long",
    day: "numeric",
  });
}

function initApp() {
  renderCurrentDate();
  tasks = loadTasks();
  updateCharCounter();
  renderTasks();

  // Register event listeners using addEventListener()
  taskForm.addEventListener("submit", handleAddTask);
  taskInput.addEventListener("input", handleInputChange);
  taskList.addEventListener("click", handleTaskListClick); // Single delegated listener
  filterGroup.addEventListener("click", handleFilterClick);
  clearCompletedBtn.addEventListener("click", handleClearCompleted);
}

document.addEventListener("DOMContentLoaded", initApp);
