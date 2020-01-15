<?php
namespace arachi\apps;

/*
 *
 */
abstract class WWW
    extends \arachi\apps 
    implements \arachi\capabilities\HTTP\obligations {

    use \arachi\capabilities\HTTP\implementations;

    protected function _initialize(
        array $h_params = [],
        array $h_args = []
    ) {

        //Get app level config.
        $h_app_config = $this->_get_config();
        
        //Get environment this app is running in.
        $environment = $this->_get_environment(['h_configs' => $h_app_config]);

        //$this->set_output(['output' => 'environment', 'value' => $environment]);
        new \arachi\system\summaries\summary(['o_obj' => $this, 'message' => "Environment: $environment"]);
        
        //merge configs
        $h_config = $this->_merge_config(
            [
                //'ah_domain_configs' => $ah_domain_configs,
                'h_app_config' => $h_app_config,
                'environment' => $environment,
            ]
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
        $this->set_resource(['value' => $h_config['h_resources'] ?? []]);
        
        return ['return' => TRUE, 'h_params' => ['h_configs' => $h_config]];
    }

    protected function _prepare(
        array $h_params = [],
        array $h_args = [
            'h_configs' => [
                'required' => TRUE,
            ]
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);
        
        //Get task object.
        if(\arachi\system::system_is_error($o_task = $this->_get_task(['h_configs' => $h_params['h_configs']]))) {
            return new \arachi\system\errors\crit(['message' => "Cannot get a task object."]);
        }
        new \arachi\system\summaries\summary(['o_obj' => $this, 'message' => 'Task: ' .  get_class($o_task)]);

        return ['return' => TRUE, 'h_params' => ['o_task' => $o_task]];
    }

    protected function _implement(
        array $h_params = [],
        array $h_args = [
            'o_task' => [
                'required' => TRUE, 
            ]
        ]
    ) {

        $o_task = $h_params['o_task'];

        //Execute the task.
        if(\arachi\system::system_is_error($this->_execute_task(['o_task' => $o_task]))) {
            return new \arachi\system\errors\crit(['message' => "Failed to execute a task."]);
        }
        
        return ['return' => TRUE, 'h_params' => ['o_task' => $o_task]];
    }

    protected function _complete(
        array $h_params = [],
        array $h_args = [
            'o_task' => [
                'required' => TRUE, 
            ]
        ]
    ) {

        $o_task = $h_params['o_task'];
        
        //Set HTTP response code
        if(empty($HTTP_response_code = $o_task->HTTP_get_response_code())) {
            return new \arachi\system\errors\crit(['message' => 'HTTP response code is not set by a task.']);
        }
        $this->_HTTP_set_response_code(['code' => $HTTP_response_code]);

        //Set HTTP headers
        if(!empty($a_HTTP_headers = $o_task->HTTP_get_header())) {
            $this->_HTTP_set_header(['a_headers' => $a_HTTP_headers]);
        }

        //Set HTTP content
        $content = $o_task->HTTP_get_content();
        $this->_HTTP_set_content(['content' => $content]);

        //Dispatch HTTP headers
        $this->_HTTP_dispatch_header();

        //Dispatch content.
        $this->_HTTP_dispatch_content();

        //Write summary
        new \arachi\system\summaries\summary(['o_obj' => $this, 'message' => "HTTP code: " . http_response_code()]);
        new \arachi\system\summaries\summary(['o_obj' => $this, 'message' => "HTTP headers: " . implode(', ', headers_list())]);
        
        return TRUE;
    }
}
