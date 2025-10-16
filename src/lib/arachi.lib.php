<?php
/**
 * Arachi Framework Core Library Functions
 *
 * This file contains the core library functions for the Arachi PHP framework.
 * It provides essential functionality including custom autoloader implementation,
 * error handling and shutdown functions, and framework initialization utilities.
 * The autoloader supports multiple file types (classes, traits, interfaces) and
 * different namespace hierarchies for the framework architecture.
 *
 * @package arachi
 * @subpackage lib
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @see arachi\system\errors
 */
declare(strict_types=1);

namespace arachi\lib;

use system\errors;
use system\errors\crit;
use system\errors\php;
use const arachi\config\path\DIR_SRC_LIB;
use const arachi\config\path\DIR_SRC_TPL;
use const local\config\path\DIR;

/**
 * Autoloader function for the Arachi framework
 *
 * This function implements a custom autoloader that maps PHP class names to file paths
 * based on namespace conventions. It supports different file types (classes, traits, interfaces)
 * and different namespace hierarchies (core arachi, apps, etc.).
 *
 * @param string|null $cls The fully qualified class name to autoload, or null to return autoload history
 * @return bool|array|errors Returns TRUE on successful autoload, FALSE if not arachi-based,
 *                          array of autoload history if $cls is null, or error object on failure
 */
function autoload(
    ?string $cls = NULL
): bool|array|errors {

    // Static array to track autoload attempts for debugging/monitoring.
    static $sh_autoloads = [];

    // Initialize variables for file path construction.
    $file = NULL;
    $extension = NULL;
    $base_path = NULL;
    $path = NULL;

    // If no class name provided, return the autoload history for debugging.
    if(empty($cls)) {
        return $sh_autoloads;
    }
    
    // Split the class name into namespace components to determine the file path.
    $a_namespace = explode('\\', $cls);

    // Determine the base directory path based on the root namespace.
    if($a_namespace[0] == 'arachi' || $a_namespace[0] == 'system') {
        // Core Arachi framework library files are located in DIR_SRC_LIB.
        $base_path = DIR_SRC_LIB;
    }

    /*
    // This commented-out block would handle other Arachi-based libraries
    // that define their own base directories via a constant.
    elseif (defined("\\{\"$a_namespace[0]}\"}\\config\\path\\DIR_BASE")) {
        $base_path = constant("\\{\"$a_namespace[0]}\"}\\config\\path\\DIR_BASE");
    }
    */
    elseif($a_namespace[0] == 'apps') {
        // Application-specific files are located in the main application directory (DIR).
        $base_path = DIR;
    } else {
        // If the class does not belong to 'arachi' or 'apps' namespaces, skip autoloading.
        return FALSE;
    }

    /*
    Determine file extension based on namespace structure and naming conventions:
    - Classes ending in 'implementations' are traits (.trt.php).
    - Classes ending in 'contracts' are interfaces (.itf.php).
    - All other classes are regular classes (.cls.php).
     */
    $namespace_last = end($a_namespace);
    if($namespace_last == 'implementations')  {
        // Trait files use the .trt.php extension.
        $extension = 'trt';
        array_pop($a_namespace); // Remove 'implementations' from the path to get the correct directory.
    } elseif($namespace_last == 'contracts') {
        // Interface files use the .itf.php extension.
        $extension = 'itf';
        array_pop($a_namespace); // Remove 'contracts' from the path to get the correct directory.
    } else {
        // Regular class files use the .cls.php extension.
        $extension = 'cls';
    }

    // Construct the file path by joining namespace components with directory separators.
    $path = implode('/', $a_namespace);

    // Build the complete absolute file path.
    $file = "$base_path/$path.$extension.php";
    
    // Attempt to include the file. If inclusion fails, return an error object.
    if(FALSE === include_once($file)) {
        $sh_autoloads[] = ['result' => FALSE, 'file' => $file];
        return crit::create(message: "Cannot autoload '$file'.");
    }
    
    // Record successful autoload for debugging/monitoring.
    $sh_autoloads[] = ['result' => TRUE, 'file' => $file];

    return TRUE;
}

/**
 * Shutdown function called when the script terminates
 *
 * This function handles cleanup tasks and error reporting when the PHP script ends.
 * It checks for any fatal errors that occurred and displays profiling information
 * if enabled in the configuration.
 */
function shutdown(): void {

    // Check for any fatal errors that occurred during script execution.
    if(!empty($h_error = error_get_last())) {
        // If a fatal error is found, create a PHP error object to log and handle it.
        php::create(message: $h_error['message'], code: "{$h_error['type']}");
    }

    // Display profiling information if the 'DISPLAY_PROFILE' flag is enabled in the environment configuration.
    if(!empty($GLOBALS['arachi']['config']['environment']['DISPLAY_PROFILE'])) {
        include_once(DIR_SRC_TPL . '/partial-profile.tpl.php');
    }
}

/**
 * Error handler function for non-fatal PHP errors
 *
 * This function is called by PHP's error handling system for non-fatal errors
 * (warnings, notices, etc.). It creates a php error object to log and handle
 * these errors consistently within the framework.
 *
 * @param int $num The error number/type (E_WARNING, E_NOTICE, etc.)
 * @param string $str The error message
 * @param string $file The file where the error occurred
 * @param int $line The line number where the error occurred
 */
function handle($num, $str, $file, $line): void {

    // Create a PHP error object to standardize error handling within the framework.
    php::create(message: $str, code: "$num");
}