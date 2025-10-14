<?php
declare(strict_types=1);
namespace arachi\apps;

use arachi\apps;
use arachi\system;
use arachi\system\errors;
use arachi\system\summaries\summary;
use arachi\capabilities;

abstract class www
    extends apps
    implements
        capabilities\http\contracts,
        capabilities\www\templating\contracts {

    use capabilities\http\implementations;
    use capabilities\www\templating\implementations;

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

        //Set TPL
        if(empty($h_tpl = $this->get_meta(meta: 'h_tpl'))) {
            $h_tpl = [
                'path' => str_replace('\\', '/', __CLASS__),
            ];
            $this->set_meta(meta: 'h_tpl', value: $h_tpl);
        }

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
     *     o_task: \arachi\tasks\www
     */
    protected function _prepare(
        array $h_params = [],
    ): array|errors {

        //$this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        //Get task object.
        $o_task = $this->_get_task(h_configs: $h_params['h_configs']);
        if(system::is_error($o_task)) {
            return errors\crit::create(message: 'Failed to retrieve application task during the prepare phase. The _get_task method returned an error.');
        }
        summary::write(o_obj: $this, message: 'Task: ' . get_class($o_task));

        return ['return' => TRUE, 'h_params' => ['o_task' => $o_task]];
    }

    /**
     * Implement the application
     *
     * Executes the task and returns the result.
     *
     * @param array{
     *   o_task: \arachi\tasks\www
     * } $h_params Parameters containing the task object
     * @return array{
     *   return: bool,
     *   h_params: array{
     *     o_task: \arachi\tasks\www
     *   }
     * }|errors Result of task execution or error object
     */
    protected function _implement(
        array $h_params = [],
    ): array|errors {

        $o_task = $h_params['o_task'];

        //Execute the task.
        if(system::is_error($this->_execute_task(o_task: $o_task))) {
            return errors\crit::create(message: 'The application task ' . get_class($o_task) . ' failed to execute during the \'implement\' phase.');
        }

        return ['return' => TRUE, 'h_params' => ['o_task' => $o_task]];
    }

    /**
     * Complete HTTP Response
     *
     * Completes the HTTP response by setting the response code, headers, and content.
     * Returns TRUE on success, an array of headers, or an error object if any step fails.
     * This method is called after task execution to finalize the HTTP response.
     *
     * @param array{
     *   o_task: \arachi\tasks\www
     * } $h_params Parameters containing the task object
     * @return bool|array<int, string>|errors TRUE on success, array of headers, or error object on failure
     */
    protected function _complete(
        array $h_params = [],
    ): bool|array|errors {

        $o_task = $h_params['o_task'];

        //Set http response code
        if(empty($http_response_code = $o_task->http_get_response_code())) {
            return errors\crit::create(message: 'The task ' . get_class($o_task) . ' did not set an HTTP response code before the \'complete\' phase.');
        }
        $this->_http_set_response_code(code: $http_response_code);

        //Set http headers
        if(!empty($a_http_headers = $o_task->http_get_header())) {
            $this->_http_set_header(a_headers: $a_http_headers);
        }

        //Set http content
        $content = $o_task->http_get_content();
        $this->_http_set_content($content);

        //Dispatch http headers
        $this->_http_dispatch_header();

        //Dispatch content.
        $this->_http_dispatch_content();

        //Write summary
        summary::write(o_obj: $this, message: 'http code: ' . http_response_code());
        summary::write(o_obj: $this, message: 'http headers: ' . implode(', ', headers_list()));

        return TRUE;
    }
}