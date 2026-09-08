<?php
/**
 * LifeLine Connect - Front Controller & Application Entry Point
 * Production Mode - Comprehensive Error Containment
 */

// Production error reporting: log errors, suppress on-screen raw dumps
error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
ini_set('display_errors', '0');
ini_set('log_errors', '1');

// Register PSR-4 Autoloader & Helpers
require_once __DIR__ . '/../src/autoload.php';

// Safe Session Initialization
\App\Helpers\Session::start();

// Request Routing with Global Try-Catch
try {
    $route = $_GET['route'] ?? 'home';

    switch ($route) {
        case 'home':
            $controller = new \App\Controllers\HomeController();
            $controller->index();
            break;

        case 'donors':
            $controller = new \App\Controllers\DonorController();
            $controller->index();
            break;

        case 'camps':
            $controller = new \App\Controllers\CampController();
            $controller->index();
            break;

        case 'inventory':
            $controller = new \App\Controllers\InventoryController();
            $controller->index();
            break;

        case 'hospital':
            $controller = new \App\Controllers\HospitalController();
            $controller->index();
            break;

        case 'reports':
            $controller = new \App\Controllers\ReportController();
            $controller->index();
            break;

        case 'community':
            $controller = new \App\Controllers\CommunityController();
            $controller->index();
            break;

        default:
            http_response_code(404);
            \App\Helpers\Session::setToast('warning', 'Page Notice', 'The requested section was not found. Redirected to main dashboard.');
            $controller = new \App\Controllers\HomeController();
            $controller->index();
            break;
    }
} catch (\Throwable $e) {
    // Gracefully catch any unhandled exceptions
    \App\Helpers\Session::setToast('danger', 'System Notice', 'A temporary service interruption occurred. You have been redirected to the dashboard.');
    $controller = new \App\Controllers\HomeController();
    $controller->index();
}
