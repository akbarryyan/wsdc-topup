<?php

// Check PHP version
$minPhpVersion = '8.0.2';
if (version_compare(PHP_VERSION, $minPhpVersion, '<')) {
    exit("Your PHP version must be {$minPhpVersion} or higher to run CodeIgniter. Current version: " . PHP_VERSION);
}

define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);

// Load our paths config file
// Sesuaikan path ke folder "ci4_app"
require __DIR__ . '/app/Config/Paths.php';

$paths = new Config\Paths();

// Location of the framework bootstrap file
require rtrim($paths->systemDirectory, '\\/ ') . DIRECTORY_SEPARATOR . 'bootstrap.php';

// Load environment settings from .env files
require_once SYSTEMPATH . 'Config/DotEnv.php';
(new CodeIgniter\Config\DotEnv(ROOTPATH))->load();

// Define ENVIRONMENT
if (! defined('ENVIRONMENT')) {
    define('ENVIRONMENT', env('CI_ENVIRONMENT', 'production'));
}

// Jalankan CI4
$app = Config\Services::codeigniter();
$app->initialize();
$app->setContext(is_cli() ? 'php-cli' : 'web');
$app->run();

exit(EXIT_SUCCESS);
