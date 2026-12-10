<?php
/**
 * FashionHub Common Error Handler
 * Logs errors securely and displays friendly error message instead of white screen.
 */

$log_dir = __DIR__ . '/../storage/logs';
if (!is_dir($log_dir)) {
    @mkdir($log_dir, 0755, true);
}

ini_set('log_errors', 1);
ini_set('error_log', $log_dir . '/php-error.log');
ini_set('display_errors', 0);

set_error_handler(function($errno, $errstr, $errfile, $errline) {
    if (!(error_reporting() & $errno)) {
        return;
    }
    $message = "[" . date('Y-m-d H:i:s') . "] Error [Level {$errno}]: {$errstr} in {$errfile} on line {$errline}\n";
    error_log($message, 3, __DIR__ . '/../storage/logs/php-error.log');
});

set_exception_handler(function($exception) {
    $message = "[" . date('Y-m-d H:i:s') . "] Uncaught Exception: " . $exception->getMessage() . " in " . $exception->getFile() . " on line " . $exception->getLine() . "\n";
    error_log($message, 3, __DIR__ . '/../storage/logs/php-error.log');
    
    if (!headers_sent()) {
        http_response_code(500);
    }
    
    echo "<!DOCTYPE html><html lang='en'><head><meta charset='UTF-8'><script src='https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4'></script><title>Error - FashionHub</title></head>";
    echo "<body class='bg-gray-50 flex items-center justify-center min-h-screen'><div class='max-w-md w-full bg-white p-8 rounded-3xl shadow-lg text-center border'>";
    echo "<h1 class='text-2xl font-bold text-red-600 mb-2'>Temporary Error</h1>";
    echo "<p class='text-gray-600 text-sm mb-6'>We are experiencing a temporary technical difficulty. Please try again later.</p>";
    echo "<a href='" . (defined('BASE_URL') ? BASE_URL : '.') . "/index.php' class='bg-purple-600 text-white px-6 py-3 rounded-xl text-sm font-semibold'>Return to Homepage</a>";
    echo "</div></body></html>";
    exit;
});

register_shutdown_function(function() {
    $error = error_get_last();
    if ($error !== null && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        $message = "[" . date('Y-m-d H:i:s') . "] Fatal Error: {$error['message']} in {$error['file']} on line {$error['line']}\n";
        error_log($message, 3, __DIR__ . '/../storage/logs/php-error.log');
        
        if (!headers_sent()) {
            http_response_code(500);
            echo "<!DOCTYPE html><html lang='en'><head><meta charset='UTF-8'><script src='https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4'></script><title>Error - FashionHub</title></head>";
            echo "<body class='bg-gray-50 flex items-center justify-center min-h-screen'><div class='max-w-md w-full bg-white p-8 rounded-3xl shadow-lg text-center border'>";
            echo "<h1 class='text-2xl font-bold text-red-600 mb-2'>System Error</h1>";
            echo "<p class='text-gray-600 text-sm mb-6'>An unexpected error occurred. Our team has been notified.</p>";
            echo "<a href='index.php' class='bg-purple-600 text-white px-6 py-3 rounded-xl text-sm font-semibold'>Return to Homepage</a>";
            echo "</div></body></html>";
        }
    }
});
?>
