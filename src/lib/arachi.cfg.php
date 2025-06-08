<?php
/**
 * Core Configuration File for Arachi Framework
 *
 * This file serves as the core bootstrap configuration for the Arachi framework.
 * It initializes the framework by loading necessary paths and libraries,
 * registering error handlers, and setting up class autoloading.
 *
 * BOOTSTRAP PROCESS:
 * =================
 * 1. PATHS CONFIGURATION: First, we load the paths.cfg.php file which defines
 *    all directory constants used throughout the framework. This establishes
 *    the filesystem structure for locating resources, libraries, and applications.
 *
 * 2. CORE LIBRARY: Next, we load the core library (arachi.lib.php) which contains
 *    essential framework functions including error handling, utility functions,
 *    and the autoloading mechanism for class resolution.
 *
 * 3. ERROR HANDLING: We register custom error and shutdown handlers to provide
 *    consistent, framework-specific error handling. This replaces PHP's default
 *    error behavior with Arachi's structured error system.
 *
 * 4. AUTOLOADING: Finally, we set up the class autoloading system in two parts:
 *    - Arachi autoloader: Handles framework-specific class loading with namespace mapping
 *    - Composer autoloader: Handles third-party dependencies (when available)
 *
 * EXECUTION FLOW:
 * ==============
 * After this bootstrap completes, control typically passes to an application dispatcher
 * which handles routing the request to the appropriate application handler based on
 * URL patterns and configured routes in routes.cfg.php.
 *
 * ERROR TRACKING:
 * ==============
 * Throughout the bootstrap process, any errors encountered are logged to the global
 * message array: $GLOBALS['\arachi\a_messages']. Critical errors that prevent
 * framework initialization will cause the configuration to return FALSE.
 *
 * The configuration process follows this sequence:
 * 1. Load Arachi paths configuration
 * 2. Load Arachi core library
 * 3. Register error and shutdown handlers
 * 4. Register Arachi class autoloader
 * 5. Register Composer autoloader for third-party dependencies
 *
 * @package Arachi
 * @subpackage Configuration.Core
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
namespace arachi\config;

// Import the source library directory constant from paths configuration
use const arachi\config\path\DIR_SRC_LIB;

// Load Arachi paths configuration
// This defines all directory constants used throughout the framework
if(FALSE === include_once(dirname(__DIR__) . '/etc/paths.cfg.php')) {
    $GLOBALS['\arachi\a_messages'][] = __FILE__ . '(' . __LINE__ . ") Cannot load arachi path cfg '" . dirname(__DIR__) . "/etc/paths.cfg.php'";
    return FALSE;
}

// Load Arachi core library
// This contains essential framework functions including error handling and autoloading
if(FALSE === include_once(DIR_SRC_LIB . '/arachi.lib.php')) {
    $GLOBALS['\arachi\a_messages'][] = __FILE__ . '(' . __LINE__ . "): Cannot load arachi lib '" . DIR_SRC_LIB . '/arachi.lib.php';
    return FALSE;
}

// Register custom error handler
// This replaces PHP's default error handler with Arachi's implementation
set_error_handler('\arachi\lib\handle');

// Register shutdown handler
// This ensures proper cleanup and error reporting when the script terminates
register_shutdown_function('\arachi\lib\shutdown');

// Register Arachi class autoloader
// This handles automatic loading of Arachi framework classes
// Parameters: TRUE for throw exceptions, TRUE for prepend (higher priority)
if(!spl_autoload_register('\arachi\lib\autoload', TRUE, TRUE)) {
    $GLOBALS['\arachi\a_messages'][] = __FILE__ . '(' . __LINE__ . "): Cannot register arachi autoload handler '\arachi\lib\arachi_autoload'";
    return FALSE;
}

// Register Composer autoloader for third-party dependencies
// This is a non-critical inclusion, so it only logs an error but doesn't return FALSE
$composer_autoloader = dirname(__DIR__, 4) . '/autoload.php';
if(!include_once($composer_autoloader)) { 
    $GLOBALS['\arachi\a_messages'][] = __FILE__ . '(' . __LINE__ . "): Cannot include composer autoloader '$composer_autoloader'";
}

// Return empty array as this configuration file doesn't provide any direct settings
return [];
