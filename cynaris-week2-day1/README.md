# Week 2 – Day 1: CSS Advanced

A dependency-free front-end showcase demonstrating modern CSS custom properties, pure CSS animations, decorative pseudo-elements, sticky navigation, and smooth scrolling.

## Folder Structure

```text
cynaris-week2-day1/
├── index.html   # Semantic HTML5 markup and accessible controls
├── styles.css   # Custom properties, animations, pseudo-elements, layout & media queries
├── script.js    # Minimal theme-toggle handler only
└── README.md    # Project overview, testing checklist, and CIA research notes
```

## Features Implemented

### 1. Dark / Light Theme Switcher
- Default **light theme** defined with semantic CSS custom properties on `:root` (`--bg-page`, `--bg-surface`, `--text-primary`, `--brand-primary`, `--brand-accent`, `--border-subtle`, shadows, and focus rings).
- **Dark theme** overrides mapped under `[data-theme="dark"]` with updated `color-scheme`.
- Accessible `<button type="button">` toggle with `aria-pressed`, dynamic `aria-label`, visible focus-visible ring, and full keyboard support (`Enter` / `Space`).
- Smooth transitions across surfaces, borders, text, icons, and shadows.
- JavaScript (`script.js`) handles only the theme toggle and optional `localStorage` persistence.

### 2. CSS Animated Loading Spinners & Progress Bars
- **No GIFs, no animation libraries, no JavaScript timers.**
- **Spinners:** Primary continuous rotating ring, counter-rotating dual orbital ring (using `::after`), and staggered pulsing dots loader.
- **Progress bars:** GPU-composited `scaleX` smooth loop with moving `::after` shimmer, indeterminate sliding track, and animated diagonal striped bar.
- Includes `@media (prefers-reduced-motion: reduce)` handling for accessibility.

### 3. CSS Pseudo-elements (`::before` & `::after`)
- **Heading underline decorations:** Eyebrow bars (`::before`) and gradient expanding underlines (`::after`) on section headings and card demo headings.
- **Card accent elements:** Top gradient accent rail (`::before`) and interactive step badge (`::after`) driven by `attr(data-step)`.
- **Button hover effects:** Sliding light sheen sweep (`::before`), left-to-right fill backdrop (`::before`), and animated directional arrow indicators (`::after`).
- **Callout quote:** Decorative quotation glyph (`::before`) and vertical gradient stripe (`::after`).

### 4. Smooth Scrolling & Sticky Navigation
- `html { scroll-behavior: smooth; }` for fluid in-page navigation, with `auto` fallback for reduced motion preferences.
- Sticky `<header>` using `position: sticky; top: 0; z-index: 100;` with frosted backdrop blur.
- `scroll-margin-top` on all anchored `<section>` elements so headings never hide under the sticky bar.
- Responsive navigation layout that reflows cleanly on desktop, tablet, and mobile viewports (with horizontal overflow scrolling inside the nav row on narrow phones).

## Design Conventions

The colour system evolves the repository’s Week 1 slate-navy (`#1f4562` / `#243447`) and teal (`#0f8b8d` / `#70c1b3`) palette into a full dual-theme token architecture while keeping Week 1 deliverables completely untouched.

## How to Run Locally

Open `cynaris-week2-day1/index.html` directly in any modern browser, or serve the folder locally:

```bash
cd cynaris-week2-day1
python -m http.server 4173
```

Then visit `http://localhost:4173`.

## Testing Performed

Verified in headless Google Chrome (via Chrome DevTools Protocol against a local Python HTTP server):
- **HTML & Network:** Loaded with `readyState: "complete"`, `0` console errors, `0` uncaught exceptions, and `0` failed requests (inline SVG favicon eliminates `/favicon.ico` 404).
- **Theme Switcher:** Verified default light theme (`data-theme="light"`, `aria-pressed="false"`), click toggle to dark theme (`data-theme="dark"`, `aria-pressed="true"`, persisted in `localStorage`), and keyboard `Enter` toggle back to light theme.
- **Spinner & Progress Animations:** Sampled computed styles across time intervals to confirm continuous rotation (`spin`, `infinite`) and live animation on all three progress bars (`progressFill`, `indeterminateSlide`, `moveStripes`).
- **Pseudo-elements:** Confirmed computed rendering of `::before` and `::after` across section kickers, headings, accent cards, action buttons, and the styled callout blockquote.
- **Sticky Nav & Smooth Scroll:** Confirmed `scroll-behavior: smooth`, `position: sticky`, `top: 0px`, `z-index: 100`, and anchor-scroll clearance (`#animations` settled at `top: 88px` below the `68px`-tall header).
- **Responsiveness:** Confirmed zero horizontal overflow on desktop (`1440×900`) and mobile (`390×844`) viewports and visually inspected screenshots in both light and dark themes.
- **Week 1 Preservation:** Confirmed `main` and Week 1 folders remain unmodified on disk and in Git diff.

---

## CIA Activities — Prepared Research Notes

> **Note:** These notes are prepared strictly for reference so you can complete the official Cynaris CIA portal activity yourself. No portal activity has been logged or claimed here.

### 1. Research Question: What advanced CSS techniques do senior front-end developers use most in production?
- **Layered Design Token Architecture:** Separating primitive palette tokens, semantic theme tokens (`--bg-surface`, `--text-primary`), and component-level tokens on `:root` / `[data-theme]` makes multi-brand and dark-mode maintenance predictable.
- **Intrinsic & Fluid Responsive Layouts:** Combining CSS Grid (`minmax()`, `auto-fit` / `auto-fill`), Flexbox, `clamp()` fluid typography/spacing, and **container queries (`@container`)** so components adapt to their parent slot rather than only the global viewport.
- **Cascade Management with `@layer`:** Organizing resets, base styles, themes, components, and utilities into explicit cascade layers prevents specificity wars and eliminates `!important` overrides.
- **Compositor-Friendly Motion:** Animating `transform`, `opacity`, and `clip-path` rather than layout properties (`top`, `left`, `width`, `height`) to maintain 60fps performance, always paired with `@media (prefers-reduced-motion: reduce)`.
- **Logical Properties:** Using `padding-block`, `margin-inline`, and `inset-inline-start` for automatic RTL/internationalization support.
- **Accessible Focus & Contrast Patterns:** Leveraging `:focus-visible`, `color-scheme`, high-contrast media queries, and pseudo-element hit-area expansions while avoiding layout shift (CLS).

### 2. Research Question: What are the most useful CSS properties introduced or widely adopted in the last three years?
- **`:has()` Relational Selector:** Allows parent and sibling styling based on descendant state (e.g., card layouts reacting to an included image or form groups reacting to `:invalid`), removing many lines of JavaScript.
- **Container Queries (`container-type`, `@container`) & Container Units (`cqi`, `cqb`):** Component-driven responsiveness inside sidebars, cards, and dashboard widgets.
- **CSS Nesting (native `&`):** Cleaner scoped authoring directly in CSS without needing Sass solely for nesting.
- **`subgrid` (`grid-template-rows: subgrid`):** Aligns nested card titles, bodies, and footers across sibling grid items cleanly.
- **`color-mix()` and `light-dark()`:** Generates hover tints, alpha layers, and automatic dual-theme values natively from design tokens.
- **`@property`:** Registers typed custom properties so gradients, angles, and percentages can be animated smoothly.
- **Scroll-Driven Animations (`animation-timeline: scroll()` / `view()`):** Parallax, reveal, and reading-progress bars synced to scroll position off the main thread.
- **View Transitions API (`view-transition-name`):** Smooth cross-document and state-transition morphing.
- **Popover API & CSS Anchor Positioning:** Native accessible floating panels/tooltips tied geometrically to triggers.
- **`text-wrap: balance` / `pretty`:** Improves headline symmetry and eliminates awkward orphan words.

### 3. Career Exploration: CSS Advanced Roles and Required Skills
- **Target Roles:**
  - **UI Engineer / Design Systems Engineer** — Builds and maintains token libraries, accessible component kits, and theming engines across product teams.
  - **Senior Front-End Developer (UI Architecture)** — Owns layout architecture, Core Web Vitals (LCP/CLS/INP), responsive fidelity, and cross-browser QA.
  - **Creative Front-End / Interaction Engineer** — Crafts micro-interactions, motion choreography, SVG/CSS animations, and high-craft marketing or showcase experiences.
  - **Accessibility-Focused Front-End Specialist** — Ensures WCAG 2.2 AA/AAA compliance, keyboard navigation, focus states, reduced motion, and high-contrast theming.
- **Core Technical Skills to Build:**
  - Deep mastery of cascade layers (`@layer`), specificity, logical properties, Grid/Flexbox, subgrid, and container queries.
  - Design token tooling (CSS custom properties, Style Dictionary, Figma Variables to CSS workflows).
  - Performance & rendering internals (paint/composite/layout pipeline, `will-change` discipline, CLS prevention).
  - Accessibility (WCAG contrast, ARIA state syncing, `:focus-visible`, `prefers-reduced-motion`, `forced-colors`).
  - Modern visual testing (Playwright/Storybook visual regression across themes and breakpoints).
