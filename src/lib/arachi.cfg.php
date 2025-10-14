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
declare(strict_types=1);
namespace arachi\config;

// Import the source library directory constant from paths configuration.
use const arachi\config\path\DIR_SRC_LIB;

// Load Arachi paths configuration.
// This file defines all directory constants used throughout the framework, establishing
// the filesystem structure for locating resources, libraries, and applications.
if(FALSE === include_once(dirname(__DIR__) . '/etc/paths.cfg.php')) {
    // Note: The global variable `\arachi\a_messages` is used here. For consistency with other parts
    // of the framework, it might be preferable to use `arachi`['messages'] if this were a code change.
    $GLOBALS['\arachi\a_messages'][] = __FILE__ . '(' . __LINE__ . ") Cannot load arachi path cfg '" . dirname(__DIR__) . "/etc/paths.cfg.php'";
    return FALSE;
}

// Load Arachi core library.
// This file contains essential framework functions, including error handling and the autoloading mechanism.
if(FALSE === include_once(DIR_SRC_LIB . '/arachi.lib.php')) {
    // Note: The global variable `\arachi\a_messages` is used here. For consistency with other parts
    // of the framework, it might be preferable to use `arachi`['messages'] if this were a code change.
    $GLOBALS['\arachi\a_messages'][] = __FILE__ . '(' . __LINE__ . "): Cannot load arachi lib '" . DIR_SRC_LIB . '/arachi.lib.php';
    return FALSE;
}

// Register custom error handler.
// This replaces PHP's default error handler with Arachi's implementation, allowing
// for structured error processing and reporting.
set_error_handler('\arachi\lib\handle');

// Register shutdown handler.
// This ensures that cleanup tasks and final error reporting are performed when the script terminates,
// even in the event of a fatal error.
register_shutdown_function('\arachi\lib\shutdown');

// Register Arachi class autoloader.
// This handles the automatic loading of Arachi framework classes based on their namespaces.
// `TRUE` for `throw exceptions` on failure, `TRUE` for `prepend` (giving it higher priority).
if(!spl_autoload_register('\arachi\lib\autoload', TRUE, TRUE)) {
    // Note: The global variable `\arachi\a_messages` is used here. For consistency with other parts
    // of the framework, it might be preferable to use `arachi`['messages'] if this were a code change.
    $GLOBALS['\arachi\a_messages'][] = __FILE__ . '(' . __LINE__ . "): Cannot register arachi autoload handler '\arachi\lib\arachi_autoload'";
    return FALSE;
}

// Register Composer autoloader for third-party dependencies.
// This is a non-critical inclusion; if it fails, an error is logged but the script continues.
$composer_autoloader = dirname(__DIR__, 4) . '/autoload.php';
if(!include_once($composer_autoloader)) { 
    // Note: The global variable `\arachi\a_messages` is used here. For consistency with other parts
    // of the framework, it might be preferable to use `arachi`['messages'] if this were a code change.
    $GLOBALS['\arachi\a_messages'][] = __FILE__ . '(' . __LINE__ . "): Cannot include composer autoloader '$composer_autoloader'";
}

// This configuration file primarily handles the inclusion of other configuration files
// and the setup of core framework components. It does not provide any direct settings
// as an array, hence an empty array is returned.
return [];
