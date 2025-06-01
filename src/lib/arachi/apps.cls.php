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
 * Application base class for Arachi framework
 *
 * Abstract base class for Arachi applications.
 * Extends the core arachi class and implements executable capabilities.
 * Provides application-specific functionality and task execution.
 * Serves as the foundation for all application components in the framework.
 *
 * @package Arachi
 * @subpackage Apps
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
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
     * Execute task
     *
     * Executes a WWW task and returns the result.
     * Returns TRUE on success or an error object if execution fails.
     *
     * @param WWW $o_task WWW task to execute
     * @return bool|errors TRUE on success or error object on failure
     */
    protected function _execute_task(
        WWW $o_task,
    ): errors|bool {

        //Execute the task
        if($o_task->execute() !== TRUE) {
            return new error(message: 'A task failed to execute.');
        }

        return TRUE;
    }

    /**
     * @return errors|array
     */
    protected function _get_config(): errors|array {

        $config_file = DIR . '/' . $this->get_path() . '.cfg.php';
        if(!($h_configs = include_once($config_file))) {
            return new crit(message: "Cannot include config file: '$config_file'");
        }

        return $h_configs;
    }

    /**
     * @param array $h_configs
     * @return string|errors
     */
    protected function _get_environment(
        array $h_configs = [],
    ): string|errors {

        //At least one environment available?
        if(empty($h_configs['h_environments'])) {
            return new crit(message: 'No environments are defined.');
        }

        //No environment routes are defined?
        if(empty($h_configs['h_environments']['h_routes'])) {
            return new crit(message: 'No environment routes are available');
        }

        $o_router = $this->get_object(cls: '\arachi\helpers\routers\router'); //$this->get_resource_object(['type' => 'helpers/routers']);

        //Route environment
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
     * @param array $h_configs
     * @return errors|tasks
     */
    protected function _get_task(
        array $h_configs = [],
    ): errors|tasks {

        //No task routes defined for this app
        if(empty($h_configs['h_routes'])) {
            return new error(message: 'No task routes are defined.');
        }

        $o_router = $this->get_resource_object(type: 'helpers/routers');

        //Try to map a route to a task.
        if(system::is_error($o_task = $o_router->route(h_routes: $h_configs['h_routes']))) {
            return new error(message: 'Cannot map a route to a task.');
        }

        return $o_task;
    }

    /**
     * @param string $environment
     * @param array $h_app_config
     * @return array
     */
    protected function _merge_config(
        string $environment,
        array  $h_app_config = [],
    ): array {

        /*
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

        $h_merged_config = array_replace_recursive($h_app_config, $h_app_config['h_environments'][$environment] ?? []);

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
