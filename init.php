<?php


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/autoload.php';

date_default_timezone_set('Europe/Athens');

if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function hasRole($roleId) {
    return isLoggedIn() && $_SESSION['role_id'] == $roleId;
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . '/views/login.php');
        exit();
    }
}

function requireRole($roleId) {
    requireLogin();
    if ($_SESSION['role_id'] != $roleId) {
        http_response_code(403);
         include __DIR__ . '/views/403.php';
        exit();
    }
}

function formatDate($date, $format = 'd/m/Y H:i') {
    return date($format, strtotime($date));
}