# SpendLedger — Expense Tracker

**Cynaris Full Stack Development Internship · Week 2 – Day 5: Frontend Mini Project**

SpendLedger is a responsive personal **Expense Tracker** built with **HTML5**, **CSS3**, and **Vanilla JavaScript**. It lets you log daily expenses with categories, automatically calculates totals and spending breakdowns, validates inputs cleanly, and persists records across browser reloads via `localStorage`.

---

## Live Demo

- **Live Demo URL:** `[Add GitHub Pages URL after deployment completes]`
  - Expected URL once GitHub Pages is enabled on `main` (root): `https://jerupam06-byte.github.io/cynaris-internship-jerusha/expense_tracker/`

---

## Project Structure

```text
expense_tracker/
├── index.html   # Semantic dashboard layout, form, KPI cards, and empty state
├── style.css    # Responsive design tokens, category themes, and media queries
├── script.js    # Vanilla JS DOM logic, validation, analytics, and localStorage
└── README.md    # Project documentation
```

---

## Features

- **Add New Expenses:** Enter an expense name, amount (INR `₹`), and category (`Food & Dining`, `Transport`, `Shopping`, `Bills & Utilities`, `Entertainment`, `Health`, `Other`).
- **Automatic Calculations:** Updates **Total Expenses**, **Transaction Count**, **Average Entry Amount**, **Top Category**, and a live segmented **Spending Breakdown** bar automatically.
- **Category Filtering:** Filter expense history by any category with a live subtotal pill.
- **Delete Individual Expenses:** Smoothly remove individual records using a single delegated click listener on the expense list.
- **Two-Step Clear All:** Safe inline confirmation (`Confirm Clear?`) avoids intrusive browser alert dialogs.
- **Strict Input & Amount Validation:** Rejects empty names, missing categories, non-numeric values, zero or negative amounts, values with more than 2 decimal places, and amounts exceeding `₹9,99,99,999.99`.
- **Empty State Illustration:** Displays a custom SVG wallet illustration and context-aware message when there are no expenses or no matches for the active filter.
- **`localStorage` Persistence:** Saves records under `"spendledger_expenses_v1"` on every change and safely restores/validates them on page reload.
- **XSS-Safe Rendering:** Inserts all user-entered text strictly via `textContent` and constructs DOM/SVG nodes via `document.createElement()` / `document.createElementNS()`.
- **Responsive Design:** Adapts cleanly across desktop, tablet, and mobile screens using CSS media queries (`880px` and `640px` breakpoints), plus reduced-motion support.

---

## Technologies Used

- **HTML5** — Semantic structure, accessible labels, ARIA live regions, and inline SVG graphics.
- **CSS3** — Custom properties, Flexbox, CSS Grid, category color themes, transitions, and responsive media queries.
- **Vanilla JavaScript (ES6+)** — DOM manipulation, event delegation, `Intl.NumberFormat` currency formatting, input validation, and `localStorage` persistence.
- **Zero External Dependencies** — No frameworks, libraries, or external font CDNs required.

---

## Screenshots

> Replace or add image links below after uploading screenshots to your repository (for example inside `expense_tracker/screenshots/`).

| View | Description | Preview |
| --- | --- | --- |
| **Desktop Dashboard** | Two-column layout with KPI cards, Add Expense form, category breakdown bar, and expense history | _Add screenshot here_ |
| **Desktop Empty State** | Clean wallet illustration before the first expense is added | _Add screenshot here_ |
| **Mobile View (390×844)** | Stacked KPI cards, full-width form controls, and zero horizontal overflow | _Add screenshot here_ |

---

## How to Run Locally

No build tools or package installation required.

### Option 1: Open Directly in a Browser
1. Navigate to the `expense_tracker/` directory.
2. Double-click `index.html` to open it in Chrome, Edge, Firefox, or Safari.

### Option 2: Run with a Local HTTP Server
- **VS Code Live Server:** Right-click `expense_tracker/index.html` and click **Open with Live Server**.
- **Python 3:**
  ```bash
  cd expense_tracker
  python -m http.server 8000
  ```
  Open `http://localhost:8000` in your browser.
