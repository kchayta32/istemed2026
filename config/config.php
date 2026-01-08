<?php
/**
 * Configuration File
 */

// Site Settings
define('SITE_NAME', 'Youth Innovation Project #3');
define('SITE_TAGLINE', 'AIoT for Future Innovation');
define('SITE_URL', 'http://localhost/Vphp/');

// Google Apps Script URL for form submission
define('APPS_SCRIPT_URL', 'https://script.google.com/macros/s/AKfycbwF2hWGkA3pnqEMT7fy8lH8JzsOLI2jb_10aOn4blsdr8BnXs4nBmVDc6GkuZ8aIH4/exec');

// Phase Dates (Thai Timezone)
define('PHASE1_LOCK_DATE', '2026-02-01 00:01:00');
define('PHASE2_UNLOCK_DATE', '2026-04-01 01:00:00');
define('PHASE2_LOCK_DATE', '2026-04-06 00:01:00');
define('PHASE3_UNLOCK_DATE', '2026-04-10 01:00:00');
define('PHASE3_LOCK_DATE', '2026-04-11 00:01:00');

// Set Timezone
date_default_timezone_set('Asia/Bangkok');

// Error Reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database Configuration (if needed in future)
define('DB_HOST', 'localhost');
define('DB_NAME', 'yip3_registration');
define('DB_USER', 'root');
define('DB_PASS', '');

/**
 * Helper Functions
 */
function isPhase1Open()
{
    return time() < strtotime(PHASE1_LOCK_DATE);
}

function isPhase2Open()
{
    $now = time();
    return $now >= strtotime(PHASE2_UNLOCK_DATE) && $now < strtotime(PHASE2_LOCK_DATE);
}

function isPhase3Open()
{
    $now = time();
    return $now >= strtotime(PHASE3_UNLOCK_DATE) && $now < strtotime(PHASE3_LOCK_DATE);
}

function getPhaseStatus($phase)
{
    switch ($phase) {
        case 1:
            return isPhase1Open() ? 'open' : 'closed';
        case 2:
            $now = time();
            if ($now < strtotime(PHASE2_UNLOCK_DATE))
                return 'locked';
            if ($now >= strtotime(PHASE2_LOCK_DATE))
                return 'closed';
            return 'open';
        case 3:
            $now = time();
            if ($now < strtotime(PHASE3_UNLOCK_DATE))
                return 'locked';
            if ($now >= strtotime(PHASE3_LOCK_DATE))
                return 'closed';
            return 'open';
    }
    return 'unknown';
}

function sanitize($input)
{
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function redirect($url)
{
    header("Location: $url");
    exit;
}
