<?php
namespace arachi\apps;

use arachi\apps;
use arachi\capabilities\HTTP\contracts;
use arachi\capabilities\HTTP\implementations;
use arachi\system;
use arachi\system\errors;
use arachi\system\errors\crit;
use arachi\system\summaries\summary;

abstract class WWW
    extends apps
    implements contracts {

    use implementations;

    /**
     * Complete HTTP Response
     *
     * Completes the HTTP response by setting the response code, headers, and content.
     * Returns TRUE on success, an array of headers, or an error object if any step fails.
     * This method is called after task execution to finalize the HTTP response.
     *
     * @param array{
     *   o_task: \arachi\tasks\WWW
     * } $h_params Parameters containing the task object
     * @return bool|array<int, string>|errors TRUE on success, array of headers, or error object on failure
     */
    protected function _complete(
        array $h_params = [],
    ): bool|array|errors {

        $o_task = $h_params['o_task'];

        //Set HTTP response code
        if(empty($HTTP_response_code = $o_task->HTTP_get_response_code())) {
            return new crit(message: 'HTTP response code is not set by a task.');
        }
        $this->_HTTP_set_response_code(code: $HTTP_response_code);

        //Set HTTP headers
        if(!empty($a_HTTP_headers = $o_task->HTTP_get_header())) {
            $this->_HTTP_set_header(a_headers: $a_HTTP_headers);
        }

        //Set HTTP content
        $content = $o_task->HTTP_get_content();
        $this->_HTTP_set_content($content);

        //Dispatch HTTP headers
        $this->_HTTP_dispatch_header();

        //Dispatch content.
        $this->_HTTP_dispatch_content();

        //Write summary
        summary::write(o_obj: $this, message: 'HTTP code: ' . http_response_code());
        summary::write(o_obj: $this, message: 'HTTP headers: ' . implode(', ', headers_list()));

        return TRUE;
    }

    /**
     * Implement the application
     *
     * Executes the task and returns the result.
     *
     * @param array{
     *   o_task: \arachi\tasks\WWW
     * } $h_params Parameters containing the task object
     * @return array{
     *   return: bool,
     *   h_params: array{
     *     o_task: \arachi\tasks\WWW
     *   }
     * }|errors Result of task execution or error object
     */
    protected function _implement(
        array $h_params = [],
    ): array|errors {

        $o_task = $h_params['o_task'];

        //Execute the task.
        if(system::is_error($this->_execute_task(o_task: $o_task))) {
            return new crit(message: 'Failed to execute a task.');
        }

        return ['return' => TRUE, 'h_params' => ['o_task' => $o_task]];
    }

    /**
     * Initialize the application
     *
     * Sets up the application environment and configuration.
     *
     * @param array<string, mixed> $h_params Initialization parameters
     * @return array{
     *   return: bool,
     *   h_params: array{
     *     h_configs: array<string, mixed>
     *   }
     * }|errors Initialization result or error object
     */
    protected function _initialize(
        array $h_params = [],
    ): array|errors {

        //Get app level config.
        $h_app_config = $this->_get_config();

        //Get environment this app is running in.
        $environment = $this->_get_environment(h_configs: $h_app_config);

        //$this->set_output(['output' => 'environment', 'value' => $environment]);
        summary::write(o_obj: $this, message: "Environment: $environment");

        //merge configs
        $h_config = $this->_merge_config(
            environment: $environment,
            h_app_config: $h_app_config
        );

        /*
        //Merge inputs
        $h_inputs = $this->_override_inputs(
            [
                'environment' => $environment,
                'h_configs' => $h_configs
            ]
        );
        $this->set_input(['value' => $h_inputs]);

        //Merge resources
        $h_resources = $this->_override_resources(
            [
                'environment' => $environment,
                'h_configs' => $h_configs
            ]
        );
        */

        //$this->set_output(['output' => 'h_configs', 'value' => $h_config]);
        //$this->set_input(['value' => $h_config['h_inputs'] ?? []]);
        $this->set_resource(value: $h_config['h_resources'] ?? []);

        return ['return' => TRUE, 'h_params' => ['h_configs' => $h_config]];
    }

    /**
     * Prepare the application
     *
     * Prepares the task for execution.
     *
     * @param array{
     *   h_configs: array<string, mixed>
     * } $h_params Parameters containing configuration
     * @return array{
     *   return: bool,
     *   h_params: array{
     *     o_task: \arachi\tasks\WWW
     *   }
     * }|errors Preparation result or error object
     */
    protected function _prepare(
        array $h_params = [],
    ): array|errors {

        //$this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        //Get task object.
        $o_task = $this->_get_task(h_configs: $h_params['h_configs']);
        if(system::is_error($o_task)) {
            return new crit(message: 'Cannot get a task object.');
        }
        summary::write(o_obj: $this, message: 'Task: ' . get_class($o_task));

        return ['return' => TRUE, 'h_params' => ['o_task' => $o_task]];
    }
}