/**
 * Cynaris Internship – Week 2, Day 3: JavaScript Fundamentals
 * Author: Jerusha Pamella Felix
 * Role: Full Stack Development Intern
 *
 * Demonstrates core ES6+ concepts, array higher-order methods,
 * asynchronous JavaScript (Promises and async/await), and the Fetch API.
 *
 * Run with Node.js (v18+ required for built-in fetch):
 *   node cynaris-week2-day3/js_fundamentals.js
 */

"use strict";

// ---------------------------------------------------------------------------
// Sample Data (used across the practical demonstrations)
// ---------------------------------------------------------------------------

const internScores = [
  { name: "Aarav", track: "Frontend", score: 84 },
  { name: "Diya", track: "Full Stack", score: 92 },
  { name: "Karthik", track: "Backend", score: 71 },
  { name: "Meera", track: "Frontend", score: 88 },
  { name: "Rohan", track: "Full Stack", score: 65 },
];

const frontendModules = ["HTML5", "CSS3", "JavaScript ES6+"];
const backendModules = ["Node.js", "Express", "PostgreSQL"];

const baseInternProfile = {
  name: "Jerusha Pamella Felix",
  role: "Full Stack Development Intern",
  week: 2,
  day: 3,
};

const USERS_API_URL = "https://jsonplaceholder.typicode.com/users";
const SINGLE_USER_API_URL = "https://jsonplaceholder.typicode.com/users/1";

// ===========================================================================
// 1. Arrow Functions
// ===========================================================================
/**
 * Formats an intern's score into a concise readable status message.
 * Arrow functions provide shorter syntax and lexical `this` binding.
 *
 * @param {string} name - Intern name
 * @param {number} score - Assessment score out of 100
 * @returns {string} Formatted score summary
 */
const formatScoreSummary = (name, score) => {
  const status = score >= 75 ? "Passed" : "Needs Review";
  return `${name}: ${score}/100 (${status})`;
};

// ===========================================================================
// 2. Default Parameters
// ===========================================================================
/**
 * Creates a welcome message using default values when arguments are omitted.
 *
 * @param {string} [name="Intern"] - Recipient name
 * @param {string} [program="Cynaris Full Stack Internship"] - Program title
 * @returns {string} Greeting message
 */
const greetIntern = (name = "Intern", program = "Cynaris Full Stack Internship") => {
  return `Welcome, ${name}! You are enrolled in the ${program}.`;
};

// ===========================================================================
// 3. Rest Parameters
// ===========================================================================
/**
 * Calculates the average of any number of numeric scores.
 * The rest parameter (`...scores`) gathers all arguments into a real array.
 *
 * @param {...number} scores - One or more scores
 * @returns {number} Average rounded to two decimal places (0 if no scores)
 */
const calculateAverageScore = (...scores) => {
  if (scores.length === 0) {
    return 0;
  }

  const total = scores.reduce((sum, value) => sum + value, 0);
  return Number((total / scores.length).toFixed(2));
};

// ===========================================================================
// 4. Spread Operator with Arrays
// ===========================================================================
/**
 * Combines two module lists and appends optional bonus modules
 * without mutating the original arrays.
 *
 * @param {string[]} primaryModules - First list of modules
 * @param {string[]} secondaryModules - Second list of modules
 * @param {string} [bonusModule="Git & GitHub Workflow"] - Extra module to append
 * @returns {string[]} New combined array of modules
 */
const mergeCurriculumModules = (
  primaryModules,
  secondaryModules,
  bonusModule = "Git & GitHub Workflow"
) => {
  return [...primaryModules, ...secondaryModules, bonusModule];
};

// ===========================================================================
// 5. Spread Operator with Objects
// ===========================================================================
/**
 * Returns a new intern profile object with updated fields,
 * leaving the original profile object unchanged (immutable update).
 *
 * @param {Object} profile - Existing intern profile object
 * @param {Object} updates - Properties to add or override
 * @returns {Object} New merged profile object
 */
const updateInternProfile = (profile, updates) => {
  return {
    ...profile,
    ...updates,
    skills: [...(profile.skills || []), ...(updates.skills || [])],
  };
};

// ===========================================================================
// 6. Array Method: map()
// ===========================================================================
/**
 * Transforms an array of intern records into uppercase display labels.
 * `map()` always returns a new array of the same length.
 *
 * @param {Array<{name: string, track: string, score: number}>} interns
 * @returns {string[]} Array of formatted labels
 */
const getInternDisplayLabels = (interns) => {
  return interns.map(
    ({ name, track, score }) => `${name.toUpperCase()} — ${track} (${score}%)`
  );
};

// ===========================================================================
// 7. Array Method: filter()
// ===========================================================================
/**
 * Filters interns who scored at or above the given threshold.
 * `filter()` returns a new array containing only matching elements.
 *
 * @param {Array<{name: string, track: string, score: number}>} interns
 * @param {number} [minScore=80] - Minimum qualifying score
 * @returns {Array<{name: string, track: string, score: number}>} Qualifying interns
 */
const getHighPerformingInterns = (interns, minScore = 80) => {
  return interns.filter((intern) => intern.score >= minScore);
};

// ===========================================================================
// 8. Array Method: reduce()
// ===========================================================================
/**
 * Aggregates intern records into total score, average score,
 * and count of interns per track using `reduce()`.
 *
 * @param {Array<{name: string, track: string, score: number}>} interns
 * @returns {{totalScore: number, averageScore: number, countByTrack: Object}}
 */
const summarizeInternPerformance = (interns) => {
  if (interns.length === 0) {
    return { totalScore: 0, averageScore: 0, countByTrack: {} };
  }

  const totalScore = interns.reduce((sum, intern) => sum + intern.score, 0);

  const countByTrack = interns.reduce((counts, { track }) => {
    counts[track] = (counts[track] || 0) + 1;
    return counts;
  }, {});

  return {
    totalScore,
    averageScore: Number((totalScore / interns.length).toFixed(2)),
    countByTrack,
  };
};

// ===========================================================================
// 9. Promise-based Asynchronous Operation (.then() and .catch())
// ===========================================================================
/**
 * Simulates checking an intern's assignment submission status asynchronously.
 * Demonstrates creating a Promise and consuming it with `.then()` and `.catch()`.
 *
 * @param {boolean} shouldSucceed - Controls whether the Promise resolves or rejects
 * @param {number} [delayMs=150] - Simulated network delay in milliseconds
 * @returns {Promise<{task: string, status: string, submittedAt: string}>}
 */
const checkAssignmentStatusPromise = (shouldSucceed = true, delayMs = 150) => {
  return new Promise((resolve, reject) => {
    setTimeout(() => {
      if (shouldSucceed) {
        resolve({
          task: "Week 2 Day 3 - JavaScript Fundamentals",
          status: "Submitted",
          submittedAt: new Date().toISOString(),
        });
      } else {
        reject(new Error("Assignment server temporarily unavailable (simulated)."));
      }
    }, delayMs);
  });
};

// ===========================================================================
// 10. Async/Await with try/catch Error Handling
// ===========================================================================
/**
 * Consumes an asynchronous certificate/progress check using async/await.
 * Errors are handled cleanly using a standard `try / catch` block.
 *
 * @param {boolean} [shouldSucceed=true] - Controls simulated outcome
 * @returns {Promise<{ok: boolean, message: string, data?: Object}>}
 */
const loadInternProgressAsync = async (shouldSucceed = true) => {
  try {
    const status = await checkAssignmentStatusPromise(shouldSucceed, 150);
    return {
      ok: true,
      message: `Progress verified: ${status.task} is ${status.status}.`,
      data: status,
    };
  } catch (error) {
    return {
      ok: false,
      message: `Failed to verify progress: ${error.message}`,
    };
  }
};

// ===========================================================================
// 11. Fetch API with Promise Chaining (.then() / .catch())
// ===========================================================================
/**
 * Fetches users from JSONPlaceholder using Promise chaining.
 * Handles both HTTP error responses (e.g., 404, 500) and network errors.
 * Note: `fetch()` only rejects on network failures, NOT on HTTP 4xx/5xx errors,
 * so checking `response.ok` is required.
 *
 * @param {string} [url=USERS_API_URL] - Endpoint URL to fetch
 * @param {typeof fetch} [fetchImpl=globalThis.fetch] - Fetch implementation (injectable for testing)
 * @returns {Promise<Array<Object>|null>} Parsed user list, or null on error
 */
const fetchUsersWithPromise = (
  url = USERS_API_URL,
  fetchImpl = globalThis.fetch
) => {
  return fetchImpl(url)
    .then((response) => {
      if (!response.ok) {
        throw new Error(`HTTP error ${response.status}: ${response.statusText}`);
      }
      return response.json();
    })
    .then((users) => {
      console.log(`  Retrieved ${users.length} users from ${url}`);
      console.log("  Sample users (first 3):");
      users.slice(0, 3).forEach((user) => {
        console.log(
          `    - #${user.id} ${user.name} (@${user.username}) | ${user.email} | ${user.address?.city}`
        );
      });
      return users;
    })
    .catch((error) => {
      console.error(`  [Promise Fetch Error] ${error.message}`);
      return null;
    });
};

// ===========================================================================
// 12. Fetch API with async/await and try/catch
// ===========================================================================
/**
 * Fetches a single user from JSONPlaceholder using async/await.
 * Uses a single-user endpoint (`/users/1`) to avoid downloading the full user
 * list a second time while still demonstrating async/await with `fetch()`.
 *
 * @param {string} [url=SINGLE_USER_API_URL] - Endpoint URL to fetch
 * @param {typeof fetch} [fetchImpl=globalThis.fetch] - Fetch implementation (injectable for testing)
 * @returns {Promise<Object|null>} Parsed user object, or null on error
 */
const fetchUserWithAsyncAwait = async (
  url = SINGLE_USER_API_URL,
  fetchImpl = globalThis.fetch
) => {
  try {
    const response = await fetchImpl(url);

    if (!response.ok) {
      throw new Error(`HTTP error ${response.status}: ${response.statusText}`);
    }

    const user = await response.json();
    console.log(`  Retrieved user from ${url}:`);
    console.log(`    - ID: ${user.id}`);
    console.log(`    - Name: ${user.name}`);
    console.log(`    - Email: ${user.email}`);
    console.log(`    - Company: ${user.company?.name}`);
    console.log(`    - Website: ${user.website}`);
    return user;
  } catch (error) {
    console.error(`  [Async/Await Fetch Error] ${error.message}`);
    return null;
  }
};

// ===========================================================================
// Main Demo Runner
// ===========================================================================
const printHeading = (title) => {
  console.log(`\n${"=".repeat(64)}`);
  console.log(title);
  console.log("=".repeat(64));
};

const runDemo = async () => {
  console.log("Cynaris Internship — Week 2, Day 3: JavaScript Fundamentals");
  console.log(`Node.js runtime: ${process.version}`);

  // 1. Arrow Functions
  printHeading("1. Arrow Functions");
  console.log(" ", formatScoreSummary("Diya", 92));
  console.log(" ", formatScoreSummary("Rohan", 65));

  // 2. Default Parameters
  printHeading("2. Default Parameters");
  console.log(" ", greetIntern());
  console.log(" ", greetIntern("Jerusha"));
  console.log(" ", greetIntern("Jerusha", "Web Engineering Track"));

  // 3. Rest Parameters
  printHeading("3. Rest Parameters");
  console.log("  Average of (84, 92, 88):", calculateAverageScore(84, 92, 88));
  console.log("  Average of (70, 80, 90, 100):", calculateAverageScore(70, 80, 90, 100));
  console.log("  Average with no args:", calculateAverageScore());

  // 4. Spread Operator with Arrays
  printHeading("4. Spread Operator with Arrays");
  const fullCurriculum = mergeCurriculumModules(frontendModules, backendModules);
  console.log("  Original frontend:", frontendModules);
  console.log("  Original backend: ", backendModules);
  console.log("  Merged curriculum:", fullCurriculum);

  // 5. Spread Operator with Objects
  printHeading("5. Spread Operator with Objects");
  const updatedProfile = updateInternProfile(baseInternProfile, {
    topic: "JavaScript Fundamentals & Fetch API",
    skills: ["ES6+", "Promises", "async/await"],
  });
  console.log("  Original profile:", baseInternProfile);
  console.log("  Updated profile: ", updatedProfile);

  // 6. Array Method: map()
  printHeading("6. Array Method: map()");
  const displayLabels = getInternDisplayLabels(internScores);
  displayLabels.forEach((label) => console.log("  -", label));

  // 7. Array Method: filter()
  printHeading("7. Array Method: filter()");
  const highPerformers = getHighPerformingInterns(internScores, 80);
  console.log("  Interns scoring >= 80:", highPerformers);

  // 8. Array Method: reduce()
  printHeading("8. Array Method: reduce()");
  const summary = summarizeInternPerformance(internScores);
  console.log("  Summary:", summary);

  // 9. Promise-based Async Operation (.then() / .catch())
  printHeading("9. Promise-based Operation (.then() / .catch())");
  await checkAssignmentStatusPromise(true, 100)
    .then((result) => {
      console.log("  [Resolved]", result);
    })
    .catch((error) => {
      console.error("  [Rejected]", error.message);
    });

  await checkAssignmentStatusPromise(false, 100)
    .then((result) => {
      console.log("  [Resolved]", result);
    })
    .catch((error) => {
      console.log("  [Caught Rejection]", error.message);
    });

  // 10. Async/Await with try/catch
  printHeading("10. Async/Await with try/catch");
  const successProgress = await loadInternProgressAsync(true);
  console.log("  [Success]", successProgress.message);

  const failedProgress = await loadInternProgressAsync(false);
  console.log("  [Handled Error]", failedProgress.message);

  // 11. Fetch API (Promise chaining) — live call #1
  printHeading("11. Fetch API — Promise Chaining (.then() / .catch())");
  await fetchUsersWithPromise(USERS_API_URL);

  // 12. Fetch API (async/await) — live call #2 (single user to avoid duplicate list fetch)
  printHeading("12. Fetch API — Async/Await (try / catch)");
  await fetchUserWithAsyncAwait(SINGLE_USER_API_URL);

  console.log("\nAll demonstrations completed.");
};

// Export functions for unit testing or reuse in other modules
if (typeof module !== "undefined" && module.exports) {
  module.exports = {
    USERS_API_URL,
    SINGLE_USER_API_URL,
    internScores,
    frontendModules,
    backendModules,
    baseInternProfile,
    formatScoreSummary,
    greetIntern,
    calculateAverageScore,
    mergeCurriculumModules,
    updateInternProfile,
    getInternDisplayLabels,
    getHighPerformingInterns,
    summarizeInternPerformance,
    checkAssignmentStatusPromise,
    loadInternProgressAsync,
    fetchUsersWithPromise,
    fetchUserWithAsyncAwait,
  };
}

// Run demo only when executed directly (`node cynaris-week2-day3/js_fundamentals.js`)
if (require.main === module) {
  runDemo();
}
