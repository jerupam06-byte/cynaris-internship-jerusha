<?php
/**
 * Cynaris Full Stack Development Internship - Week 3, Day 1
 * File: validation.php
 *
 * Purpose:
 *   Centralizes reusable security helpers, session setup, user-defined utility
 *   functions, and server-side validation rules for the registration form.
 */

// Whitelist of allowed values for the Gender select field.
const ALLOWED_GENDERS = [
    'Male',
    'Female',
    'Non-binary',
    'Prefer not to say',
];

// Whitelist of valid topic filters used by the $_GET demonstration.
const ALLOWED_TOPICS = [
    'all'        => 'All Concepts',
    'variables'  => 'Variables & Types',
    'arrays'     => 'Arrays',
    'loops'      => 'Loops',
    'conditions' => 'Conditions',
    'functions'  => 'Functions',
];

/**
 * Starts a PHP session with secure cookie settings if one is not already active.
 *
 * @return void
 */
function startSecureSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'secure'   => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        session_start();
    }
}

/**
 * Escapes any value for safe HTML output to prevent Cross-Site Scripting (XSS).
 * Always use this when printing user input, query parameters, or session data.
 *
 * @param mixed $value Value to escape before rendering in HTML.
 * @return string HTML-safe string.
 */
function escapeOutput($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Sanitizes raw text input by checking its type, removing null bytes / control
 * characters, and trimming leading and trailing whitespace.
 *
 * Note: We intentionally do NOT use FILTER_SANITIZE_STRING because it was
 * deprecated in PHP 8.1. Instead, we validate formats strictly and escape all
 * output with htmlspecialchars() when displaying data.
 *
 * @param mixed $value Raw input from $_POST or $_GET.
 * @return string Cleaned string.
 */
function cleanInput($value): string
{
    if (!is_string($value)) {
        return '';
    }

    // Remove null bytes and non-printable ASCII control characters.
    $cleaned = str_replace("\0", '', $value);
    $cleaned = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $cleaned);

    return trim($cleaned === null ? '' : $cleaned);
}

/**
 * Collapses multiple consecutive spaces into a single space.
 *
 * @param string $value Pre-trimmed string.
 * @return string Normalized string.
 */
function normalizeWhitespace(string $value): string
{
    $normalized = preg_replace('/\s+/u', ' ', $value);
    return trim($normalized === null ? $value : $normalized);
}

/**
 * Safely computes string length with UTF-8 awareness.
 *
 * @param string $value Input string.
 * @return int Character length.
 */
function stringLength(string $value): int
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($value, 'UTF-8');
    }

    return strlen($value);
}

/**
 * Demonstrates if / elseif / else conditions by classifying a user's age group.
 *
 * @param int $age Validated age.
 * @return string Human-readable age category.
 */
function getAgeGroup(int $age): string
{
    if ($age < 18) {
        return 'Teen Learner';
    } elseif ($age <= 25) {
        return 'Young Adult';
    } elseif ($age <= 59) {
        return 'Adult Professional';
    } else {
        return 'Senior Learner';
    }
}

/**
 * Demonstrates if / elseif / else conditions to label a learning progress score.
 *
 * @param int $score Percentage score between 0 and 100.
 * @return array Associative array containing label and CSS tone class.
 */
function calculateProgressLevel(int $score): array
{
    if ($score >= 85) {
        return ['label' => 'Excellent Mastery', 'tone' => 'success'];
    } elseif ($score >= 65) {
        return ['label' => 'Steady Progress', 'tone' => 'info'];
    } elseif ($score >= 40) {
        return ['label' => 'Needs Practice', 'tone' => 'warning'];
    } else {
        return ['label' => 'Just Getting Started', 'tone' => 'neutral'];
    }
}

/**
 * Builds a concise summary sentence for a successfully validated registration.
 *
 * @param array $data Validated registration fields.
 * @return string Plain-text summary (escape before printing to HTML).
 */
function formatProfileSummary(array $data): string
{
    $ageGroup = getAgeGroup((int) $data['age']);

    return sprintf(
        '%s (%s, %d years old - %s) registered from %s.',
        $data['full_name'],
        $data['gender'],
        (int) $data['age'],
        $ageGroup,
        $data['city']
    );
}

/**
 * Validates and sanitizes all registration form fields submitted via $_POST.
 *
 * @param array $postData Typically the $_POST superglobal.
 * @return array{is_valid: bool, data: array<string, mixed>, old_input: array<string, string>, errors: array<string, string>}
 */
function validateRegistrationForm(array $postData): array
{
    $errors = [];

    // 1. Clean raw inputs while preserving values for sticky form feedback.
    $rawName   = normalizeWhitespace(cleanInput($postData['full_name'] ?? ''));
    $rawEmail  = cleanInput($postData['email'] ?? '');
    $rawPhone  = normalizeWhitespace(cleanInput($postData['phone'] ?? ''));
    $rawAge    = cleanInput($postData['age'] ?? '');
    $rawGender = cleanInput($postData['gender'] ?? '');
    $rawCity   = normalizeWhitespace(cleanInput($postData['city'] ?? ''));

    // Keep trimmed inputs so the user doesn't lose progress if one field fails.
    $oldInput = [
        'full_name' => $rawName,
        'email'     => $rawEmail,
        'phone'     => $rawPhone,
        'age'       => $rawAge,
        'gender'    => $rawGender,
        'city'      => $rawCity,
    ];

    // 2. Validate Full Name.
    if ($rawName === '') {
        $errors['full_name'] = 'Full Name is required.';
    } elseif (stringLength($rawName) < 2) {
        $errors['full_name'] = 'Full Name must be at least 2 characters long.';
    } elseif (stringLength($rawName) > 100) {
        $errors['full_name'] = 'Full Name must not exceed 100 characters.';
    } elseif (!preg_match("/^[\p{L}\p{M}\s.'-]+$/u", $rawName)) {
        $errors['full_name'] = 'Full Name may only contain letters, spaces, periods, apostrophes, and hyphens.';
    }

    // 3. Sanitize and validate Email Address using PHP filter functions.
    $sanitizedEmail = filter_var($rawEmail, FILTER_SANITIZE_EMAIL);
    $sanitizedEmail = is_string($sanitizedEmail) ? trim($sanitizedEmail) : '';

    if ($rawEmail === '') {
        $errors['email'] = 'Email Address is required.';
    } elseif (stringLength($rawEmail) > 254 || $sanitizedEmail !== $rawEmail) {
        $errors['email'] = 'Please enter a valid Email Address without spaces or disallowed characters.';
    } elseif (filter_var($sanitizedEmail, FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Please enter a valid Email Address (e.g., name@example.com).';
    }

    // 4. Validate Phone Number (allow optional leading +, spaces, hyphens, parentheses).
    if ($rawPhone === '') {
        $errors['phone'] = 'Phone Number is required.';
    } elseif (!preg_match('/^\+?[0-9\s\-()]+$/', $rawPhone)) {
        $errors['phone'] = 'Phone Number may only contain digits, spaces, hyphens, parentheses, and an optional leading +.';
    } else {
        $digitsOnly = preg_replace('/\D/', '', $rawPhone);
        $digitCount = strlen($digitsOnly === null ? '' : $digitsOnly);

        if ($digitCount < 10 || $digitCount > 15) {
            $errors['phone'] = 'Phone Number must contain between 10 and 15 digits.';
        }
    }

    // 5. Validate Age using FILTER_VALIDATE_INT with explicit bounds.
    $validatedAge = null;
    if ($rawAge === '') {
        $errors['age'] = 'Age is required.';
    } else {
        $ageCheck = filter_var($rawAge, FILTER_VALIDATE_INT, [
            'options' => [
                'min_range' => 13,
                'max_range' => 120,
            ],
        ]);

        if ($ageCheck === false) {
            $errors['age'] = 'Age must be a whole number between 13 and 120.';
        } else {
            $validatedAge = $ageCheck;
        }
    }

    // 6. Validate Gender against the allowed whitelist.
    if ($rawGender === '') {
        $errors['gender'] = 'Please select a Gender option.';
    } elseif (!in_array($rawGender, ALLOWED_GENDERS, true)) {
        $errors['gender'] = 'Please choose a valid Gender option from the list.';
    }

    // 7. Validate City.
    if ($rawCity === '') {
        $errors['city'] = 'City is required.';
    } elseif (stringLength($rawCity) < 2) {
        $errors['city'] = 'City must be at least 2 characters long.';
    } elseif (stringLength($rawCity) > 80) {
        $errors['city'] = 'City must not exceed 80 characters.';
    } elseif (!preg_match("/^[\p{L}\p{M}\s.,'-]+$/u", $rawCity)) {
        $errors['city'] = 'City may only contain letters, spaces, periods, commas, apostrophes, and hyphens.';
    }

    $cleanData = [
        'full_name' => $rawName,
        'email'     => $sanitizedEmail,
        'phone'     => $rawPhone,
        'age'       => $validatedAge,
        'gender'    => $rawGender,
        'city'      => $rawCity,
    ];

    return [
        'is_valid'  => empty($errors),
        'data'      => $cleanData,
        'old_input' => $oldInput,
        'errors'    => $errors,
    ];
}
