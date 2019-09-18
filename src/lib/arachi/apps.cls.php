<?php
namespace arachi;

/*
 *
 */
abstract class apps 
    extends \arachi
    implements \arachi\capabilities\executable\obligations {

    use \arachi\capabilities\executable\implementations;

/*
    protected $h_arachi_phases = [
        'initiation' => [
            'callback' => '_arachi_initialize',
            'status' => 'enabled',
            'result' => NULL,
            'h_params' => [],
            'h_store' => [],
        ],
        'authentication' => [
            'callback' => '_arachi_authenticate',
            'status' => 'enabled',
            'result' => NULL,
            'h_params' => [],
            'h_store' => [],
        ],
        'validation' => [
            'callback' => '_arachi_validate',
            'status' => 'enabled',
            'result' => NULL,
            'h_params' => [],
            'h_store' => [],
        ],
        'translation' => [
            'callback' => '_arachi_translate',
            'status' => 'enabled',
            'result' => NULL,
            'h_params' => [],
            'h_store' => [],
        ],
        'authorization' => [
            'callback' => '_arachi_authorize',
            'result' => NULL,
            'status' => 'enabled',
            'h_params' => [],
            'h_store' => [],
        ],
        'preparation' => [
            'callback' => '_arachi_prepare',
            'status' => 'enabled',
            'result' => NULL,
            'h_params' => [],
            'h_store' => [],
        ],
        'implementation' => [
            'callback' => '_arachi_implement',
            'status' => 'enabled',
            'result' => NULL,
            'h_params' => [],
            'h_store' => [],
        ],
        'build' => [
            'callback' => '_arachi_build',
            'status' => 'enabled',
            'result' => NULL,
            'h_params' => [],
            'h_store' => [],
        ],
        'completion' => [
            'callback' => '_arachi_complete',
            'status' => 'enabled',
            'result' => NULL,
            'h_params' => [],
            'h_store' => [],
        ],
        'cleanup' => [
            'callback' => '_arachi_cleanup',
            'status' => 'enabled',
            'result' => NULL,
            'h_params' => [],
            'h_store' => [],
        ],
    ];
*/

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

    protected function _get_config(
        array $h_params = [],
        array $h_args = []
    ) {

        
        $config_file = \local\config\path\DIR . '/' . $this->_get_path() . '.cfg.php';
        if(!($h_configs = include_once($config_file))) {
            return new \arachi\system\errors\crit(['message' => "Cannot include config file: '$config_file'"]);
        }

        return $h_configs;
    }

    protected function _get_environment(
        array $h_params = [],
        array $h_args = [
            'h_configs' => [
                'required' => TRUE,
            ],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        //At least one environment available?
        if(empty($h_params['h_configs']['h_environments'])) {
            return new \arachi\system\errors\crit(['message' => "No environments are defined."]);
        }

        //No environment routes are defined?
        if(empty($h_params['h_configs']['h_environments']['h_routes'])) {
            return new \arachi\system\errors\crit(['message' => "No environment routes are available"]);
        }

        $o_router = $this->get_object(['cls' => '\arachi\helpers\routers\router']); //$this->get_resource_object(['type' => 'helpers/routers']);

        //Route environment
        if(\arachi\system::system_is_error($environment = $o_router->route(['h_routes' => $h_params['h_configs']['h_environments']['h_routes']]))) {
            return new \arachi\system\errors\crit(['message' => "Cannot map a route to an environment"]);
        }

        return $environment;
    }
    
    protected function _merge_config(
        array $h_params = [],
        array $h_args = [
            /*
            'ah_domain_configs' => [
                'required' => TRUE,
                'default' => [], 
            ],
            */
            'h_app_config' => [
                'required' => TRUE,
                'default' => TRUE,
            ],
            'environment' => [
                'required' => TRUE,
            ],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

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

        $h_merged_config = array_replace_recursive($h_params['h_app_config'], $h_params['h_app_config']['h_environments'][$h_params['environment']] ?? []);
        unset($h_merged_config['h_environments']);

        return $h_merged_config;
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

    protected function _get_task(
        array $h_params = [],
        array $h_args = [
            'h_configs' => [
                'required' => TRUE,
            ],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        //No task routes defined for this app
        if(empty($h_params['h_configs']['h_routes'])) {
            return new \arachi\system\errors\warning(['message' => "No task routes are defined."]);
        }

        $o_router = $this->get_resource_object(['type' => 'helpers/routers']);

        //Try to map a route to a task.
        if(\arachi\system::system_is_error($o_task = $o_router->route(['h_routes' => $h_params['h_configs']['h_routes']]))) {
            return new \arachi\system\errors\crit(['message' => "Cannot map a route to a task."]);
        }

        return $o_task;
    }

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

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        //$h_params['o_task']->set_input(['value' => $h_params['h_inputs']]);
        //$h_params['o_task']->set_resource(['value' => $h_params['h_resources']]);
        //$h_params['o_task']->set_meta(['meta' => 'o_app', 'value' => $this]);
        
        return TRUE;
    }

    protected function _execute_task(
        array $h_params = [],
        array $h_args = [
            'o_task' => [
                'required' => TRUE,
            ]
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        //Execute the task
        if($h_params['o_task']->execute() !== TRUE) {
            return new \arachi\system\errors\crit(['message' => "A task failed to execute."]);
        }

        //Execution was successful.
        return TRUE;
    }
}
