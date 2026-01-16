<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'mitropolitiko2');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');
define('BASE_PATH', dirname(__DIR__));



// Auto-detect BASE_URL for XAMPP
$scriptDir = dirname($_SERVER['SCRIPT_NAME']);
$scriptDir = str_replace('\\', '/', $scriptDir);
// Remove /views, /config, /api, etc. to get base folder like /prototype
$basePath = preg_replace('#/(views|config|api|controllers|models).*$#', '', $scriptDir);
define('BASE_URL', $basePath);
// define('BASE_URL', '');
define('SESSION_LIFETIME', 3600);
define('ROLE_STUDENT', 1);
define('ROLE_PROFESSOR', 2);
define('CODE_STUDENT', 'STUD2025');
define('CODE_PROFESSOR', 'PROF2025');
define('DEBUG_MODE', true);
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}
date_default_timezone_set('Europe/Athens');