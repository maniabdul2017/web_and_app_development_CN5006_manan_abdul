<?php
spl_autoload_register(function ($class) {
    $directories = [
        __DIR__ . '/../models/',
        __DIR__ . '/../controllers/',
    ];
    $filename = $class . '.php';
    foreach ($directories as $directory) {
        $file = $directory . $filename;
        if (file_exists($file)) {
            require_once $file;
            return true;
        }
    }
    return false;
});
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/config.php';


if (defined('API_HANDLER') && API_HANDLER === true) {
    require_once __DIR__ . '/../api/api-helpers.php';
}