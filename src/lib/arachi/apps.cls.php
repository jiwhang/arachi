<?php
declare(strict_types=1);
namespace arachi;

use arachi;
use arachi\system\errors;
use arachi\tasks\www;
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
 *     pattern: string,       //URL pattern to match
 *     task: string,          //Task class to instantiate
 *     method?: string,       //HTTP method requirement
 *     content_type?: string, //Required Content-Type header
 *     conditions?: array     //Additional matching conditions
 *   }>,
 *   
 *   //Environment-specific configuration
 *   h_environments?: array{
 *     //Environment routing rules
 *     h_routes?: array<string, array{
 *       pattern?: string,
 *       controller?: string,
 *       conditions?: array
 *     }>,
 *     
 *     //Environment-specific overrides
 *     development?: array,
 *     testing?: array,
 *     production?: array
 *   },
 *   
 *   //Resource definitions
 *   h_resources?: array,
 *   
 *   //Input processing configuration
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
 * @see \arachi\tasks\www Tasks that applications can execute
 * @see \arachi\capabilities\executable\contracts For the execution lifecycle interface
 */
/**
 * Abstract Base Class for Application Components
 *
 * This class serves as the foundational parent for all application-related classes
 * in the Arachi framework. It extends the core `arachi` class and implements
 * `capabilities\executable\contracts`, providing a structured lifecycle for
 * web applications, including configuration management, environment detection,
 * and task execution.
 */
abstract class apps
    extends arachi
    implements capabilities\executable\contracts {

    use capabilities\executable\implementations;

    /*
    // The `_get_domain_config` method (commented out) would typically be used to load
    // configuration files specific to a domain or sub-application. It iterates through
    // domain paths and includes corresponding configuration files, handling errors if any fail to load.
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
     * Executes a web task object through its defined lifecycle.
     *
     * This method is responsible for initiating the execution of a `www` task.
     * It calls the task's `execute()` method, which orchestrates the task's
     * internal phases, and then checks the result to determine success or failure.
     *
     * @param www $o_task The web task object to execute.
     * @return errors|bool TRUE on successful execution, or an error object on failure.
     * @see \arachi\tasks\www::execute() For the task execution implementation.
     */
    protected function _execute_task(
        www $o_task,
    ): errors|bool {

        // Call the task's execute method to run its defined phases.
        if($o_task->execute() !== TRUE) {
            // If the task execution returns anything other than TRUE, it indicates a failure.
            return errors\error::create(message: 'A task failed to execute.');
        }

        return TRUE; // Task executed successfully.
    }

    /**
     * Loads the configuration file for the current application.
     *
     * This method constructs the path to the application's configuration file
     * (e.g., `app_name.cfg.php`) based on the application's path within the project
     * structure. It then attempts to include this file, returning its contents
     * as an associative array.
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
     * }
     * @throws crit If the configuration file cannot be loaded.
     * @see get_path() For determining the application's path.
     */
    protected function _get_config(): errors|array {

        // Construct the full path to the application's configuration file.
        $config_file = DIR . '/' . $this->get_path() . '.cfg.php';

        // Attempt to include the configuration file. If inclusion fails, return a critical error.
        if(!($h_configs = include_once($config_file))) {
            return errors\crit::create(message: "Cannot include config file: '$config_file'");
        }

        return $h_configs; // Return the loaded configuration array.
    }

    /**
     * Determines the current application environment.
     *
     * This method detects the active environment (e.g., 'development', 'testing',
     * 'production') by using routing rules defined in the application's configuration.
     * It leverages a router to match the current request against environment-specific
     * patterns, allowing for dynamic environment detection.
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
     * } $h_configs The application configuration array, expected to contain environment definitions.
     * @return string|errors The string identifier of the detected environment on success, or an error object on failure.
     * @throws crit If environments are not defined in the configuration or cannot be determined.
     */
    protected function _get_environment(
        array $h_configs = [],
    ): string|errors {

        // Verify that environment definitions exist in the configuration.
        if(empty($h_configs['h_environments'])) {
            return errors\crit::create(message: 'No environments are defined.');
        }

        // Verify that environment routing rules exist within the environment definitions.
        if(empty($h_configs['h_environments']['h_routes'])) {
            return errors\crit::create(message: 'No environment routes are available');
        }

        // Instantiate a router component to handle environment-specific routing.
        $o_router = $this->get_object(cls: '\arachi\helpers\routers\router'); 
        // The commented-out line below shows an alternative way to get the router object from resources.
        //Legacy approach: $this->get_resource_object(['type' => 'helpers/routers']);

        // Use the router to match the current request against environment routing rules.
        if(errors::is_error(
            $environment = $o_router->route(h_routes: $h_configs['h_environments']['h_routes']))
        ) {
            return errors\crit::create(message: 'Cannot map a route to an environment');
        }

        return $environment; // Return the detected environment identifier.
    }

    /*
    // The `_override_resources` method (commented out) would typically merge application resources
    // with environment-specific resource overrides. This allows environments to define or
    // modify resources (e.g., database connections) without altering the base application configuration.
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
        
        // h_resources override: environment > app. Environment-specific resources take precedence.
        $h_resources = $h_params['h_configs']['h_resources'] ?? [];

        // If environment-level h_resources exist, merge them recursively with the base resources.
        if(!empty($h_params['h_configs']['h_environments'][$h_params['environment']]['h_resources'])) {
            $h_resources = array_replace_recursive($h_resources, $h_params['h_configs']['h_environments'][$h_params['environment']]['h_resources']);
        }

        return $h_resources;
    }

    // The `_override_inputs` method (commented out) would typically merge application input
    // configurations with environment-specific input overrides. This allows environments to define or
    // modify input validation rules or default values.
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

        // h_inputs override: environment > app. Environment-specific inputs take precedence.
        $h_inputs = empty($h_params['h_configs']['h_inputs']) ? [] : $h_params['h_configs']['h_inputs'];

        // If environment-level h_inputs exist, merge them recursively with the base inputs.
        if(!empty($h_params['h_configs']['h_environments'][$h_params['environment']]['h_inputs'])) {
            $h_inputs = array_replace_recursive($h_inputs, $h_params['h_configs']['h_environments'][$h_params['environment']]['h_inputs']);
        }

        return $h_inputs;
    }
    */

    /**
     * Resolves the appropriate task for the current request.
     *
     * This method maps the incoming request to a specific task (controller) using
     * the routing rules defined in the application's configuration. It instantiates
     * and returns the task object responsible for handling the request.
     *
     * @param array{h_routes?: array<string, array{pattern: string, task: string, method?: string, content_type?: string, conditions?: array<string, mixed>}>} $h_configs Application configuration containing task route definitions.
     * @return errors|tasks An instantiated task object on successful routing, or an error object on failure.
     * @throws error If task routes are not defined or no route matches the current request.
     */
    protected function _get_task(
        array $h_configs = [],
    ): errors|tasks {

        // Verify that task routing rules exist in the configuration.
        if(empty($h_configs['h_routes'])) {
            return errors\error::create(message: 'No task routes are defined.');
        }

        // Obtain a router object from the resource system to perform route matching.
        $o_router = $this->get_resource_object(type: 'helpers/routers');

        // Use the router to match the current request against the defined task routes.
        if(errors::is_error($o_task = $o_router->route(h_routes: $h_configs['h_routes']))) {
            return errors\error::create(message: 'Cannot map a route to a task.');
        }

        return $o_task; // Return the instantiated task object that will handle the request.
    }

    /**
     * Merges application and environment configurations to create a unified configuration.
     *
     * This method implements a hierarchical configuration system where environment-specific
     * settings take precedence over base application defaults. Array values are merged
     * recursively, allowing for granular overrides.
     *
     * CONFIGURATION HIERARCHY:
     * ======================
     * The configuration merging follows this precedence (highest priority first):
     * 1. Environment-specific configuration (from `h_environments[$environment]`)
     * 2. Base application configuration (the root level of `h_app_config`)
     *
     * MERGING BEHAVIOR:
     * - Array values are merged recursively using `array_replace_recursive()`.
     * - This allows environment configuration to selectively override specific
     *   nested properties while inheriting others from the base configuration.
     * - Scalar values in the environment configuration completely replace their
     *   counterparts in the base configuration.
     *
     * @param string $environment The environment identifier (e.g., 'development', 'production').
     * @param array{h_routes?: array, h_environments?: array<string, array>, h_resources?: array, h_inputs?: array} $h_app_config The base application configuration array.
     * @return array{h_routes?: array, h_environments?: array<string, array>, h_resources?: array, h_inputs?: array} The merged configuration with environment-specific overrides applied.
     */
    protected function _merge_config(
        string $environment,
        array  $h_app_config = [],
    ): array {

        /*
        // LEGACY APPROACH WITH DOMAIN CONFIGS (preserved for reference)
        // This commented-out block shows a previous implementation that included domain-level
        // configuration as an additional layer in the hierarchy. It would merge domain-specific
        // configurations before merging application and environment configurations.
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

        // Merge the base application configuration with environment-specific overrides.
        // Environment settings take precedence over application defaults.
        $h_merged_config = array_replace_recursive($h_app_config, $h_app_config['h_environments'][$environment] ?? []);

        // Optionally remove the 'h_environments' section from the merged configuration
        // to avoid confusion or redundant data in the final config. This is commented
        // out as it may be needed in some contexts.
        //unset($h_merged_config['h_environments']);

        return $h_merged_config; // Return the final merged configuration array.
    }

    /*
    // The `_prepare_task` method (commented out) would typically be used to prepare
    // a task object before its execution. This might involve injecting inputs,
    // resources, or setting metadata on the task instance.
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