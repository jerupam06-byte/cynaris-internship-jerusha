# Northbeam — Week 2, Day 2: Responsive Design Project

A modern, mobile-first, multi-section landing page built with **semantic HTML5**, **pure CSS3 (Flexbox, CSS Grid, Media Queries, CSS Variables, Fluid `clamp()` Typography)**, and minimal vanilla **JavaScript** solely for the accessible mobile navigation menu.

> **Author:** Jerusha Pamella Felix  
> **Course:** MCA – Full Stack Development  
> **Assignment:** Week 2 – Day 2 (Responsive Design)  
> **GitHub:** [https://github.com/jerupam06-byte](https://github.com/jerupam06-byte)  
> **Repository:** [https://github.com/jerupam06-byte/cynaris-internship-jerusha](https://github.com/jerupam06-byte/cynaris-internship-jerusha)  
> **Branch:** `feature/week-2-day-2`

---

## 1. Project Overview

**Northbeam** is an original startup-style landing page designed to demonstrate real-world responsive web design without relying on CSS frameworks like Bootstrap or Tailwind CSS. Every layout starts from a clean single-column mobile experience at `320px` and progressively enhances for tablets (`768px`), laptops (`1024px`), and widescreen desktop monitors (`1440px`).

## 2. Objective

Build a fully responsive, accessible, zero-overflow landing page containing four distinct sections—**Hero (with Flexbox Navbar)**, **Features (with CSS Grid)**, **Testimonials (clearly labeled illustrative samples)**, and **Footer**—and verify its rendering across five Chrome DevTools device presets plus exact required breakpoints.

## 3. Technologies Used

- **HTML5:** Semantic landmarks (`header`, `nav`, `main`, `section`, `article`, `figure`, `blockquote`, `footer`), viewport meta tag, ARIA attributes, skip link, and descriptive `alt` text.
- **CSS3:** Custom properties (`:root`), Box Model (`box-sizing: border-box`), Flexbox, CSS Grid, mobile-first `min-width` media queries, fluid `clamp()` typography, `text-wrap: balance`, subtle hover transitions, and `@media (prefers-reduced-motion: reduce)`.
- **JavaScript (ES6):** Minimal script strictly for the responsive hamburger menu toggle, Escape-key closing, outside-click dismissal, link-click closing, and desktop resize cleanup.
- **SVG Assets:** Lightweight custom vector logo mark, multi-device dashboard hero illustration, and monogram avatars for crisp rendering at every DPI.
- **No external CSS frameworks** (0 KB Bootstrap / Tailwind).

## 4. Features Implemented

1. **Section 1 — Hero Section & Responsive Navigation Bar**
   - Sticky translucent header using **Flexbox** (`justify-content: space-between; align-items: center;`).
   - Brand logo mark (`Northbeam`), 4 navigation links, and primary CTA button.
   - Accessible **hamburger menu** below `768px` with smooth CSS line-to-close animation and full keyboard support (`aria-expanded`, `aria-controls`, `Escape` key).
   - Hero heading with gradient accent, concise value proposition, primary & secondary CTAs (`>= 44px` tap targets), 3-column highlight strip, and crisp multi-device SVG dashboard illustration.
2. **Section 2 — Features Section**
   - Section introduction paired with 4 breakpoint pills (`320px`, `768px`, `1024px`, `1440px`).
   - **6 feature cards** arranged with **CSS Grid**, each with a custom SVG icon badge, heading, description, and smooth hover lift/glow transition.
3. **Section 3 — Testimonials Section**
   - **3 clearly illustrative sample testimonial cards** (`Sample User A`, `Sample User B`, `Sample User C`) with a transparent academic disclaimer note—no fake real-person endorsements.
   - Monogram SVG avatars, accessible 5-star ratings (`aria-label="5 out of 5 stars"`), and responsive Grid + Flexbox internal alignment.
   - Balanced **2 + 1 featured span** layout on tablets (`768px`) so no empty slot appears.
4. **Section 4 — Footer**
   - Dark high-contrast footer with brand summary, navigation links, assignment documentation links, social links (including GitHub profile), and copyright notice.
   - Responsive Grid (`1 col` → `2 cols` → `4 cols`) with a Flexbox bottom legal bar.

## 5. Project Folder Structure

```text
cynaris-week2-day2/
├── index.html                    # Semantic HTML5 markup for all 4 sections
├── css/
│   └── style.css                 # Mobile-first CSS3, variables, Flexbox, Grid & media queries
├── js/
│   └── script.js                 # Accessible mobile hamburger menu toggle only
├── assets/
│   └── images/
│       ├── logo-mark.svg         # Brand logo mark & favicon
│       ├── hero-dashboard.svg    # Multi-device responsive dashboard illustration
│       ├── avatar-1.svg          # Sample User A monogram avatar
│       ├── avatar-2.svg          # Sample User B monogram avatar
│       └── avatar-3.svg          # Sample User C monogram avatar
├── screenshots/
│   ├── mobile-320px.png          # Actual rendered screenshot at 320px
│   ├── tablet-768px.png          # Actual rendered screenshot at 768px
│   └── desktop-1440px.png        # Actual rendered screenshot at 1440px
├── README.md                     # Project documentation & test results
├── CIA_Research_Week2_Day2.md    # CIA research study notes
└── VIVA_Questions_Week2_Day2.md  # Viva preparation Q&A with code examples
```

## 6. Responsive Breakpoints

| Breakpoint | Target Device | Header / Nav | Hero Layout | Features Grid | Testimonials Grid | Footer Grid |
| --- | --- | --- | --- | --- | --- | --- |
| **320px (base)** | Small mobile | Hamburger toggle + dropdown | Stacked (`column`) | **1 column** | **1 column** | **1 column** |
| **768px** | Tablet (iPad) | Horizontal Flexbox navbar | Stacked (`column`) | **2 columns** | **2 cols (1 full + 2)** | **2 columns** |
| **1024px** | Laptop / iPad Pro | Horizontal Flexbox navbar | Side-by-side (`row`) | **3 columns** | **3 equal columns** | **4 columns** |
| **1440px** | Large Desktop | Horizontal Flexbox navbar | Side-by-side (`row`, wider gap) | **3 columns** (`80rem` max) | **3 equal columns** | **4 columns** |

## 7. How Flexbox Is Used

Flexbox handles **one-dimensional alignment** (single rows or columns) across the page:

- **`.header-inner`:** `display: flex; justify-content: space-between; align-items: center;` keeps the logo and menu controls aligned evenly.
- **`.primary-nav` & `.nav-list`:** `flex-direction: column` for the mobile dropdown drawer, switching to `flex-direction: row` at `min-width: 768px`.
- **`.hero-layout`:** Switches from `flex-direction: column` (mobile/tablet) to `flex-direction: row` (laptop/desktop) so the hero text and dashboard illustration sit cleanly side by side.
- **`.hero-actions`:** Stacks buttons vertically on `320px` phones for easy thumb tapping and places them side by side on `768px+`.
- **`.feature-card` & `.testimonial-card`:** Use `flex-direction: column` (with `justify-content: space-between` and `flex-grow: 1`) so author bars align smoothly at the bottom of equal-height cards.
- **`.footer-bottom`:** Switches from stacked text on mobile to `justify-content: space-between; align-items: center;` on tablet and desktop.

## 8. How CSS Grid Is Used

CSS Grid handles **two-dimensional multi-column layouts**:

- **`.hero-metrics`:** `grid-template-columns: repeat(3, minmax(0, 1fr));` keeps all three KPI highlights evenly spaced even on narrow `320px` phones.
- **`.features-grid`:** Adapts automatically via `grid-template-columns`: `1fr` (mobile) → `repeat(2, minmax(0, 1fr))` (tablet) → `repeat(3, minmax(0, 1fr))` (laptop/desktop).
- **`.testimonials-grid`:** `1fr` (mobile) → `repeat(2, minmax(0, 1fr))` with `.testimonial-featured { grid-column: 1 / -1; }` (tablet) → `repeat(3, minmax(0, 1fr))` (laptop/desktop).
- **`.footer-grid`:** `1fr` (mobile) → `repeat(2, minmax(0, 1fr))` (tablet) → `1.5fr 1fr 1fr 1.2fr` (laptop/desktop) so the brand column receives extra horizontal space.

Using `minmax(0, 1fr)` prevents long words or inline code tags from stretching a column and causing horizontal overflow.

## 9. How Media Queries Work

This stylesheet uses **mobile-first `min-width` media queries** only:

1. **Base CSS (`< 768px`):** Optimizes small phones (`320px`–`767px`) with hamburger menu, single-column grids, full-width buttons, and compact padding.
2. **`@media (min-width: 768px)`:** Replaces the hamburger menu with the inline navbar, places hero buttons side by side, switches Features and Footer to 2 columns, and arranges Testimonials into a balanced 2+1 layout.
3. **`@media (min-width: 1024px)`:** Turns Hero into a 2-column split, expands Features and Testimonials to 3 columns, and switches Footer to 4 columns.
4. **`@media (min-width: 1440px)`:** Expands `--container-max` from `75rem` to `80rem` and adds extra breathing room around sections and cards.
5. **`@media (prefers-reduced-motion: reduce)`:** Disables smooth scrolling and transitions for users who prefer reduced motion.

## 10. Installation & How to Run Locally

No build tools or `npm install` steps are required.

```bash
# Clone the repository (if you do not already have it)
git clone git@github.com:jerupam06-byte/cynaris-internship-jerusha.git
cd cynaris-internship-jerusha

# Switch to the assignment branch
git checkout feature/week-2-day-2
```

Open `cynaris-week2-day2/index.html` using either:
- **VS Code Live Server:** Right-click `index.html` → **Open with Live Server**.
- **Direct browser open:** Double-click `index.html` in File Explorer.
- **Python local server (optional):**
  ```bash
  cd cynaris-week2-day2
  python -m http.server 8000
  ```
  Then visit `http://localhost:8000` in Chrome.

## 11. Responsive Testing Results

Tested in **Google Chrome (Headless DevTools Protocol)** across all 5 requested device presets plus the exact `320px`, `768px`, `1024px`, and `1440px` widths:

| Preset / Width | Viewport | `scrollWidth` | Overflow? | Hamburger Menu | Features Cols | Testimonials Cols | Footer Cols | Hero Flow | Broken Imgs |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| **320px (Small Mobile)** | `320px` | `320px` | No | Visible (`open`/`close` pass) | 1 | 1 | 1 | Column | 0 |
| **iPhone SE** | `375px` | `375px` | No | Visible | 1 | 1 | 1 | Column | 0 |
| **iPhone 14 Pro** | `393px` | `393px` | No | Visible | 1 | 1 | 1 | Column | 0 |
| **iPad** | `768px` | `768px` | No | Hidden (inline nav) | 2 | 2 (1+2 balanced) | 2 | Column | 0 |
| **iPad Pro** | `1024px` | `1024px` | No | Hidden (inline nav) | 3 | 3 | 4 | Row | 0 |
| **Desktop** | `1440px` | `1425px` | No | Hidden (inline nav) | 3 | 3 | 4 | Row | 0 |

- **Console errors:** `0`
- **Page runtime errors:** `0`
- **Missing `alt` attributes:** `0`
- **Undersized buttons (`< 40px`):** `0`
- **Mobile hamburger menu click test:** Opened (`aria-expanded="true"`) and closed (`aria-expanded="false"`) cleanly.

## 12. Screenshots (Actual Rendered Captures)

### Mobile (`320px`)
![Mobile 320px screenshot](screenshots/mobile-320px.png)

### Tablet (`768px`)
![Tablet 768px screenshot](screenshots/tablet-768px.png)

### Desktop (`1440px`)
![Desktop 1440px screenshot](screenshots/desktop-1440px.png)

## 13. Additional Assignment Deliverables

- [CIA_Research_Week2_Day2.md](CIA_Research_Week2_Day2.md) — Research notes covering Responsive vs. Adaptive Design in 2025, design patterns, skills, industry applications, and key takeaways.
- [VIVA_Questions_Week2_Day2.md](VIVA_Questions_Week2_Day2.md) — Detailed beginner-friendly answers and code examples for all 12 viva questions.

## 14. GitHub & Author Information

- **Author:** Jerusha Pamella Felix
- **Course:** MCA – Full Stack Development
- **GitHub Profile:** [https://github.com/jerupam06-byte](https://github.com/jerupam06-byte)
- **Repository:** `git@github.com:jerupam06-byte/cynaris-internship-jerusha.git`
- **Feature Branch:** `feature/week-2-day-2`
- **Commit Message:** `feat: responsive-design-advanced week-2-day-2 complete`
