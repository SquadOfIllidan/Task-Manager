<?php

use App\Controllers\TaskController;

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$basePath = '/task_manager/public';
if (strpos($path, $basePath) === 0) {
    $path = substr($path, strlen($basePath));
}

if ($method === 'OPTIONS') {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
    exit(0);
}

$controller = new TaskController();

if ($method === 'GET' && $path === '/api/tasks' && !isset($_GET['id'])) {
    $controller->getAll();
}

elseif ($method === 'GET' && preg_match('/^\/api\/tasks\/(\d+)$/', $path, $matches)) {
    $controller->getById($matches[1]);
}

elseif ($method === 'POST' && $path === '/api/tasks') {
    $controller->create();
}

elseif ($method === 'PUT' && preg_match('/^\/api\/tasks\/(\d+)$/', $path, $matches)) {
    $controller->update($matches[1]);
}

elseif ($method === 'DELETE' && preg_match('/^\/api\/tasks\/(\d+)$/', $path, $matches)) {
    $controller->delete($matches[1]);
}

else {
    header('HTTP/1.0 404 Not Found');
    echo json_encode(['error' => 'Endpoint not found']);
}