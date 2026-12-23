# Cynaris Internship — Week 2, Day 3: JavaScript Fundamentals

Practical ES6+ fundamentals, array higher-order methods, asynchronous JavaScript (Promises and `async/await`), and Fetch API integration using Node.js.

> **Author:** Jerusha Pamella Felix  
> **Role:** Full Stack Development Intern  
> **Assignment:** Week 2 – Day 3 (JavaScript Fundamentals)  
> **Repository:** [https://github.com/jerupam06-byte/cynaris-internship-jerusha](https://github.com/jerupam06-byte/cynaris-internship-jerusha)  
> **Branch:** `feature/week-2-day-3`

---

## 1. Lesson Objective

Strengthen core modern JavaScript (ES6+) proficiency by building a clean, well-documented, runnable script ([js_fundamentals.js](js_fundamentals.js)) that demonstrates:

- Concise ES6+ function syntax and parameter handling.
- Immutable array and object updates with the spread operator.
- Functional data processing with `map()`, `filter()`, and `reduce()`.
- Asynchronous programming using both Promises (`.then()` / `.catch()`) and `async/await` (`try` / `catch`).
- Consuming a real REST API (`fetch()`) safely with HTTP status and network error handling while avoiding unnecessary requests.

---

## 2. Concepts Covered

- **Arrow functions** (`=>`)
- **Default parameters**
- **Rest parameters** (`...args`)
- **Spread operator with arrays** (`[...arr]`)
- **Spread operator with objects** (`{ ...obj }`)
- **Array transformation:** `map()`
- **Array filtering:** `filter()`
- **Array aggregation:** `reduce()`
- **Promises:** `new Promise()`, `.then()`, `.catch()`
- **`async` / `await`** with `try` / `catch`
- **Fetch API** (`GET` requests, `response.ok` HTTP checks, network failure handling)

---

## 3. Explanation of the Implemented Functions

The script contains **10 core numbered functions** plus **2 Fetch API functions** (12 total). All functions are also exported via `module.exports` for unit testing and reuse.

| # | Function Name | Concept | What It Does |
| --- | --- | --- | --- |
| 1 | `formatScoreSummary(name, score)` | Arrow function | Formats an intern's score and pass/review status (`>= 75` is `Passed`) using concise arrow syntax and template literals. |
| 2 | `greetIntern(name, program)` | Default parameters | Returns a welcome message and falls back to `"Intern"` and `"Cynaris Full Stack Internship"` when arguments are omitted. |
| 3 | `calculateAverageScore(...scores)` | Rest parameters | Collects any number of numeric arguments into an array, computes their average rounded to 2 decimal places, and returns `0` if called with no arguments. |
| 4 | `mergeCurriculumModules(primary, secondary, bonus)` | Spread with arrays | Merges two module arrays and appends an optional bonus module without mutating either original array. |
| 5 | `updateInternProfile(profile, updates)` | Spread with objects | Returns a new profile object with updated fields and merged `skills` array while leaving the original object unchanged. |
| 6 | `getInternDisplayLabels(interns)` | `map()` | Transforms each intern object into an uppercase display label (same array length, non-mutating). |
| 7 | `getHighPerformingInterns(interns, minScore)` | `filter()` | Returns a new array containing only interns whose score meets or exceeds `minScore` (default `80`). |
| 8 | `summarizeInternPerformance(interns)` | `reduce()` | Reduces the intern list into `{ totalScore, averageScore, countByTrack }` (handles empty arrays safely). |
| 9 | `checkAssignmentStatusPromise(shouldSucceed, delayMs)` | Promises (`.then()` / `.catch()`) | Simulates an async assignment check returning a Promise that resolves with submission info or rejects with an `Error`. |
| 10 | `loadInternProgressAsync(shouldSucceed)` | `async/await` + `try/catch` | Awaits `checkAssignmentStatusPromise()` and returns a structured `{ ok, message, data? }` result, catching errors cleanly. |
| 11 | `fetchUsersWithPromise(url, fetchImpl)` | Fetch API (Promise chaining) | Fetches `https://jsonplaceholder.typicode.com/users`, checks `response.ok`, logs the total count and first 3 users, and catches HTTP/network errors. |
| 12 | `fetchUserWithAsyncAwait(url, fetchImpl)` | Fetch API (`async/await`) | Fetches `https://jsonplaceholder.typicode.com/users/1` (avoiding a duplicate full-list download), checks `response.ok`, logs user details, and handles HTTP/network errors inside `try/catch`. |

---

## 4. Synchronous vs Asynchronous JavaScript

| Aspect | Synchronous JavaScript | Asynchronous JavaScript |
| --- | --- | --- |
| **Execution order** | Line by line; each step waits for the previous step to finish. | Long-running tasks start and finish later without blocking the main thread. |
| **Blocking?** | Yes — slow operations freeze the program until complete. | No — other code continues running while waiting for I/O or timers. |
| **Typical examples** | Math calculations, `map()`, `filter()`, `reduce()`, string formatting. | `fetch()` API calls, `setTimeout()`, reading files, database queries. |
| **Error handling** | Standard `try / catch`. | `.catch()` for Promise chains, or `try / catch` with `async/await`. |

In [js_fundamentals.js](js_fundamentals.js), Functions **1–8** are synchronous, while Functions **9–12** are asynchronous.

---

## 5. Promise vs `async/await`

`async/await` is built on top of Promises — it is cleaner syntax for writing asynchronous code rather than a separate mechanism.

| Feature | Promises (`.then()` / `.catch()`) | `async/await` (`try / catch`) |
| --- | --- | --- |
| **Readability** | Can become nested/long with multi-step `.then()` chains. | Reads top-to-bottom like synchronous code. |
| **Error handling** | Single `.catch()` at the end of a chain. | Standard `try / catch` block (works for both sync and async errors). |
| **Debugging** | Stack traces can be slightly harder to follow in deep chains. | Cleaner debugging and step-through flow. |
| **When to use** | Simple one-step chains, event-driven flows, or combining utilities like `Promise.all()`. | Most multi-step async workflows and API calls where clarity matters. |

---

## 6. Fetch API Implementation

- **Base API:** `https://jsonplaceholder.typicode.com/users`
- **Avoiding unnecessary API calls:**
  - Function 11 (`fetchUsersWithPromise`) makes **1** request to `https://jsonplaceholder.typicode.com/users` to demonstrate Promise chaining.
  - Function 12 (`fetchUserWithAsyncAwait`) makes **1** request to `https://jsonplaceholder.typicode.com/users/1` to demonstrate `async/await` without downloading the full 10-user array twice.
  - Total live API requests per normal script execution: **2**.
- **Error handling:**
  - **HTTP errors (4xx / 5xx):** Because `fetch()` does *not* reject on HTTP error status codes (like `404 Not Found` or `500 Internal Server Error`), both functions explicitly check `if (!response.ok)` and throw an `Error` containing the status code and status text.
  - **Network errors:** Offline connections, DNS errors, and rejected promises are caught by `.catch()` (Function 11) and `try/catch` (Function 12), returning `null` instead of crashing the script.
  - **Testable design:** Both functions accept an optional `fetchImpl` parameter (defaulting to `globalThis.fetch`) so HTTP 404/500 and network failure paths can be verified deterministically without sending bad requests to the live server.

---

## 7. How to Execute the JavaScript File

**Prerequisite:** Node.js **v18 or higher** (for built-in global `fetch`). Verified with Node.js `v20.19.5`.

From the repository root:

```bash
# 1. Check for syntax errors without executing
node --check cynaris-week2-day3/js_fundamentals.js

# 2. Run all 12 demonstrations (requires internet for the 2 JSONPlaceholder calls)
node cynaris-week2-day3/js_fundamentals.js
```

> **Note:** If you run the script without internet access, Functions 1–10 still complete normally and Functions 11–12 cleanly log `[Promise Fetch Error] fetch failed` and `[Async/Await Fetch Error] fetch failed`.

---

## 8. Expected Output

Actual output captured from running `node cynaris-week2-day3/js_fundamentals.js` on Node.js `v20.19.5` (timestamps will differ on each run):

```text
Cynaris Internship — Week 2, Day 3: JavaScript Fundamentals
Node.js runtime: v20.19.5

================================================================
1. Arrow Functions
================================================================
  Diya: 92/100 (Passed)
  Rohan: 65/100 (Needs Review)

================================================================
2. Default Parameters
================================================================
  Welcome, Intern! You are enrolled in the Cynaris Full Stack Internship.
  Welcome, Jerusha! You are enrolled in the Cynaris Full Stack Internship.
  Welcome, Jerusha! You are enrolled in the Web Engineering Track.

================================================================
3. Rest Parameters
================================================================
  Average of (84, 92, 88): 88
  Average of (70, 80, 90, 100): 85
  Average with no args: 0

================================================================
4. Spread Operator with Arrays
================================================================
  Original frontend: [ 'HTML5', 'CSS3', 'JavaScript ES6+' ]
  Original backend:  [ 'Node.js', 'Express', 'PostgreSQL' ]
  Merged curriculum: [
  'HTML5',
  'CSS3',
  'JavaScript ES6+',
  'Node.js',
  'Express',
  'PostgreSQL',
  'Git & GitHub Workflow'
]

================================================================
5. Spread Operator with Objects
================================================================
  Original profile: {
  name: 'Jerusha Pamella Felix',
  role: 'Full Stack Development Intern',
  week: 2,
  day: 3
}
  Updated profile:  {
  name: 'Jerusha Pamella Felix',
  role: 'Full Stack Development Intern',
  week: 2,
  day: 3,
  topic: 'JavaScript Fundamentals & Fetch API',
  skills: [ 'ES6+', 'Promises', 'async/await' ]
}

================================================================
6. Array Method: map()
================================================================
  - AARAV — Frontend (84%)
  - DIYA — Full Stack (92%)
  - KARTHIK — Backend (71%)
  - MEERA — Frontend (88%)
  - ROHAN — Full Stack (65%)

================================================================
7. Array Method: filter()
================================================================
  Interns scoring >= 80: [
  { name: 'Aarav', track: 'Frontend', score: 84 },
  { name: 'Diya', track: 'Full Stack', score: 92 },
  { name: 'Meera', track: 'Frontend', score: 88 }
]

================================================================
8. Array Method: reduce()
================================================================
  Summary: {
  totalScore: 400,
  averageScore: 80,
  countByTrack: { Frontend: 2, 'Full Stack': 2, Backend: 1 }
}

================================================================
9. Promise-based Operation (.then() / .catch())
================================================================
  [Resolved] {
  task: 'Week 2 Day 3 - JavaScript Fundamentals',
  status: 'Submitted',
  submittedAt: '2026-12-23T08:00:24.587Z'
}
  [Caught Rejection] Assignment server temporarily unavailable (simulated).

================================================================
10. Async/Await with try/catch
================================================================
  [Success] Progress verified: Week 2 Day 3 - JavaScript Fundamentals is Submitted.
  [Handled Error] Failed to verify progress: Assignment server temporarily unavailable (simulated).

================================================================
11. Fetch API — Promise Chaining (.then() / .catch())
================================================================
  Retrieved 10 users from https://jsonplaceholder.typicode.com/users
  Sample users (first 3):
    - #1 Leanne Graham (@Bret) | Sincere@april.biz | Gwenborough
    - #2 Ervin Howell (@Antonette) | Shanna@melissa.tv | Wisokyburgh
    - #3 Clementine Bauch (@Samantha) | Nathan@yesenia.net | McKenziehaven

================================================================
12. Fetch API — Async/Await (try / catch)
================================================================
  Retrieved user from https://jsonplaceholder.typicode.com/users/1:
    - ID: 1
    - Name: Leanne Graham
    - Email: Sincere@april.biz
    - Company: Romaguera-Crona
    - Website: hildegard.org

All demonstrations completed.
```

---

## 9. CIA AI Activities (Independent Research Notes)

> **Transparency Note:** No live CIA platform session was accessed while preparing this document. The sections below are **independent research notes** answering the Week 2, Day 3 CIA study prompts.

### Research Question 1: Explain the JavaScript event loop and asynchronous programming with a clear example.

JavaScript is **single-threaded**, meaning it executes one piece of code at a time on a single **Call Stack**. To handle slow operations (timers, network requests, file I/O) without blocking the UI or server, the runtime coordinates:

1. **Call Stack:** Runs synchronous functions immediately (LIFO order).
2. **Web APIs / Node.js APIs:** Run async work (like `fetch()` and `setTimeout()`) in the background.
3. **Microtask Queue (higher priority):** Holds Promise callbacks (`.then()`, `.catch()`, code after `await`).
4. **Macrotask / Callback Queue:** Holds timer callbacks (`setTimeout`, `setInterval`) and I/O callbacks.
5. **Event Loop:** Continuously checks if the Call Stack is empty; when empty, it flushes **all** Microtasks first, then pulls the next Macrotask.

**Example:**

```javascript
console.log("1. Start");

setTimeout(() => {
  console.log("2. Macrotask (setTimeout 0ms)");
}, 0);

Promise.resolve().then(() => {
  console.log("3. Microtask (Promise.then)");
});

console.log("4. End");

// Output order:
// 1. Start
// 4. End
// 3. Microtask (Promise.then)
// 2. Macrotask (setTimeout 0ms)
```

Even with a `0ms` delay, `setTimeout` runs **after** synchronous code and **after** Promise microtasks.

### Research Question 2: What JavaScript concepts do frontend developer interviews test most frequently?

1. **Scope, Hoisting & Closures:** `var` vs `let` vs `const`, block scope, lexical environment, and practical closure uses (data privacy, memoization, event handlers).
2. **The `this` Keyword:** How `this` behaves in regular functions, arrow functions (lexical `this`), object methods, and `call`/`apply`/`bind`.
3. **Asynchronous JavaScript & Event Loop:** Promises, `async/await`, `Promise.all` / `Promise.allSettled`, microtask vs macrotask order, and `fetch()` error handling (`response.ok`).
4. **Array & Object Manipulation:** `map()`, `filter()`, `reduce()`, destructuring, spread/rest operators, shallow vs deep copy, and immutability (critical for React state).
5. **Equality & Type Coercion:** `===` vs `==`, truthy/falsy values, `null` vs `undefined`.
6. **DOM & Events:** Event bubbling, capturing, event delegation, `preventDefault()`, and debouncing/throttling.
7. **Core ES6+ Modules & Syntax:** `import`/`export`, template literals, optional chaining (`?.`), and nullish coalescing (`??`).

---

## 10. CIA Career Exploration (Independent Research Notes)

> **Transparency Note:** No live CIA Career tab was accessed while preparing this document. The checklist below reflects **independent career research** for entry-level Frontend and Full Stack Developer roles.

### JavaScript Fundamentals
- Variables, data types, operators, strict equality (`===`), and control flow.
- Functions, scope, closures, and error handling (`try / catch`).
- Debugging with browser DevTools and Node.js console tools.
- DOM manipulation, events, and JSON parsing/serialization.

### Frontend Developer Skills
- Semantic HTML5, accessibility (ARIA, keyboard navigation), and responsive CSS3 (Flexbox, Grid, media queries).
- Working with REST APIs via `fetch()`, handling loading/error/empty states.
- Git and GitHub collaboration (feature branches, clean commits, pull requests, code reviews).
- Component-based UI frameworks (e.g., React) built on top of strong vanilla JavaScript fundamentals.

### ES6+ Requirements
- Arrow functions, `let`/`const`, and template literals.
- Destructuring (arrays & objects), default parameters, rest & spread operators.
- Higher-order array methods (`map`, `filter`, `reduce`, `find`, `some`, `every`).
- Promises, `async/await`, ES Modules (`import`/`export`), optional chaining (`?.`), and nullish coalescing (`??`).

---

## 11. Verification Summary

- **Syntax check:** `node --check cynaris-week2-day3/js_fundamentals.js` — **Passed** (exit code `0`).
- **Live execution:** `node cynaris-week2-day3/js_fundamentals.js` — **Passed** (Node.js `v20.19.5`, all 12 sections ran, 2 live JSONPlaceholder requests succeeded).
- **Unit & error-handling assertions:** Verified all 10 core functions (including edge cases and immutability) plus HTTP `404`, HTTP `500`, and network failure handling on both Fetch API functions — **Passed** (`ALL_ASSERTIONS_PASSED`).
