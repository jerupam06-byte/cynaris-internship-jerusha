<?php
/**
 * Cynaris Full Stack Development Internship - Week 3, Day 1
 * File: form_handler.php
 *
 * Purpose:
 *   Handles POST submissions from the registration form in index.php.
 *   Uses server-side validation from validation.php, stores feedback inside
 *   $_SESSION, and follows the Post/Redirect/Get (PRG) pattern to prevent
 *   duplicate form submissions on page refresh.
 */

require_once __DIR__ . '/validation.php';

// Start session so we can store flash messages, validation errors, and results.
startSecureSession();

// Only accept POST requests for form processing.
$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($requestMethod !== 'POST') {
    $_SESSION['flash_type']    = 'info';
    $_SESSION['flash_message'] = 'Please submit the registration form to process your details via POST.';
    header('Location: index.php#register');
    exit;
}

// Validate and sanitize all submitted fields from the $_POST superglobal.
$result = validateRegistrationForm($_POST);

if ($result['is_valid']) {
    // Regenerate session ID on successful form registration for better security.
    session_regenerate_id(true);

    $submittedData = $result['data'];
    $submittedData['age_group']    = getAgeGroup((int) $submittedData['age']);
    $submittedData['summary']      = formatProfileSummary($submittedData);
    $submittedData['submitted_at'] = date('F j, Y \a\t g:i A');

    // Track session-level statistics across requests.
    $previousCount = isset($_SESSION['submission_count']) ? (int) $_SESSION['submission_count'] : 0;
    $_SESSION['submission_count']     = $previousCount + 1;
    $_SESSION['last_registered_name'] = $submittedData['full_name'];
    $_SESSION['session_greeting']     = 'Welcome aboard, ' . $submittedData['full_name'] . '! Your registration passed server-side validation.';

    // Store one-time flash feedback and validated result data.
    $_SESSION['submitted_data'] = $submittedData;
    $_SESSION['flash_type']     = 'success';
    $_SESSION['flash_message']  = 'Registration successful! All fields passed server-side validation and were safely escaped for display.';

    // Clear any previous errors or sticky values.
    unset($_SESSION['form_errors'], $_SESSION['old_input']);

    header('Location: index.php?status=success#result');
    exit;
}

// Validation failed: store errors and trimmed inputs so the user can fix them.
$errorCount = count($result['errors']);
$errorWord  = $errorCount === 1 ? 'error' : 'errors';

$_SESSION['form_errors']   = $result['errors'];
$_SESSION['old_input']     = $result['old_input'];
$_SESSION['flash_type']    = 'error';
$_SESSION['flash_message'] = "Submission could not be completed. Please fix {$errorCount} validation {$errorWord} below.";

unset($_SESSION['submitted_data']);

header('Location: index.php?status=error#register');
exit;
