<?php
// 1. Initialize PHP Sessions for cart items and logins
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Import global configuration rules
require_once '../app/config/config.php';

// 3. Register a standard Autoloader to implicitly import core classes
spl_autoload_register(function($className) {
    $corePath = '../core/' . $className . '.php';
    if (file_exists($corePath)) {
        require_once $corePath;
    }
});

// 4. Fire up the Core System Engine
$init = new Router();