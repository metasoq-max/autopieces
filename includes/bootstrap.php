<?php
session_start();

define('ROOT_PATH', dirname(__DIR__));
define('BASE_PATH', __DIR__ . '/../');

$configFile = ROOT_PATH . '/config/config.php';
if (!file_exists($configFile) && !str_starts_with($_SERVER['REQUEST_URI'] ?? '', '/install')) {
    header('Location: /install/');
    exit;
}

$config = file_exists($configFile) ? require $configFile : require ROOT_PATH . '/config/config.sample.php';

require_once ROOT_PATH . '/classes/Database.php';
require_once ROOT_PATH . '/classes/Security.php';
require_once ROOT_PATH . '/classes/Helpers.php';

$db = null;
if (!empty($config['installed'])) {
    $db = (new Database($config))->pdo();
}
