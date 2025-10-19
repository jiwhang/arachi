<?php
declare(strict_types=1);
/**
 * Arachi WWW Application Base Class
 * =================================
 *
 * This file defines the abstract base class for all web (WWW) applications
 * within the Arachi framework. It extends the core `arachi\apps` class and
 * integrates HTTP and templating capabilities, providing a structured lifecycle
 * for web request processing.
 *
 * @package arachi\apps
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
namespace arachi\apps;

use arachi\apps;
use system;
use system\errors;
use system\summaries\summary;
use arachi\capabilities;

/**
 * Abstract Base Class for Web Applications
 *
 * This class provides the foundational structure and common functionalities
 * for web-based applications in the Arachi framework. It orchestrates the
 * application lifecycle, from initialization and preparation to execution
 * and completion of HTTP responses, leveraging HTTP and templating traits.
 */
abstract class www
    extends apps
    implements
        capabilities\http\contracts,
        capabilities\www\templating\contracts {

    use capabilities\http\implementations;
    use capabilities\www\templating\implementations;

    /**
     * Initializes the application environment and configuration.
     *
     * This is the first phase of the application lifecycle. It loads application-level
     * configurations, determines the current environment, merges settings, and sets up
     * resources and template metadata.
     *
     * @param array<string, mixed> $h_params Initialization parameters that can influence the setup.
     * @return array{
     *   return: bool,
     *   h_params: array{
     *     h_configs: array<string, mixed>
     *   }
     * }|errors Returns an array indicating success and updated parameters, or an error object on failure.
     */
    protected function _initialize(
        array $h_params = [],
    ): array|errors {

        // Retrieve application-level configuration settings.
        $h_app_config = $this->_get_config();

        // Determine the current operating environment based on application configurations.
        $environment = $this->_get_environment(h_configs: $h_app_config);

        // Example of setting output for debugging: $this->set_output(['output' => 'environment', 'value' => $environment]);
        // Record the determined environment in the summary for profiling/logging.
        system::write_summary(o_obj: $this, message: "Environment: $environment");

        // Merge environment-specific configurations with the base application configuration.
        $h_config = $this->_merge_config(
            environment: $environment,
            h_app_config: $h_app_config
        );

        /*
        // The following blocks are commented out but represent potential future or alternative
        // logic for merging inputs and resources based on environment or other configurations.

        // Merge inputs: Overrides or extends default input parameters based on environment.
        $h_inputs = $this->_override_inputs(
            [
                'environment' => $environment,
                'h_configs' => $h_configs
            ]
        );
        $this->set_input(['value' => $h_inputs]);

        // Merge resources: Overrides or extends default resource definitions based on environment.
        $h_resources = $this->_override_resources(
            [
                'environment' => $environment,
                'h_configs' => $h_configs
            ]
        );
        */

        // Example of setting output for debugging: $this->set_output(['output' => 'h_configs', 'value' => $h_config]);
        // Example of setting input for debugging: $this->set_input(['value' => $h_config['h_inputs'] ?? []]);
        // Set application resources based on the merged configuration.
        $this->set_resource(value: $h_config['h_resources'] ?? []);

        // Set Template (TPL) metadata if not already defined.
        // This determines the base path for loading template files for the current application.
        if(empty($h_tpl = $this->get_meta(meta: 'h_tpl'))) {
            $h_tpl = [
                'path' => str_replace('\\', '/', __CLASS__), // Default template path based on class namespace.
            ];
            $this->set_meta(meta: 'h_tpl', value: $h_tpl);
        }

        return ['return' => TRUE, 'h_params' => ['h_configs' => $h_config]];
    }

    /**
     * Prepares the application task for execution.
     *
     * This phase typically involves retrieving and setting up the specific task
     * object that will handle the current request, based on the loaded configurations.
     *
     * @param array{
     *   h_configs: array<string, mixed>
     * } $h_params Parameters containing configuration, including merged application settings.
     * @return array{
     *   return: bool,
     *   h_params: array{
     *     o_task: \arachi\tasks\www
     *   }
     * }|errors Returns an array indicating success and the task object, or an error object on failure.
     */
    protected function _prepare(
        array $h_params = [],
    ): array|errors {

        // Example of parameter validation: //$this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        // Retrieve the task object responsible for handling the current request.
        $o_task = $this->_get_task(h_configs: $h_params['h_configs']);
        if(system::is_error($o_task)) {
            // If task retrieval fails, return a critical error.
            return errors\crit::create(message: 'Failed to retrieve application task during the prepare phase. The _get_task method returned an error.');
        }
        // Record the loaded task in the summary for profiling/logging.
        system::write_summary(o_obj: $this, message: 'Task: ' . get_class($o_task));

        return ['return' => TRUE, 'h_params' => ['o_task' => $o_task]];
    }

    /**
     * Implements (executes) the main logic of the application task.
     *
     * This phase involves running the selected task, which performs the core
     * business logic and generates the raw response data.
     *
     * @param array{
     *   o_task: \arachi\tasks\www
     * } $h_params Parameters containing the task object to be executed.
     * @return array{
     *   return: bool,
     *   h_params: array{
     *     o_task: \arachi\tasks\www
     *   }
     * }|errors Returns an array indicating success and the task object, or an error object on failure.
     */
    protected function _implement(
        array $h_params = [],
    ): array|errors {

        $o_task = $h_params['o_task'];

        // Execute the task's main logic.
        if(system::is_error($this->_execute_task(o_task: $o_task))) {
            // If task execution fails, return a critical error.
            return errors\crit::create(message: 'The application task ' . get_class($o_task) . ' failed to execute during the \'implement\' phase.');
        }

        return ['return' => TRUE, 'h_params' => ['o_task' => $o_task]];
    }

    /**
     * Completes the HTTP response by setting headers and content.
     *
     * This final phase prepares and sends the HTTP response to the client.
     * It retrieves the HTTP status code and headers from the executed task,
     * sets them, and then dispatches the content.
     *
     * @param array{
     *   o_task: \arachi\tasks\www
     * } $h_params Parameters containing the task object from which to retrieve response data.
     * @return bool|array<int, string>|errors Returns TRUE on success, an array of headers if applicable, or an error object on failure.
     */
    protected function _complete(
        array $h_params = [],
    ): bool|array|errors {

        $o_task = $h_params['o_task'];

        // Retrieve and set the HTTP response code from the task.
        if(empty($http_response_code = $o_task->http_get_response_code())) {
            // If no response code is set by the task, return a critical error.
            return errors\crit::create(message: 'The task ' . get_class($o_task) . ' did not set an HTTP response code before the \'complete\' phase.');
        }
        $this->_http_set_response_code(code: $http_response_code);

        // Retrieve and set HTTP headers from the task, if any are provided.
        if(!empty($a_http_headers = $o_task->http_get_header())) {
            $this->_http_set_header(a_headers: $a_http_headers);
        }

        // Retrieve and set the HTTP content from the task.
        $content = $o_task->http_get_content();
        $this->_http_set_content($content);

        // Dispatch (send) the collected HTTP headers to the client.
        $this->_http_dispatch_header();

        // Dispatch (send) the generated content to the client.
        $this->_http_dispatch_content();

        // Record the final HTTP status code and headers in the summary for profiling/logging.
        system::write_summary(o_obj: $this, message: 'http code: ' . http_response_code());
        system::write_summary(o_obj: $this, message: 'http headers: ' . implode(', ', headers_list()));

        return TRUE;
    }
}
