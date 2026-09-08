<?php
namespace App\Helpers;

/**
 * Session & Toast Notification Flash Helper
 * Manages user alerts, status messages, and toast notifications
 */
class Session {
    public static function start(): void {
        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }
    }

    /**
     * Set a toast notification for the next page load
     * 
     * @param string $type 'success', 'danger' (error), 'warning', 'info'
     * @param string $title Short title
     * @param string $message Detailed friendly message
     */
    public static function setToast(string $type, string $title, string $message): void {
        self::start();
        $_SESSION['flash_toast'] = [
            'type'    => $type,
            'title'   => $title,
            'message' => $message,
            'time'    => date('h:i A')
        ];
    }

    /**
     * Retrieve and clear the flash toast notification
     */
    public static function getToast(): ?array {
        self::start();
        if (isset($_SESSION['flash_toast'])) {
            $toast = $_SESSION['flash_toast'];
            unset($_SESSION['flash_toast']);
            return $toast;
        }
        return null;
    }
}

