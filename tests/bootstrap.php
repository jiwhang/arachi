<?php
/**
 * Test bootstrap file
 * 
 * This file is included before running tests to set up the autoloader
 * and any test environment requirements.
 */

// Define the base path for the framework
if (!defined('ARACHI_BASE_PATH')) {
    define('ARACHI_BASE_PATH', dirname(__DIR__, 2));
}

// Include the paths configuration
require_once ARACHI_BASE_PATH . '/src/lib/arachi.cfg.php';

/*
// Include the framework's autoloader
require_once ARACHI_BASE_PATH . '/src/lib/arachi.lib.php';

// Register the framework's autoloader
spl_autoload_register('\arachi\lib\autoload');
*/
