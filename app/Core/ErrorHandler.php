<?php

namespace App\Core;

class ErrorHandler
{
    public static function register()
    {
        if (config('app.debug')) {
            error_reporting(E_ALL);
            ini_set('display_errors', '1');
            ini_set('display_startup_errors', '1');
            ini_set('log_errors', '0');
        } else {
            error_reporting(0);
            ini_set('display_errors', '0');
            ini_set('log_errors', '1');
            ini_set('error_log', storage_path('logs/error.log'));
        }

        // Handle uncaught exceptions
        set_exception_handler(function ($e) {
            if (config('app.debug')) {
                echo "<h6 class='text-danger'>⚠️ Exception: ".htmlspecialchars($e->getMessage())."</h6>";
                echo "<p><strong>File:</strong> ".$e->getFile()." (line ".$e->getLine().")</p>";
            } else {
                self::logError("Exception: ".$e->getMessage()." in ".$e->getFile()." on line ".$e->getLine());
                abort(500);
            }
        });

        // Handle PHP errors
        set_error_handler(function ($errno, $errstr, $errfile, $errline) {
            if (config('app.debug')) {
                echo "<h6 class='text-warning'>⚠️ PHP Error [$errno]: ".htmlspecialchars($errstr)."</h6>";
                echo "<p><strong>File:</strong> $errfile (line $errline)</p>";
            } else {
                self::logError("PHP Error [$errno]: $errstr in $errfile on line $errline");
                abort(500);
            }
        });

        // Handle fatal errors
        register_shutdown_function(function () {
            $error = error_get_last();
            if ($error && $error['type'] === E_ERROR) {
                if (config('app.debug')) {
                    echo "<h6 class='text-warning'>⚠️ Fatal Error: ".htmlspecialchars($error['message'])."</h6>";
                    echo "<p><strong>File:</strong> {$error['file']} (line {$error['line']})</p>";
                } else {
                    self::logError("Fatal Error: {$error['message']} in {$error['file']} on line {$error['line']}");
                    abort(500);
                }
            }
        });
    }

    private static function logError($message)
    {
        $logMessage = "[".now()."] $message".PHP_EOL;

        $logPath = storage_path('logs');
        if (! is_dir($logPath)) {
            mkdir($logPath, 0755, true);
        }

        file_put_contents(storage_path('logs/error.log'), $logMessage, FILE_APPEND | LOCK_EX);
    }
}