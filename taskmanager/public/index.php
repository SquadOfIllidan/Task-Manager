<?php

// Автозагрузка классов (если используете Composer)
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/../src/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

// Подключение к БД
require_once __DIR__ . '/../src/config/database.php';

// Маршруты
require_once __DIR__ . '/../src/routes.php';