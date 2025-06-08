<?php
namespace arachi\helpers\dispatchers\apps;

/**
 * Import statements for the dispatcher class
 *
 * These imports bring in the necessary components for the dispatcher's functionality:
 * - Base classes (apps) for inheritance
 * - Router component for request mapping
 * - System utilities for general functionality
 * - Error classes for structured error handling
 * - Process management for application registration
 * - Path constants for configuration loading
 */
use arachi\helpers\dispatchers\apps;
use arachi\helpers\routers\router;
use arachi\system;
use arachi\system\errors;
use arachi\system\errors\crit;
use arachi\system\errors\error;
use arachi\system\processes\process;
use const arachi\config\path\DIR_SRC_ETC;
use const local\config\path\DIR;
/**
 * Apps dispatcher class for Arachi framework
 *
 * Dispatcher class for handling application-level requests in the Arachi framework.
 * Extends the apps class and provides functionality for dispatching requests
 * to appropriate handlers based on routing rules.
 *
 * @package Arachi
 * @subpackage Helpers.Dispatchers.Apps
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use const local\config\path\DIR_ETC;

class dispatcher
    extends apps {

    /**
     * Dispatch incoming requests to appropriate application handlers
     *
     * This method represents the core of the request/response flow in the Arachi framework:
     *
     * REQUEST PROCESSING FLOW:
     * ======================
     * 1. CONFIGURATION LOADING:
     *    - Load routes configuration (routes.cfg.php) defining URL patterns → app mappings
     *    - Load resources configuration (resources.cfg.php) with service/database settings
     *    - Configurations are loaded from local directory first, with framework defaults as fallback
     *
     * 2. ROUTING:
     *    - Instantiate the router component to handle URL mapping
     *    - Match current HTTP request against configured route patterns
     *    - Determine the appropriate application handler based on the matching route
     *
     * 3. APPLICATION EXECUTION:
     *    - For non-Arachi apps: Include the specified file and execute directly
     *    - For Arachi apps: Register the application with the process system and execute
     *
     * 4. PROCESS REGISTRATION:
     *    The application is registered as three types of processes:
     *    - Controller: Handles business logic and request processing
     *    - Resource Provider: Supplies resources like database connections
     *    - Input Provider: Handles request data validation and sanitization
     *
     * 5. RESPONSE GENERATION:
     *    - The application's execute() method handles request processing
     *    - Application generates and sends appropriate HTTP response
     *
     * ERROR HANDLING:
     * ==============
     * Throughout this flow, errors are handled with structured error objects:
     * - Critical errors (crit): Fatal errors that prevent further processing
     * - Standard errors (error): Non-fatal errors that might allow alternate paths
     * 
     * @return errors|bool Returns TRUE on successful dispatch, or an error object on failure
     */
    public function dispatch(): errors|bool {

        /* 
        if(!defined('\local\config\path\DIR_ETC')) {
            return new \arachi\system\errors\crit(['message' => "The constant: '\local\config\path\DIR_ETC' not defined."]);
        }
        */

        //Load local routes.
        if(!($h_routes = include_once($route_cfg = DIR_ETC . '/routes.cfg.php'))) {
            return new crit(message: "Cannot load routes: '$route_cfg'.");
        }
        
        //Load local resources
        if(!(is_file(DIR_ETC . '/resources.cfg.php') and $h_resources = include_once(DIR_ETC . '/resources.cfg.php'))) {
            if(FALSE === ($h_resources = include_once($resource_cfg = DIR_SRC_ETC . '/local/resources.cfg.php'))) {
                return new crit(message: "Cannot load resource cfg: '$resource_cfg'.");
            }
        }

        //Instantiate a router
        $o_router = new router;

        //Map a route to an app.
        if(system::is_error($o_app = $o_router->route(h_routes: $h_routes))) {
            return $o_app;
        } 

        //Non-arachi app
        if(!is_object($o_app)) {
            $app = DIR . "/$o_app";
            if(!include($app)) {
                return new error(message: "Cannot include non-arachi app '$app'.");
            }
            return TRUE;
        }

        //Register the app as a controller/provider process.
        //From this point on, all types of events should be handled by the app.
        new process(type: 'controller', o_process: $o_app);
        new process(type: 'resource_provider', o_process: $o_app);
        new process(type: 'input_provider', o_process: $o_app);

        //Execute the app. 
        $o_app->execute();

        return TRUE;
    }
}