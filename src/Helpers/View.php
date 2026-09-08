<?php
namespace App\Helpers;

/**
 * View Helper
 * 
 * Renders PHP templates with layout wrapping (header & footer)
 * and passes dynamic data to the views with robust error handling.
 */
class View {
    public static function render(string $viewPath, array $data = [], string $layout = 'default'): void {
        try {
            $appConfig = require __DIR__ . '/../../config/app.php';
            
            // Extract data for view scope safely
            extract($data);
            $app = $appConfig;

            $viewFile = __DIR__ . '/../../views/' . str_replace('.', '/', $viewPath) . '.php';

            if (!file_exists($viewFile)) {
                Session::setToast('warning', 'Page Notice', 'The requested view is currently undergoing maintenance.');
                $viewFile = __DIR__ . '/../../views/home/index.php';
            }

            // Start output buffering
            ob_start();
            require $viewFile;
            $content = ob_get_clean();

            // Render with layout
            if ($layout === 'default') {
                require __DIR__ . '/../../views/layouts/header.php';
                echo $content;
                require __DIR__ . '/../../views/layouts/footer.php';
            } else {
                echo $content;
            }
        } catch (\Throwable $e) {
            // Production error containment
            Session::setToast('danger', 'System Notice', 'A temporary display issue occurred. Please refresh the page.');
            if (ob_get_level() > 0) {
                ob_end_clean();
            }
            require_once __DIR__ . '/../../views/layouts/header.php';
            echo '<div class="container py-5 text-center"><div class="card border-0 shadow-sm p-5 rounded-4"><i class="fa-solid fa-circle-exclamation text-danger fa-3x mb-3"></i><h4>Service Temporarily Busy</h4><p class="text-secondary">Please return to the dashboard or try again in a few moments.</p><a href="index.php?route=home" class="btn btn-danger rounded-pill px-4">Back to Dashboard</a></div></div>';
            require_once __DIR__ . '/../../views/layouts/footer.php';
        }
    }
}
