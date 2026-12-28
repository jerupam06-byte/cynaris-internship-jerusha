<?php
/**
 * Cynaris Full Stack Development Internship - Week 3, Day 1
 * File: index.php
 *
 * Purpose:
 *   Main entry point combining:
 *   1. Interactive PHP Fundamentals showcase (variables, types, arrays, loops,
 *      conditions, and user-defined functions).
 *   2. Superglobals demonstration ($_GET, $_POST, and $_SESSION).
 *   3. Responsive User Registration Form posting to form_handler.php with full
 *      server-side validation and XSS-safe output rendering.
 */

require_once __DIR__ . '/validation.php';

// Initialize secure session for flash messages and visit tracking.
startSecureSession();

// -----------------------------------------------------------------------------
// 1. $_SESSION Demonstration
// -----------------------------------------------------------------------------
$_SESSION['visit_count'] = isset($_SESSION['visit_count'])
    ? (int) $_SESSION['visit_count'] + 1
    : 1;

if (!isset($_SESSION['session_greeting'])) {
    $_SESSION['session_greeting'] = 'Session started! Messages and form feedback persist safely across page loads using $_SESSION.';
}

$visitCount         = (int) $_SESSION['visit_count'];
$submissionCount    = isset($_SESSION['submission_count']) ? (int) $_SESSION['submission_count'] : 0;
$lastRegisteredName = $_SESSION['last_registered_name'] ?? '';
$sessionGreeting    = $_SESSION['session_greeting'];

// Retrieve one-time flash data from form_handler.php (PRG pattern), then clear it.
$flashMessage  = $_SESSION['flash_message'] ?? '';
$flashType     = $_SESSION['flash_type'] ?? 'info';
$formErrors    = is_array($_SESSION['form_errors'] ?? null) ? $_SESSION['form_errors'] : [];
$oldInput      = is_array($_SESSION['old_input'] ?? null) ? $_SESSION['old_input'] : [];
$submittedData = is_array($_SESSION['submitted_data'] ?? null) ? $_SESSION['submitted_data'] : null;

unset(
    $_SESSION['flash_message'],
    $_SESSION['flash_type'],
    $_SESSION['form_errors'],
    $_SESSION['old_input'],
    $_SESSION['submitted_data']
);

// -----------------------------------------------------------------------------
// 2. $_GET Demonstration
// -----------------------------------------------------------------------------
$rawTopic      = cleanInput($_GET['topic'] ?? 'all');
$selectedTopic = array_key_exists($rawTopic, ALLOWED_TOPICS) ? $rawTopic : 'all';

$learnerParam  = normalizeWhitespace(cleanInput($_GET['learner'] ?? ''));
$statusParam   = cleanInput($_GET['status'] ?? '');
$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// -----------------------------------------------------------------------------
// 3. PHP Fundamentals Data Examples
// -----------------------------------------------------------------------------

// Variables and data types (string, integer, float, boolean, array, null).
$internName     = 'Jerusha';
$internshipWeek = 3;
$progressScore  = 92.5;
$isPhpActive    = true;
$coreTopics     = ['Variables', 'Arrays', 'Loops', 'Conditions', 'Functions', 'Superglobals'];
$databaseNotes  = null;

$dataTypeExamples = [
    ['name' => '$internName',     'value' => $internName,                 'type' => gettype($internName)],
    ['name' => '$internshipWeek', 'value' => $internshipWeek,             'type' => gettype($internshipWeek)],
    ['name' => '$progressScore',  'value' => $progressScore,              'type' => gettype($progressScore)],
    ['name' => '$isPhpActive',    'value' => $isPhpActive ? 'true' : 'false', 'type' => gettype($isPhpActive)],
    ['name' => '$coreTopics',     'value' => count($coreTopics) . ' items', 'type' => gettype($coreTopics)],
    ['name' => '$databaseNotes',  'value' => 'NULL',                      'type' => gettype($databaseNotes)],
];

// Associative array representing intern metadata.
$internProfile = [
    'Program' => 'Cynaris Full Stack Development Internship',
    'Module'  => 'Week 3, Day 1 - PHP Fundamentals',
    'Focus'   => 'Form Handling, Validation & Security',
    'Runtime' => 'PHP ' . PHP_VERSION,
];

// Multidimensional array listing the Week 3 learning modules.
$learningModules = [
    ['title' => 'Syntax & Types',    'level' => 'Beginner',     'done' => true],
    ['title' => 'Arrays & Loops',    'level' => 'Beginner',     'done' => true],
    ['title' => 'Form Processing',   'level' => 'Intermediate', 'done' => true],
    ['title' => 'XSS & Validation',  'level' => 'Essential',    'done' => true],
];

// Condition demonstration using a user-defined function.
$progressStatus = calculateProgressLevel((int) round($progressScore));

// Helper for highlighting a fundamentals card based on $_GET['topic'].
function cardClass(string $topicKey, string $selectedTopic): string
{
    if ($selectedTopic === 'all') {
        return 'concept-card';
    }

    return $selectedTopic === $topicKey
        ? 'concept-card is-highlighted'
        : 'concept-card is-dimmed';
}

// Helper for reading sticky form input values safely.
function oldValue(array $oldInput, string $field): string
{
    return escapeOutput($oldInput[$field] ?? '');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Fundamentals &amp; Registration System | Cynaris Internship</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <div>
                <p class="eyebrow">Cynaris Full Stack Development Internship &middot; Week 3, Day 1</p>
                <h1>PHP Form Handling &amp; Validation System</h1>
                <p class="hero-subtitle">
                    A hands-on PHP mini-project demonstrating core language fundamentals, superglobals
                    (<code>$_GET</code>, <code>$_POST</code>, <code>$_SESSION</code>), server-side validation,
                    and XSS-safe output escaping.
                </p>
            </div>
            <nav class="quick-nav" aria-label="Page sections">
                <a href="#register" class="btn btn-primary">Registration Form</a>
                <a href="#fundamentals" class="btn btn-ghost">PHP Fundamentals</a>
                <a href="#superglobals" class="btn btn-ghost">Superglobals</a>
            </nav>
        </div>
    </header>

    <main class="container page-content">
        <!-- Session Status & Flash Banner -->
        <section class="status-strip" aria-label="Session status">
            <div class="status-item">
                <span class="status-label">Session Message</span>
                <p class="status-value"><?= escapeOutput($sessionGreeting); ?></p>
            </div>
            <div class="status-metrics">
                <div class="metric-pill">
                    <span class="metric-num"><?= escapeOutput($visitCount); ?></span>
                    <span class="metric-label">Page Views</span>
                </div>
                <div class="metric-pill">
                    <span class="metric-num"><?= escapeOutput($submissionCount); ?></span>
                    <span class="metric-label">Valid Forms</span>
                </div>
            </div>
        </section>

        <?php if ($flashMessage !== ''): ?>
            <div class="alert alert-<?= escapeOutput($flashType); ?>" role="alert">
                <strong>
                    <?php
                    if ($flashType === 'success') {
                        echo 'Success:';
                    } elseif ($flashType === 'error') {
                        echo 'Validation Failed:';
                    } else {
                        echo 'Notice:';
                    }
                    ?>
                </strong>
                <span><?= escapeOutput($flashMessage); ?></span>
            </div>
        <?php endif; ?>

        <!-- Dynamic $_GET Greeting Banner -->
        <?php if ($learnerParam !== ''): ?>
            <div class="alert alert-info" role="status">
                <strong><code>$_GET['learner']</code> received:</strong>
                <span>Hello, <?= escapeOutput($learnerParam); ?>! This query value was trimmed and escaped with <code>htmlspecialchars()</code>.</span>
            </div>
        <?php endif; ?>

        <!-- Submitted Result Card (Displayed after successful POST + PRG redirect) -->
        <?php if ($submittedData !== null): ?>
            <section id="result" class="card result-card" aria-labelledby="result-heading">
                <div class="result-header">
                    <div class="result-badge" aria-hidden="true">&#10003;</div>
                    <div>
                        <p class="card-kicker">Validated Submission via $_POST &amp; $_SESSION</p>
                        <h2 id="result-heading">Registration Confirmed</h2>
                        <p class="muted">Submitted on <?= escapeOutput($submittedData['submitted_at']); ?></p>
                    </div>
                </div>

                <p class="result-summary"><?= escapeOutput($submittedData['summary']); ?></p>

                <dl class="result-grid">
                    <div class="result-field">
                        <dt>Full Name</dt>
                        <dd><?= escapeOutput($submittedData['full_name']); ?></dd>
                    </div>
                    <div class="result-field">
                        <dt>Email Address</dt>
                        <dd><?= escapeOutput($submittedData['email']); ?></dd>
                    </div>
                    <div class="result-field">
                        <dt>Phone Number</dt>
                        <dd><?= escapeOutput($submittedData['phone']); ?></dd>
                    </div>
                    <div class="result-field">
                        <dt>Age &amp; Category</dt>
                        <dd>
                            <?= escapeOutput($submittedData['age']); ?> years
                            <span class="tag tag-success"><?= escapeOutput($submittedData['age_group']); ?></span>
                        </dd>
                    </div>
                    <div class="result-field">
                        <dt>Gender</dt>
                        <dd><?= escapeOutput($submittedData['gender']); ?></dd>
                    </div>
                    <div class="result-field">
                        <dt>City</dt>
                        <dd><?= escapeOutput($submittedData['city']); ?></dd>
                    </div>
                </dl>

                <div class="result-actions">
                    <a href="index.php#register" class="btn btn-secondary">Submit Another Registration</a>
                </div>
            </section>
        <?php endif; ?>

        <!-- User Registration Form Section -->
        <section id="register" class="card form-section" aria-labelledby="form-heading">
            <div class="section-head">
                <div>
                    <p class="card-kicker">POST Form &middot; Server-Side Validation</p>
                    <h2 id="form-heading">User Registration Form</h2>
                    <p class="muted">
                        Fill in all six fields below. Browser validation improves convenience, while
                        <code>form_handler.php</code> and <code>validation.php</code> enforce authoritative server-side checks.
                    </p>
                </div>
            </div>

            <?php if (!empty($formErrors)): ?>
                <div class="error-summary" role="alert" aria-labelledby="error-summary-title">
                    <h3 id="error-summary-title">Please review the following errors:</h3>
                    <ul>
                        <?php foreach ($formErrors as $field => $message): ?>
                            <li>
                                <a href="#<?= escapeOutput($field); ?>"><?= escapeOutput($message); ?></a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="form_handler.php" method="POST" class="registration-form">
                <div class="form-grid">
                    <!-- Full Name -->
                    <div class="form-group">
                        <label for="full_name">Full Name <span class="required-mark" aria-hidden="true">*</span></label>
                        <input
                            type="text"
                            id="full_name"
                            name="full_name"
                            value="<?= oldValue($oldInput, 'full_name'); ?>"
                            placeholder="e.g., Jerusha Pamella Felix"
                            autocomplete="name"
                            maxlength="100"
                            required
                            class="<?= isset($formErrors['full_name']) ? 'input-error' : ''; ?>"
                            <?= isset($formErrors['full_name']) ? 'aria-invalid="true" aria-describedby="full_name_error"' : ''; ?>
                        >
                        <?php if (isset($formErrors['full_name'])): ?>
                            <p id="full_name_error" class="field-error"><?= escapeOutput($formErrors['full_name']); ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Email Address -->
                    <div class="form-group">
                        <label for="email">Email Address <span class="required-mark" aria-hidden="true">*</span></label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="<?= oldValue($oldInput, 'email'); ?>"
                            placeholder="e.g., jerusha@example.com"
                            autocomplete="email"
                            maxlength="254"
                            required
                            class="<?= isset($formErrors['email']) ? 'input-error' : ''; ?>"
                            <?= isset($formErrors['email']) ? 'aria-invalid="true" aria-describedby="email_error"' : ''; ?>
                        >
                        <?php if (isset($formErrors['email'])): ?>
                            <p id="email_error" class="field-error"><?= escapeOutput($formErrors['email']); ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Phone Number -->
                    <div class="form-group">
                        <label for="phone">Phone Number <span class="required-mark" aria-hidden="true">*</span></label>
                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            value="<?= oldValue($oldInput, 'phone'); ?>"
                            placeholder="e.g., +91 98765 43210"
                            autocomplete="tel"
                            maxlength="20"
                            required
                            class="<?= isset($formErrors['phone']) ? 'input-error' : ''; ?>"
                            aria-describedby="<?= isset($formErrors['phone']) ? 'phone_error phone_hint' : 'phone_hint'; ?>"
                            <?= isset($formErrors['phone']) ? 'aria-invalid="true"' : ''; ?>
                        >
                        <p id="phone_hint" class="field-hint">Include 10&ndash;15 digits (optional +, spaces, or hyphens).</p>
                        <?php if (isset($formErrors['phone'])): ?>
                            <p id="phone_error" class="field-error"><?= escapeOutput($formErrors['phone']); ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Age -->
                    <div class="form-group">
                        <label for="age">Age <span class="required-mark" aria-hidden="true">*</span></label>
                        <input
                            type="number"
                            id="age"
                            name="age"
                            value="<?= oldValue($oldInput, 'age'); ?>"
                            placeholder="e.g., 21"
                            min="13"
                            max="120"
                            step="1"
                            required
                            class="<?= isset($formErrors['age']) ? 'input-error' : ''; ?>"
                            aria-describedby="<?= isset($formErrors['age']) ? 'age_error age_hint' : 'age_hint'; ?>"
                            <?= isset($formErrors['age']) ? 'aria-invalid="true"' : ''; ?>
                        >
                        <p id="age_hint" class="field-hint">Whole number between 13 and 120.</p>
                        <?php if (isset($formErrors['age'])): ?>
                            <p id="age_error" class="field-error"><?= escapeOutput($formErrors['age']); ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Gender -->
                    <div class="form-group">
                        <label for="gender">Gender <span class="required-mark" aria-hidden="true">*</span></label>
                        <select
                            id="gender"
                            name="gender"
                            required
                            class="<?= isset($formErrors['gender']) ? 'input-error' : ''; ?>"
                            <?= isset($formErrors['gender']) ? 'aria-invalid="true" aria-describedby="gender_error"' : ''; ?>
                        >
                            <option value="">-- Select Gender --</option>
                            <?php foreach (ALLOWED_GENDERS as $genderOption): ?>
                                <option
                                    value="<?= escapeOutput($genderOption); ?>"
                                    <?= (($oldInput['gender'] ?? '') === $genderOption) ? 'selected' : ''; ?>
                                >
                                    <?= escapeOutput($genderOption); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($formErrors['gender'])): ?>
                            <p id="gender_error" class="field-error"><?= escapeOutput($formErrors['gender']); ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- City -->
                    <div class="form-group">
                        <label for="city">City <span class="required-mark" aria-hidden="true">*</span></label>
                        <input
                            type="text"
                            id="city"
                            name="city"
                            value="<?= oldValue($oldInput, 'city'); ?>"
                            placeholder="e.g., Chennai"
                            autocomplete="address-level2"
                            maxlength="80"
                            required
                            class="<?= isset($formErrors['city']) ? 'input-error' : ''; ?>"
                            <?= isset($formErrors['city']) ? 'aria-invalid="true" aria-describedby="city_error"' : ''; ?>
                        >
                        <?php if (isset($formErrors['city'])): ?>
                            <p id="city_error" class="field-error"><?= escapeOutput($formErrors['city']); ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary btn-lg">Register Now</button>
                    <a href="index.php#register" class="btn btn-secondary">Clear Form</a>
                </div>
            </form>
        </section>

        <!-- PHP Superglobals Demonstration -->
        <section id="superglobals" class="card" aria-labelledby="superglobals-heading">
            <div class="section-head">
                <div>
                    <p class="card-kicker">State &amp; Request Handling</p>
                    <h2 id="superglobals-heading">PHP Superglobals in Action</h2>
                    <p class="muted">Live examples showing how <code>$_GET</code>, <code>$_POST</code>, and <code>$_SESSION</code> work together.</p>
                </div>
            </div>

            <div class="superglobals-grid">
                <article class="mini-card">
                    <h3><code>$_GET</code> &mdash; Query Parameters</h3>
                    <p class="muted">Click a sample URL to filter and highlight a PHP concept below:</p>
                    <div class="pill-links">
                        <?php foreach (ALLOWED_TOPICS as $key => $label): ?>
                            <a
                                href="index.php?topic=<?= escapeOutput($key); ?>#fundamentals"
                                class="pill-link <?= $selectedTopic === $key ? 'is-active' : ''; ?>"
                            >
                                <?= escapeOutput($label); ?>
                            </a>
                        <?php endforeach; ?>
                        <a href="index.php?learner=Jerusha&amp;topic=functions#superglobals" class="pill-link">
                            ?learner=Jerusha
                        </a>
                    </div>
                    <p class="code-note">
                        Active <code>$_GET['topic']</code>: <strong><?= escapeOutput($selectedTopic); ?></strong>
                    </p>
                </article>

                <article class="mini-card">
                    <h3><code>$_POST</code> &mdash; Form Data</h3>
                    <p class="muted">
                        The registration form sends data via HTTP <code>POST</code> to <code>form_handler.php</code>,
                        keeping submitted values out of the URL bar.
                    </p>
                    <ul class="detail-list">
                        <li>Current request method: <strong><?= escapeOutput($requestMethod); ?></strong></li>
                        <li>Last redirect status: <strong><?= escapeOutput($statusParam !== '' ? $statusParam : 'none'); ?></strong></li>
                        <li>Field validation: <strong>Server-side in <code>validation.php</code></strong></li>
                    </ul>
                </article>

                <article class="mini-card">
                    <h3><code>$_SESSION</code> &mdash; Persistent Data</h3>
                    <p class="muted">
                        Stores flash feedback, validation errors, visit counts, and successful registration status across redirects.
                    </p>
                    <ul class="detail-list">
                        <li>Visits this session: <strong><?= escapeOutput($visitCount); ?></strong></li>
                        <li>Valid submissions: <strong><?= escapeOutput($submissionCount); ?></strong></li>
                        <li>Last registered user: <strong><?= escapeOutput($lastRegisteredName !== '' ? $lastRegisteredName : 'None yet'); ?></strong></li>
                    </ul>
                </article>
            </div>
        </section>

        <!-- PHP Fundamentals Showcase -->
        <section id="fundamentals" class="card" aria-labelledby="fundamentals-heading">
            <div class="section-head">
                <div>
                    <p class="card-kicker">Core Language Concepts</p>
                    <h2 id="fundamentals-heading">PHP Fundamentals Showcase</h2>
                    <p class="muted">
                        Every card below is dynamically rendered by real PHP code executing on the server.
                        Current filter: <strong><?= escapeOutput(ALLOWED_TOPICS[$selectedTopic]); ?></strong>.
                    </p>
                </div>
            </div>

            <div class="concepts-grid">
                <!-- Variables & Data Types -->
                <article class="<?= cardClass('variables', $selectedTopic); ?>">
                    <h3>1. Variables &amp; Data Types</h3>
                    <p class="muted">Inspecting PHP scalar and compound types with <code>gettype()</code>:</p>
                    <div class="table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Variable</th>
                                    <th>Value</th>
                                    <th>Type</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($dataTypeExamples as $item): ?>
                                    <tr>
                                        <td><code><?= escapeOutput($item['name']); ?></code></td>
                                        <td><?= escapeOutput($item['value']); ?></td>
                                        <td><span class="tag"><?= escapeOutput($item['type']); ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </article>

                <!-- Arrays -->
                <article class="<?= cardClass('arrays', $selectedTopic); ?>">
                    <h3>2. Arrays (Indexed, Associative &amp; Multidimensional)</h3>
                    <p class="muted">Key-value associative array (<code>$internProfile</code>):</p>
                    <ul class="detail-list">
                        <?php foreach ($internProfile as $label => $value): ?>
                            <li>
                                <span><?= escapeOutput($label); ?>:</span>
                                <strong><?= escapeOutput($value); ?></strong>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <p class="muted small-gap">Indexed array (<code>$coreTopics</code>) rendered via <code>foreach</code>:</p>
                    <div class="tag-row">
                        <?php foreach ($coreTopics as $topic): ?>
                            <span class="tag"><?= escapeOutput($topic); ?></span>
                        <?php endforeach; ?>
                    </div>
                </article>

                <!-- Loops -->
                <article class="<?= cardClass('loops', $selectedTopic); ?>">
                    <h3>3. Loops (<code>for</code>, <code>foreach</code> &amp; <code>while</code>)</h3>

                    <p class="loop-label"><code>for</code> loop &mdash; 5-day Week 3 sprint:</p>
                    <div class="step-row">
                        <?php for ($day = 1; $day <= 5; $day++): ?>
                            <span class="step-chip <?= $day === 1 ? 'is-current' : ''; ?>">
                                Day <?= escapeOutput($day); ?>
                            </span>
                        <?php endfor; ?>
                    </div>

                    <p class="loop-label"><code>foreach</code> loop &mdash; Multidimensional modules:</p>
                    <ul class="detail-list">
                        <?php foreach ($learningModules as $module): ?>
                            <li>
                                <span><?= escapeOutput($module['title']); ?> (<?= escapeOutput($module['level']); ?>)</span>
                                <span class="tag tag-success"><?= $module['done'] ? 'Active' : 'Pending'; ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <p class="loop-label"><code>while</code> loop &mdash; Readiness countdown:</p>
                    <p class="code-note">
                        <?php
                        $step = 1;
                        $checkpoints = [];
                        while ($step <= 4) {
                            $checkpoints[] = 'Step ' . $step . ' (' . ($step * 25) . '%)';
                            $step++;
                        }
                        echo escapeOutput(implode(' → ', $checkpoints));
                        ?>
                    </p>
                </article>

                <!-- Conditions -->
                <article class="<?= cardClass('conditions', $selectedTopic); ?>">
                    <h3>4. Conditions (<code>if</code> / <code>elseif</code> / <code>else</code>)</h3>
                    <p class="muted">
                        Classifying a sample score of <strong><?= escapeOutput($progressScore); ?>%</strong>:
                    </p>
                    <p class="condition-result">
                        Status:
                        <span class="tag tag-<?= escapeOutput($progressStatus['tone']); ?>">
                            <?= escapeOutput($progressStatus['label']); ?>
                        </span>
                    </p>
                    <p class="muted small-gap">
                        Age classification uses the same branching logic via <code>getAgeGroup()</code>:
                    </p>
                    <ul class="detail-list">
                        <li>Age 16 &rarr; <strong><?= escapeOutput(getAgeGroup(16)); ?></strong></li>
                        <li>Age 22 &rarr; <strong><?= escapeOutput(getAgeGroup(22)); ?></strong></li>
                        <li>Age 35 &rarr; <strong><?= escapeOutput(getAgeGroup(35)); ?></strong></li>
                        <li>Age 64 &rarr; <strong><?= escapeOutput(getAgeGroup(64)); ?></strong></li>
                    </ul>
                </article>

                <!-- User-Defined Functions -->
                <article class="<?= cardClass('functions', $selectedTopic); ?>">
                    <h3>5. User-Defined Functions</h3>
                    <p class="muted">Reusable functions organized in <code>validation.php</code>:</p>
                    <ul class="detail-list">
                        <li><code>escapeOutput($value)</code> &mdash; Prevents XSS with <code>htmlspecialchars()</code></li>
                        <li><code>cleanInput($value)</code> &mdash; Trims whitespace &amp; strips control characters</li>
                        <li><code>validateRegistrationForm($_POST)</code> &mdash; Validates all 6 form fields</li>
                        <li><code>getAgeGroup($age)</code> &mdash; Classifies validated age brackets</li>
                        <li><code>formatProfileSummary($data)</code> &mdash; Formats confirmation summary</li>
                    </ul>
                    <p class="code-note">
                        Sample output:
                        <strong>
                            <?= escapeOutput(formatProfileSummary([
                                'full_name' => $internName,
                                'gender'    => 'Female',
                                'age'       => 21,
                                'city'      => 'Chennai',
                            ])); ?>
                        </strong>
                    </p>
                </article>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <p>Cynaris Full Stack Development Internship &middot; Week 3, Day 1: PHP Fundamentals</p>
            <p class="muted">Built with HTML5, CSS3, and native PHP <?= escapeOutput(PHP_VERSION); ?></p>
        </div>
    </footer>
</body>
</html>
