<?php
namespace arachi;

use arachi;
use arachi\capabilities\executable\contracts;
use arachi\capabilities\executable\implementations;
use arachi\system\errors;
use arachi\system\errors\crit;
use arachi\system\errors\error;
use arachi\tasks\WWW;
use const local\config\path\DIR;

/**
 * Application Base Class for Arachi Framework
 * ==========================================
 *
 * This abstract class provides the foundation for all application components in the Arachi framework.
 * It extends the core arachi class and implements executable capabilities to provide a structured
 * execution lifecycle for web applications.
 *
 * APPLICATION ARCHITECTURE:
 * ======================
 * The Arachi application architecture follows a hierarchical model:
 * - Applications: Top-level components that handle request routing and environment detection
 * - Tasks: Executable units within applications that implement specific functionality
 * - Operations: Individual actions that tasks can perform during execution
 *
 * ENVIRONMENT SUPPORT:
 * ==================
 * Applications support multiple environments (development, testing, production) with:
 * - Environment-specific configuration settings
 * - Environment detection based on request attributes
 * - Configuration inheritance where environment settings override application defaults
 *
 * CONFIGURATION MANAGEMENT:
 * ======================
 * Applications load and manage configuration from multiple sources:
 * - Base application configuration (app.cfg.php)
 * - Environment-specific configuration overrides
 * - Route definitions for mapping requests to tasks
 * - Resource definitions for services and dependencies
 *
 * CONFIG ARRAY STRUCTURE:
 * =====================
 * ```php
 * array{
 *   // Route definitions for mapping requests to tasks
 *   h_routes?: array<string, array{
 *     pattern: string,       // URL pattern to match
 *     task: string,          // Task class to instantiate
 *     method?: string,       // HTTP method requirement (GET, POST, etc.)
 *     content_type?: string, // Required Content-Type header
 *     conditions?: array     // Additional matching conditions
 *   }>,
 *   
 *   // Environment-specific configuration
 *   h_environments?: array{
 *     // Environment routing rules
 *     h_routes?: array<string, array{
 *       pattern?: string,     // Pattern to match environment
 *       controller?: string,  // Environment identifier
 *       conditions?: array    // Additional conditions
 *     }>,
 *     
 *     // Environment-specific overrides
 *     development?: array,    // Development environment settings
 *     testing?: array,        // Testing environment settings
 *     production?: array      // Production environment settings
 *   },
 *   
 *   // Resource definitions
 *   h_resources?: array,
 *   
 *   // Input processing configuration
 *   h_inputs?: array
 * }
 * ```
 *
 * ROUTING SYSTEM:
 * =============
 * The routing system maps incoming requests to the appropriate task based on:
 * - URL patterns (path, host, query parameters)
 * - Regular expression matching rules
 * - Content type and request method conditions
 *
 * EXECUTION LIFECYCLE:
 * ==================
 * 1. Environment Detection: Determine which environment configuration to use
 * 2. Configuration Loading: Load and merge application and environment configs
 * 3. Task Resolution: Map the request to a specific task using the router
 * 4. Task Execution: Initialize and execute the selected task
 * 5. Response Generation: Generate and return the appropriate response
 *
 * @package Arachi
 * @subpackage Applications
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 * @see \arachi\tasks\WWW Tasks that applications can execute
 * @see \arachi\capabilities\executable\contracts For the execution lifecycle interface
 */
abstract class apps
    extends arachi
    implements contracts {

    use implementations;

    /*
        protected function _get_domain_config(
            array $h_params = [],
            array $h_args = []
        ) {

            $a_paths = $this->arachi_get_domain_path(['want' => 'array']);
            $ah_configs = [];
            foreach($a_paths as $path) {
                $config_file = \local\config\path\DIR_BASE . "/$path.cfg.php";
                if(FALSE === ($ah_configs[] = include_once($config_file))) {
                    return new \arachi\system\errors\crit(['message' => "Cannot include domain config file: '$config_file'"]);
                }
            }

            return $ah_configs;
        }
    */

    /**
     * Execute a web task
     *
     * Runs a WWW task object through its execution lifecycle and handles any errors.
     * This method is responsible for the task execution phase of the application
     * lifecycle, where the actual request processing occurs.
     *
     * The execution process follows these steps:
     * 1. Call the task's execute() method, which triggers its execution lifecycle
     * 2. Check the execution result to determine success or failure
     * 3. Return a success indicator or error object based on the result
     *
     * @param WWW $o_task The web task object to execute
     * @return errors|bool TRUE on successful execution, or an error object on failure
     * @see \arachi\tasks\WWW::execute() For the task execution implementation
     */
    protected function _execute_task(
        WWW $o_task,
    ): errors|bool {

        // Execute the task through its execution lifecycle
        if($o_task->execute() !== TRUE) {
            return new error(message: 'A task failed to execute.');
        }

        return TRUE;
    }

    /**
     * Load application configuration
     *
     * Loads the configuration file for the current application based on its path.
     * The configuration file contains application settings, route definitions,
     * environment configurations, and resource mappings.
     *
     * The application path is obtained through the get_path() method, which
     * returns the relative path of the application within the project structure.
     * This path is used to locate the corresponding configuration file.
     *
     * Configuration Format:
     * - h_routes: Route definitions for mapping requests to tasks
     * - h_environments: Environment-specific configuration overrides
     * - h_resources: Resource definitions (databases, services, etc.)
     * - h_inputs: Input processing rules and defaults
     *
     * @return errors|array{
     *     h_routes?: array<string, array{
     *         pattern: string,
     *         task: string,
     *         method?: string,
     *         content_type?: string,
     *         conditions?: array
     *     }>,
     *     h_environments?: array{
     *         h_routes?: array<string, array{
     *             pattern?: string,
     *             controller?: string,
     *             conditions?: array
     *         }>,
     *         development?: array,
     *         production?: array,
     *         testing?: array
     *     },
     *     h_resources?: array,
     *     h_inputs?: array
     * } The loaded configuration array, or a critical error if loading fails
     * @throws crit If the configuration file cannot be loaded
     * @see get_path() For determining the application's path
     */
    protected function _get_config(): errors|array {

        // Construct the full path to the application's configuration file
        $config_file = DIR . '/' . $this->get_path() . '.cfg.php';

        // Attempt to load the configuration file
        if(!($h_configs = include_once($config_file))) {
            return new crit(message: "Cannot include config file: '$config_file'");
        }

        return $h_configs;
    }

    /**
     * Determine the current environment
     *
     * Detects which environment (development, testing, production, etc.) should
     * be used for the current request based on routing rules defined in the
     * application configuration.
     *
     * ENVIRONMENT DETECTION PROCESS:
     * ============================
     * 1. Validate that environments are defined in the configuration
     * 2. Verify that environment routing rules exist
     * 3. Use the router to match the current request against environment rules
     * 4. Return the matched environment identifier
     *
     * Environment routing typically uses server properties like hostname, IP address,
     * or request headers to determine which environment is active. For example:
     * - localhost or 127.0.0.1 might map to 'development'
     * - staging.example.com might map to 'testing'
     * - example.com might map to 'production'
     *
     * @param array{
     *     h_environments?: array{
     *         h_routes?: array<string, array{
     *             pattern?: string,
     *             controller?: string,
     *             action?: string,
     *             conditions?: array
     *         }>
     *     }
     * } $h_configs Application configuration array containing environment definitions
     * @return string|errors String environment identifier on success, error object on failure
     * @throws crit If environments are not defined or cannot be determined
     */
    protected function _get_environment(
        array $h_configs = [],
    ): string|errors {

        // Verify that at least one environment is defined
        if(empty($h_configs['h_environments'])) {
            return new crit(message: 'No environments are defined.');
        }

        // Check that environment routing rules exist
        if(empty($h_configs['h_environments']['h_routes'])) {
            return new crit(message: 'No environment routes are available');
        }

        // Instantiate the router component
        $o_router = $this->get_object(cls: '\arachi\helpers\routers\router'); 
        // Legacy approach: $this->get_resource_object(['type' => 'helpers/routers']);

        // Use the router to determine the environment based on routing rules
        if(system::is_error(
            $environment = $o_router->route(h_routes: $h_configs['h_environments']['h_routes']))
        ) {
            return new crit(message: 'Cannot map a route to an environment');
        }

        return $environment;
    }

    /*
    protected function _override_resources(
        array $h_params = [],
        array $h_args = [
            'environment' => [
                'required' => TRUE,
            ],
            'h_configs' => [
                'required' => TRUE,
            ],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);
        
        //h_resources override: environment > app
        $h_resources = $h_params['h_configs']['h_resources'] ?? [];

        //environment level h_resources exist.
        if(!empty($h_params['h_configs']['h_environments'][$h_params['environment']]['h_resources'])) {
            $h_resources = array_replace_recursive($h_resources, $h_params['h_configs']['h_environments'][$h_params['environment']]['h_resources']);
        }

        return $h_resources;
    }

    protected function _override_inputs(
        array $h_params = [],
        array $h_args = [
            'environment' => [
                'required' => TRUE,
            ],
            'h_configs' => [
                'required' => TRUE,
            ],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        //h_inputs override: environment > app
        $h_inputs = empty($h_params['h_configs']['h_inputs']) ? [] : $h_params['h_configs']['h_inputs'];

        //environment level h_inputs exist.
        if(!empty($h_params['h_configs']['h_environments'][$h_params['environment']]['h_inputs'])) {
            $h_inputs = array_replace_recursive($h_inputs, $h_params['h_configs']['h_environments'][$h_params['environment']]['h_inputs']);
        }

        return $h_inputs;
    }
    */

    /**
     * Resolve the appropriate task for the current request
     *
     * Maps the current request to a specific task using the routing rules
     * defined in the application configuration. The task is responsible for
     * handling the request and generating the appropriate response.
     *
     * TASK RESOLUTION PROCESS:
     * ======================
     * 1. Verify that task routing rules exist in the configuration
     * 2. Obtain a router object from the resource system
     * 3. Use the router to match the current request against task routes
     * 4. Return the instantiated task object that matches the route
     *
     * Task routing typically uses URL patterns, HTTP methods, and content types
     * to determine which task should handle the request. For example:
     * - GET /users might map to a UserListTask
     * - POST /users might map to a UserCreateTask
     * - GET /users/123 might map to a UserViewTask
     *
     * @param array{h_routes?: array<string, array{pattern: string, task: string, method?: string, content_type?: string, conditions?: array<string, mixed>}>} $h_configs Application configuration containing task route definitions
     * @return errors|tasks A task object on successful routing, or an error object on failure
     * @throws error If task routes are not defined or no route matches the current request
     */
    protected function _get_task(
        array $h_configs = [],
    ): errors|tasks {

        // Verify that task routing rules exist in the configuration
        if(empty($h_configs['h_routes'])) {
            return new error(message: 'No task routes are defined.');
        }

        // Obtain a router object from the resource system
        $o_router = $this->get_resource_object(type: 'helpers/routers');

        // Use the router to match the current request against task routes
        if(system::is_error($o_task = $o_router->route(h_routes: $h_configs['h_routes']))) {
            return new error(message: 'Cannot map a route to a task.');
        }

        // Return the instantiated task object that will handle the request
        return $o_task;
    }

    /**
     * Merge application and environment configurations
     *
     * Creates a unified configuration by merging the base application configuration
     * with environment-specific overrides. This implements a hierarchical configuration
     * system where environment settings take precedence over application defaults.
     *
     * CONFIGURATION HIERARCHY:
     * ======================
     * The configuration merging follows this precedence (highest priority first):
     * 1. Environment-specific configuration (from h_environments[$environment])
     * 2. Base application configuration (the root level of h_app_config)
     *
     * MERGING BEHAVIOR:
     * ===============
     * - Array values are merged recursively using array_replace_recursive()
     * - This allows environment configuration to selectively override specific
     *   nested properties while inheriting others from the base configuration
     * - Scalar values in the environment configuration completely replace their
     *   counterparts in the base configuration
     *
     * LEGACY APPROACH (COMMENTED):
     * ==========================
     * The commented code shows a previous implementation that included domain-level
     * configuration as an additional layer in the hierarchy. This approach is preserved
     * for reference but is not currently used.
     *
     * @param string $environment The environment identifier (e.g., 'development', 'production')
     * @param array{h_routes?: array, h_environments?: array<string, array>, h_resources?: array, h_inputs?: array} $h_app_config The base application configuration array
     * @return array{h_routes?: array, h_environments?: array<string, array>, h_resources?: array, h_inputs?: array} The merged configuration with environment-specific overrides applied
     */
    protected function _merge_config(
        string $environment,
        array  $h_app_config = [],
    ): array {

        /*
        // LEGACY APPROACH WITH DOMAIN CONFIGS (preserved for reference)
        //Merge domain configs
        $h_domain_config_merged = [];
        foreach($h_params['ah_domain_configs'] as $h_domain_config) {
            $h_domain_config_merged = array_replace_recursive($h_domain_config_merged, $h_domain_config);
        }

        //Merge app config with merged domain config.
        $h_merged_app_config = array_replace_recursive($h_domain_config_merged, $h_params['h_app_config']);

        //Merge env config with env config
        $h_merged_config = array_replace_recursive($h_merged_app_config, $h_params['h_app_config']['h_environments'][$h_params['environment']] ?? []);
        */

        // Merge the base application configuration with environment-specific overrides
        // Environment settings take precedence over application defaults
        $h_merged_config = array_replace_recursive($h_app_config, $h_app_config['h_environments'][$environment] ?? []);

        // Optionally remove the environments section from the merged config to avoid confusion
        // This is commented out as it may be needed in some contexts
        //unset($h_merged_config['h_environments']);

        return $h_merged_config;
    }

    /*
    protected function _prepare_task(
        array $h_params = [],
        array $h_args = [
            'o_task' => [
                'required' => TRUE,
            ],
            'h_inputs' => [
                'required' => TRUE,
            ],
            'h_resources' => [
                'required' => TRUE,
            ],
            'h_output' => [
                'required' => TRUE,
            ],
        ]
    ) {

        //$this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        //$h_params['o_task']->set_input(['value' => $h_params['h_inputs']]);
        //$h_params['o_task']->set_resource(['value' => $h_params['h_resources']]);
        //$h_params['o_task']->set_meta(['meta' => 'o_app', 'value' => $this]);

        return TRUE;
    }
    */
}
