<?php
declare(strict_types=1);
namespace arachi\services\dispatchers\apps\www;

/**
 * Import statements for the dispatcher class
 *
 * These imports bring in the necessary components for the dispatcher's functionality:
 * - Base classes (www) for inheritance
 * - Router component for request mapping
 * - System utilities for general functionality
 * - Error classes for structured error handling
 * - Process management for application registration
 * - Path constants for configuration loading
 */

use system;
use system\errors;
use arachi\services\dispatchers\apps\www;
use arachi\services\routers\router;
use const arachi\config\path\DIR_SRC_ETC;
use const local\config\path\DIR;
/**
 * WWW Apps Dispatcher Class for Arachi Framework
 *
 * This file defines the `dispatcher` class, which is responsible for handling
 * web application-level requests within the Arachi framework. It extends the base
 * `www` class and orchestrates the entire request lifecycle, from loading
 * configurations and routing to executing the appropriate application handler.
 *
 * @package Arachi
 * @subpackage Services.Dispatchers.Apps.Www
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use const local\config\path\DIR_ETC;

/**
 * WWW Application Dispatcher Class
 *
 * This class extends the abstract `www` dispatcher and provides the concrete
 * implementation for dispatching web requests to the correct application handler.
 * It manages the loading of routes and resources, uses a router to map URLs to
 * applications, and registers applications as system processes.
 */
class dispatcher
    extends www {

    /**
     * Dispatches incoming requests to the appropriate application handlers.
     *
     * This method represents the core of the request/response flow in the Arachi framework.
     * It orchestrates the loading of configurations, routing, application execution,
     * and process registration. It ensures that each request is handled by the correct
     * application component based on predefined rules.
     *
     * REQUEST PROCESSING FLOW:
     * ======================
     * 1. CONFIGURATION LOADING:
     *    - Load routes configuration (routes.cfg.php) defining URL patterns → app mappings.
     *    - Load resources configuration (resources.cfg.php) with service/database settings.
     *    - Configurations are loaded from local directory first, with framework defaults as fallback.
     *
     * 2. ROUTING:
     *    - Instantiate the router component to handle URL mapping.
     *    - Match current HTTP request against configured route patterns.
     *    - Determine the appropriate application handler based on the matching route.
     *
     * 3. APPLICATION EXECUTION:
     *    - For non-Arachi apps: Include the specified file and execute directly.
     *    - For Arachi apps: Register the application with the process system and execute.
     *
     * 4. PROCESS REGISTRATION:
     *    The application is registered as three types of processes:
     *    - Controller: Handles business logic and request processing.
     *    - Resource Provider: Supplies resources like database connections.
     *    - Input Provider: Handles request data validation and sanitization.
     *
     * 5. RESPONSE GENERATION:
     *    - The application's execute() method handles request processing.
     *    - Application generates and sends appropriate HTTP response.
     *
     * ERROR HANDLING:
     * ==============
     * Throughout this flow, errors are handled with structured error objects:
     * - Critical errors (crit): Fatal errors that prevent further processing.
     * - Standard errors (error): Non-fatal errors that might allow alternate paths.
     * 
     * @return errors|bool Returns TRUE on successful dispatch, or an error object on failure.
     */
    public function dispatch(): errors|bool {

        /* 
        // This commented-out block shows a potential check for a defined constant.
        // If the constant `\local\config\path\DIR_ETC` were not defined, a critical error would be returned.
        if(!defined('\\local\\config\\path\\DIR_ETC')) {
            return new \system\errors\crit(['message' => "The constant: '\\local\\config\\path\\DIR_ETC' not defined."]);
        }
        */

        // Load local routes configuration. This file maps URLs to apps.
        if(!($h_routes = include_once($route_cfg = DIR_ETC . '/routes.cfg.php'))) {
            return errors\crit::create(message: "Cannot load routes: '$route_cfg'.");
        }
        
        // Load local resources configuration. This file defines services and other dependencies.
        // It first checks for a local `resources.cfg.php` and falls back to a framework default.
        if(!(is_file(DIR_ETC . '/resources.cfg.php') and $h_resources = include_once(DIR_ETC . '/resources.cfg.php'))) {
            if(FALSE === ($h_resources = include_once($resource_cfg = DIR_SRC_ETC . '/local/resources.cfg.php'))) {
                return errors\crit::create(message: "Cannot load resource cfg: '$resource_cfg'.");
            }
        }

        // Instantiate the router component to handle URL matching.
        $o_router = new router;
        //system::request_sevice(type: 'routers', name: 'router');

        // Map the incoming request to an application based on the loaded routes.
        if(system\errors::is_error($o_app = $o_router->route(h_routes: $h_routes))) {
            return $o_app; // If routing fails, return the error object. 
        } 

        // Handle non-Arachi applications (e.g., legacy scripts or simple PHP files).
        if(!is_object($o_app)) {
            $app = DIR . "/$o_app"; // Construct the full path to the non-Arachi application file.
            if(!include($app)) {
                return errors\error::create(message: "Cannot include non-arachi app '$app'.");
            }
            return TRUE; // Non-Arachi app included successfully.
        }

        // Register the application object with the system's process manager.
        // This allows other parts of the framework to access the active application
        // as a controller, resource provider, and input provider.
        system::register(type: 'process', name: 'controller', value: $o_app);
        system::register(type: 'process', name: 'resource_provider', value: $o_app);
        system::register(type: 'process', name: 'input_provider', value: $o_app);

        // Execute the application's main logic.
        $o_app->execute();

        return TRUE; // Application dispatched and executed successfully.
    }
}
