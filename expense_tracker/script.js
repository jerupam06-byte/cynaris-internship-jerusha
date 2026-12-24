/**
 * SpendLedger — Personal Expense Tracker
 * Cynaris Full Stack Development Internship · Week 2 – Day 5 (Frontend Mini Project)
 *
 * Features:
 *  - Add, view, filter, and delete expenses (name, amount, category)
 *  - Automatic total, average, top category, and percentage breakdown
 *  - Strict input & amount validation with accessible inline feedback
 *  - localStorage persistence with fault-tolerant parsing
 *  - XSS-safe DOM rendering (createElement + textContent, zero innerHTML)
 *  - Single-listener event delegation for expense deletion
 */

"use strict";

/* ==========================================================================
   Constants & Category Metadata
   ========================================================================== */

const STORAGE_KEY = "spendledger_expenses_v1";
const MAX_NAME_LENGTH = 60;
const MAX_AMOUNT = 99999999.99;
const REMOVE_ANIMATION_MS = 190;
const TOAST_DURATION_MS = 2400;
const CLEAR_CONFIRM_MS = 3500;
const SVG_NS = "http://www.w3.org/2000/svg";

const CATEGORY_META = {
  "Food & Dining": { className: "cat-food", color: "#f59e0b", glyph: "F" },
  Transport: { className: "cat-transport", color: "#3b82f6", glyph: "T" },
  Shopping: { className: "cat-shopping", color: "#8b5cf6", glyph: "S" },
  "Bills & Utilities": { className: "cat-bills", color: "#f43f5e", glyph: "B" },
  Entertainment: {
    className: "cat-entertainment",
    color: "#ec4899",
    glyph: "E",
  },
  Health: { className: "cat-health", color: "#10b981", glyph: "H" },
  Other: { className: "cat-other", color: "#64748b", glyph: "O" },
};

const VALID_CATEGORIES = new Set(Object.keys(CATEGORY_META));

const currencyFormatter = new Intl.NumberFormat("en-IN", {
  style: "currency",
  currency: "INR",
  minimumFractionDigits: 2,
  maximumFractionDigits: 2,
});

/* ==========================================================================
   Application State
   ========================================================================== */

let expenses = [];
let activeCategory = "all";
let toastTimerId = null;
let clearConfirmTimerId = null;
let isConfirmingClear = false;

/* ==========================================================================
   DOM Element References
   ========================================================================== */

const expenseForm = document.querySelector("#expense-form");
const nameInput = document.querySelector("#expense-name");
const amountInput = document.querySelector("#expense-amount");
const categorySelect = document.querySelector("#expense-category");

const nameError = document.querySelector("#name-error");
const amountError = document.querySelector("#amount-error");
const categoryError = document.querySelector("#category-error");

const totalAmountEl = document.querySelector("#total-amount");
const totalMetaEl = document.querySelector("#total-meta");
const expenseCountEl = document.querySelector("#expense-count");
const averageAmountEl = document.querySelector("#average-amount");
const topCategoryEl = document.querySelector("#top-category");
const topCategoryMetaEl = document.querySelector("#top-category-meta");
const currentPeriodEl = document.querySelector("#current-period");

const breakdownSection = document.querySelector("#breakdown-section");
const breakdownBar = document.querySelector("#breakdown-bar");
const breakdownLegend = document.querySelector("#breakdown-legend");

const categoryFilter = document.querySelector("#category-filter");
const filteredTotalEl = document.querySelector("#filtered-total");
const clearAllBtn = document.querySelector("#clear-all-btn");
const expenseList = document.querySelector("#expense-list");
const emptyState = document.querySelector("#empty-state");
const emptyTitle = document.querySelector("#empty-title");
const emptyDescription = document.querySelector("#empty-description");
const toastEl = document.querySelector("#toast");

/* ==========================================================================
   Utilities
   ========================================================================== */

function generateId() {
  if (
    typeof crypto !== "undefined" &&
    typeof crypto.randomUUID === "function"
  ) {
    return crypto.randomUUID();
  }
  return `${Date.now()}-${Math.random().toString(36).slice(2, 9)}`;
}

function formatCurrency(value) {
  return currencyFormatter.format(Number.isFinite(value) ? value : 0);
}

function formatDate(isoString) {
  const date = new Date(isoString);
  if (Number.isNaN(date.getTime())) {
    return "Just now";
  }
  return date.toLocaleString(undefined, {
    month: "short",
    day: "numeric",
    hour: "numeric",
    minute: "2-digit",
  });
}

function createTrashIcon() {
  const svg = document.createElementNS(SVG_NS, "svg");
  svg.setAttribute("width", "16");
  svg.setAttribute("height", "16");
  svg.setAttribute("viewBox", "0 0 24 24");
  svg.setAttribute("fill", "none");
  svg.setAttribute("stroke", "currentColor");
  svg.setAttribute("stroke-width", "2");
  svg.setAttribute("stroke-linecap", "round");
  svg.setAttribute("stroke-linejoin", "round");
  svg.setAttribute("aria-hidden", "true");

  const line = document.createElementNS(SVG_NS, "polyline");
  line.setAttribute("points", "3 6 5 6 21 6");
  const body = document.createElementNS(SVG_NS, "path");
  body.setAttribute("d", "M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6");
  const lid = document.createElementNS(SVG_NS, "path");
  lid.setAttribute("d", "M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2");

  svg.appendChild(line);
  svg.appendChild(body);
  svg.appendChild(lid);
  return svg;
}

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

function clearElementChildren(container) {
  while (container.firstChild) {
    container.removeChild(container.firstChild);
  }
}

/* ==========================================================================
   Inline Validation Helpers
   ========================================================================== */

function setFieldError(inputEl, errorEl, message) {
  errorEl.textContent = message;
  errorEl.classList.remove("is-hidden");
  inputEl.classList.add("is-invalid");
  inputEl.setAttribute("aria-invalid", "true");
}

function clearFieldError(inputEl, errorEl) {
  errorEl.textContent = "";
  errorEl.classList.add("is-hidden");
  inputEl.classList.remove("is-invalid");
  inputEl.removeAttribute("aria-invalid");
}

function clearAllErrors() {
  clearFieldError(nameInput, nameError);
  clearFieldError(amountInput, amountError);
  clearFieldError(categorySelect, categoryError);
}

/**
 * Validates expense name, amount, and category.
 * Returns { valid, name, amount, category } and displays clear per-field errors.
 */
function validateForm() {
  clearAllErrors();
  let isValid = true;
  let firstInvalid = null;

  const rawName = nameInput.value.trim();
  const rawAmount = amountInput.value.trim().replaceAll(",", "");
  const rawCategory = categorySelect.value;

  if (rawName.length === 0) {
    setFieldError(nameInput, nameError, "Please enter an expense name.");
    isValid = false;
    firstInvalid = firstInvalid || nameInput;
  } else if (rawName.length > MAX_NAME_LENGTH) {
    setFieldError(
      nameInput,
      nameError,
      `Name must be ${MAX_NAME_LENGTH} characters or fewer.`
    );
    isValid = false;
    firstInvalid = firstInvalid || nameInput;
  }

  let parsedAmount = NaN;
  if (rawAmount.length === 0) {
    setFieldError(amountInput, amountError, "Please enter an amount.");
    isValid = false;
    firstInvalid = firstInvalid || amountInput;
  } else if (!/^-?\d+(\.\d+)?$/.test(rawAmount)) {
    setFieldError(
      amountInput,
      amountError,
      "Please enter a valid number (e.g., 250 or 149.50)."
    );
    isValid = false;
    firstInvalid = firstInvalid || amountInput;
  } else {
    parsedAmount = Number(rawAmount);
    if (!Number.isFinite(parsedAmount) || parsedAmount <= 0) {
      setFieldError(
        amountInput,
        amountError,
        "Amount must be greater than ₹0.00."
      );
      isValid = false;
      firstInvalid = firstInvalid || amountInput;
    } else if (/\.\d{3,}$/.test(rawAmount)) {
      setFieldError(
        amountInput,
        amountError,
        "Please enter at most 2 decimal places."
      );
      isValid = false;
      firstInvalid = firstInvalid || amountInput;
    } else if (parsedAmount > MAX_AMOUNT) {
      setFieldError(
        amountInput,
        amountError,
        `Amount cannot exceed ${formatCurrency(MAX_AMOUNT)}.`
      );
      isValid = false;
      firstInvalid = firstInvalid || amountInput;
    }
  }

  if (!VALID_CATEGORIES.has(rawCategory)) {
    setFieldError(categorySelect, categoryError, "Please choose a category.");
    isValid = false;
    firstInvalid = firstInvalid || categorySelect;
  }

  if (firstInvalid) {
    firstInvalid.focus();
  }

  return {
    valid: isValid,
    name: rawName,
    amount: Math.round(parsedAmount * 100) / 100,
    category: rawCategory,
  };
}

/* ==========================================================================
   localStorage Persistence
   ========================================================================== */

function saveExpenses() {
  try {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(expenses));
  } catch (error) {
    console.warn("SpendLedger: Unable to save expenses to localStorage.", error);
  }
}

function loadExpenses() {
  try {
    const raw = localStorage.getItem(STORAGE_KEY);
    if (!raw) {
      return [];
    }
    const parsed = JSON.parse(raw);
    if (!Array.isArray(parsed)) {
      return [];
    }

    return parsed
      .filter(
        (item) =>
          item &&
          typeof item.id === "string" &&
          typeof item.name === "string" &&
          item.name.trim().length > 0 &&
          typeof item.amount === "number" &&
          Number.isFinite(item.amount) &&
          item.amount > 0 &&
          item.amount <= MAX_AMOUNT &&
          VALID_CATEGORIES.has(item.category)
      )
      .map((item) => ({
        id: item.id,
        name: item.name.trim().slice(0, MAX_NAME_LENGTH),
        amount: Math.round(item.amount * 100) / 100,
        category: item.category,
        createdAt:
          typeof item.createdAt === "string"
            ? item.createdAt
            : new Date().toISOString(),
      }));
  } catch (error) {
    console.warn(
      "SpendLedger: Unable to restore expenses from localStorage.",
      error
    );
    return [];
  }
}

/* ==========================================================================
   Calculations & Rendering
   ========================================================================== */

function getFilteredExpenses() {
  if (activeCategory === "all") {
    return expenses;
  }
  return expenses.filter((item) => item.category === activeCategory);
}

function computeTotalsByCategory(items) {
  const totals = new Map();
  items.forEach((item) => {
    const prev = totals.get(item.category) || 0;
    totals.set(item.category, Math.round((prev + item.amount) * 100) / 100);
  });
  return Array.from(totals.entries()).sort((a, b) => b[1] - a[1]);
}

function updateSummaryAndBreakdown() {
  const count = expenses.length;
  const total =
    Math.round(expenses.reduce((sum, item) => sum + item.amount, 0) * 100) /
    100;
  const avg = count === 0 ? 0 : total / count;

  totalAmountEl.textContent = formatCurrency(total);
  totalMetaEl.textContent =
    count === 0
      ? "No expenses recorded yet"
      : `Across ${count} ${count === 1 ? "entry" : "entries"}`;

  expenseCountEl.textContent = String(count);
  averageAmountEl.textContent = `Avg ${formatCurrency(avg)} per entry`;

  clearAllBtn.disabled = count === 0;
  if (count === 0) {
    resetClearConfirmation();
  }

  const categoryTotals = computeTotalsByCategory(expenses);

  if (categoryTotals.length === 0 || total <= 0) {
    topCategoryEl.textContent = "—";
    topCategoryMetaEl.textContent = "Add an expense to analyze";
    breakdownSection.classList.add("is-hidden");
    clearElementChildren(breakdownBar);
    clearElementChildren(breakdownLegend);
    return;
  }

  const [topName, topValue] = categoryTotals[0];
  const topPct = Math.round((topValue / total) * 100);
  topCategoryEl.textContent = topName;
  topCategoryMetaEl.textContent = `${formatCurrency(topValue)} (${topPct}% of total)`;

  // Render segmented spending bar & legend safely via DOM APIs
  breakdownSection.classList.remove("is-hidden");
  clearElementChildren(breakdownBar);
  clearElementChildren(breakdownLegend);

  const barFragment = document.createDocumentFragment();
  const legendFragment = document.createDocumentFragment();

  categoryTotals.forEach(([category, amount]) => {
    const meta = CATEGORY_META[category] || CATEGORY_META.Other;
    const pct = (amount / total) * 100;
    const roundedPct = Math.round(pct);

    const segment = document.createElement("div");
    segment.classList.add("breakdown-segment");
    segment.style.width = `${pct.toFixed(2)}%`;
    segment.style.backgroundColor = meta.color;
    segment.title = `${category}: ${formatCurrency(amount)} (${roundedPct}%)`;
    barFragment.appendChild(segment);

    const legendItem = document.createElement("li");
    legendItem.classList.add("legend-item");

    const dot = document.createElement("span");
    dot.classList.add("legend-dot");
    dot.style.backgroundColor = meta.color;

    const label = document.createElement("span");
    label.textContent = `${category} `;

    const pctSpan = document.createElement("span");
    pctSpan.classList.add("legend-pct");
    pctSpan.textContent = `${roundedPct}%`;

    legendItem.appendChild(dot);
    legendItem.appendChild(label);
    legendItem.appendChild(pctSpan);
    legendFragment.appendChild(legendItem);
  });

  breakdownBar.appendChild(barFragment);
  breakdownLegend.appendChild(legendFragment);
}

function updateFilteredBadge(visibleExpenses) {
  if (activeCategory === "all" || expenses.length === 0) {
    filteredTotalEl.classList.add("is-hidden");
    return;
  }

  const subtotal = visibleExpenses.reduce((sum, item) => sum + item.amount, 0);
  filteredTotalEl.textContent = `${visibleExpenses.length} shown · ${formatCurrency(subtotal)}`;
  filteredTotalEl.classList.remove("is-hidden");
}

function updateEmptyState(visibleCount) {
  if (visibleCount > 0) {
    emptyState.classList.add("is-hidden");
    return;
  }

  emptyState.classList.remove("is-hidden");

  if (expenses.length === 0) {
    emptyTitle.textContent = "No expenses yet";
    emptyDescription.textContent =
      "Add your first expense on the left to start tracking where your money goes.";
  } else {
    emptyTitle.textContent = `No ${activeCategory} expenses`;
    emptyDescription.textContent =
      "Choose another category or switch back to All Categories to view saved records.";
  }
}

/**
 * Creates a single expense <li> node using createElement(), appendChild(),
 * and textContent (XSS-safe).
 */
function createExpenseElement(expense) {
  const meta = CATEGORY_META[expense.category] || CATEGORY_META.Other;

  const li = document.createElement("li");
  li.classList.add("expense-item", meta.className);
  li.dataset.id = expense.id;

  const iconBadge = document.createElement("div");
  iconBadge.classList.add("expense-icon-badge");
  iconBadge.setAttribute("aria-hidden", "true");
  iconBadge.textContent = meta.glyph;

  const info = document.createElement("div");
  info.classList.add("expense-info");

  const nameSpan = document.createElement("span");
  nameSpan.classList.add("expense-name");
  nameSpan.textContent = expense.name;

  const metaRow = document.createElement("div");
  metaRow.classList.add("expense-meta");

  const catPill = document.createElement("span");
  catPill.classList.add("category-pill");
  catPill.textContent = expense.category;

  const dateSpan = document.createElement("span");
  dateSpan.textContent = formatDate(expense.createdAt);

  metaRow.appendChild(catPill);
  metaRow.appendChild(dateSpan);
  info.appendChild(nameSpan);
  info.appendChild(metaRow);

  const right = document.createElement("div");
  right.classList.add("expense-right");

  const amountSpan = document.createElement("span");
  amountSpan.classList.add("expense-amount");
  amountSpan.textContent = formatCurrency(expense.amount);

  const deleteBtn = document.createElement("button");
  deleteBtn.type = "button";
  deleteBtn.classList.add("expense-delete");
  deleteBtn.dataset.action = "delete";
  deleteBtn.setAttribute(
    "aria-label",
    `Delete expense "${expense.name}" of ${formatCurrency(expense.amount)}`
  );
  deleteBtn.title = "Delete expense";
  deleteBtn.appendChild(createTrashIcon());

  right.appendChild(amountSpan);
  right.appendChild(deleteBtn);

  li.appendChild(iconBadge);
  li.appendChild(info);
  li.appendChild(right);

  return li;
}

function renderExpenses() {
  clearElementChildren(expenseList);

  const visibleExpenses = getFilteredExpenses();
  const fragment = document.createDocumentFragment();

  visibleExpenses.forEach((expense) => {
    fragment.appendChild(createExpenseElement(expense));
  });

  expenseList.appendChild(fragment);
  updateSummaryAndBreakdown();
  updateFilteredBadge(visibleExpenses);
  updateEmptyState(visibleExpenses.length);
}

/* ==========================================================================
   Event Handlers
   ========================================================================== */

function handleAddExpense(event) {
  event.preventDefault();

  const result = validateForm();
  if (!result.valid) {
    return;
  }

  const newExpense = {
    id: generateId(),
    name: result.name,
    amount: result.amount,
    category: result.category,
    createdAt: new Date().toISOString(),
  };

  expenses.unshift(newExpense);
  saveExpenses();
  resetClearConfirmation();

  // Reset form fields cleanly
  expenseForm.reset();
  nameInput.focus();

  const shouldInsertVisible =
    activeCategory === "all" || activeCategory === newExpense.category;

  if (shouldInsertVisible) {
    const itemEl = createExpenseElement(newExpense);
    itemEl.classList.add("expense-item--entering");

    if (expenseList.firstChild) {
      expenseList.insertBefore(itemEl, expenseList.firstChild);
    } else {
      expenseList.appendChild(itemEl);
    }

    window.requestAnimationFrame(() => {
      itemEl.classList.remove("expense-item--entering");
    });
  }

  const visibleExpenses = getFilteredExpenses();
  updateSummaryAndBreakdown();
  updateFilteredBadge(visibleExpenses);
  updateEmptyState(visibleExpenses.length);

  showToast(`Added ${formatCurrency(newExpense.amount)} expense`);
}

function handleExpenseListClick(event) {
  const deleteBtn = event.target.closest('[data-action="delete"]');
  if (!deleteBtn || !expenseList.contains(deleteBtn)) {
    return;
  }

  const itemEl = deleteBtn.closest(".expense-item");
  if (!itemEl || itemEl.classList.contains("expense-item--removing")) {
    return;
  }

  const expenseId = itemEl.dataset.id;
  const index = expenses.findIndex((item) => item.id === expenseId);
  if (index === -1) {
    return;
  }

  const [removed] = expenses.splice(index, 1);
  saveExpenses();
  resetClearConfirmation();

  itemEl.classList.add("expense-item--removing");
  window.setTimeout(() => {
    if (itemEl.parentNode === expenseList) {
      expenseList.removeChild(itemEl);
    }
    const visibleExpenses = getFilteredExpenses();
    updateFilteredBadge(visibleExpenses);
    updateEmptyState(visibleExpenses.length);
  }, REMOVE_ANIMATION_MS);

  updateSummaryAndBreakdown();
  showToast(`Deleted "${removed.name}"`);
}

function handleCategoryFilterChange() {
  activeCategory = categoryFilter.value;
  renderExpenses();
}

function resetClearConfirmation() {
  isConfirmingClear = false;
  if (clearConfirmTimerId !== null) {
    window.clearTimeout(clearConfirmTimerId);
    clearConfirmTimerId = null;
  }
  clearAllBtn.textContent = "Clear All";
  clearAllBtn.classList.remove("is-confirming");
}

function handleClearAll() {
  if (expenses.length === 0) {
    return;
  }

  // Two-step inline confirmation avoids blocking window.confirm() dialogs
  if (!isConfirmingClear) {
    isConfirmingClear = true;
    clearAllBtn.textContent = "Confirm Clear?";
    clearAllBtn.classList.add("is-confirming");
    clearConfirmTimerId = window.setTimeout(
      resetClearConfirmation,
      CLEAR_CONFIRM_MS
    );
    return;
  }

  const clearedCount = expenses.length;
  expenses = [];
  saveExpenses();
  resetClearConfirmation();
  renderExpenses();
  showToast(
    clearedCount === 1
      ? "Cleared 1 expense"
      : `Cleared all ${clearedCount} expenses`
  );
}

/* ==========================================================================
   Initialization
   ========================================================================== */

function initApp() {
  const now = new Date();
  currentPeriodEl.textContent = now.toLocaleDateString(undefined, {
    month: "long",
    year: "numeric",
  });

  expenses = loadExpenses();
  renderExpenses();

  expenseForm.addEventListener("submit", handleAddExpense);
  expenseList.addEventListener("click", handleExpenseListClick);
  categoryFilter.addEventListener("change", handleCategoryFilterChange);
  clearAllBtn.addEventListener("click", handleClearAll);

  // Clear field errors as the user corrects inputs
  nameInput.addEventListener("input", () => {
    if (!nameError.classList.contains("is-hidden")) {
      clearFieldError(nameInput, nameError);
    }
  });
  amountInput.addEventListener("input", () => {
    if (!amountError.classList.contains("is-hidden")) {
      clearFieldError(amountInput, amountError);
    }
  });
  categorySelect.addEventListener("change", () => {
    if (!categoryError.classList.contains("is-hidden")) {
      clearFieldError(categorySelect, categoryError);
    }
  });
}

document.addEventListener("DOMContentLoaded", initApp);
