<?php
namespace arachi\apps;

/*
 *
 */
abstract class WWW
    extends \arachi\apps 
    implements \arachi\capabilities\HTTP\obligations {

    use \arachi\capabilities\HTTP\implementations;

    protected function _initialize() {

        /*
        //Get config for the domain this app belongs to.
        $ah_domain_configs = $this->_get_domain_config();
        */

        //Get config for this app.
        $h_app_config = $this->_get_config();
        //$this->set_output(['output' => 'h_configs', 'value' => $h_configs]);
        
        //Get environment.
        $environment = $this->_get_environment(['h_configs' => $h_app_config]);
        $this->set_output(['output' => 'environment', 'value' => $environment]);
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

        $this->set_output(['output' => 'h_configs', 'value' => $h_config]);
        $this->set_input(['value' => $h_config['h_inputs'] ?? []]);
        $this->set_resource(['value' => $h_config['h_resources'] ?? []]);
        
        return TRUE;
    }

    protected function _prepare() {
        
        $h_configs = $this->get_output(['output' => 'h_configs']);
        
        //Get task object.
        $o_task = $this->_get_task(['h_configs' => $h_configs]);
        $this->set_output(['output' => 'o_task', 'value' => $o_task]);
        new \arachi\system\summaries\summary(['o_obj' => $this, 'message' => 'Task: ' .  get_class($o_task)]);

        /*
        $h_inputs = $this->get_input();
        $h_resources =  $this->get_resource();
        $h_output = $this->get_output();       

        //Prepare the task for execution.
        $this->_prepare_task(
            [
                'o_task' => $o_task,
                'h_inputs' => $h_inputs,
                'h_resources' => $h_resources,
                'h_output' => $h_output,
            ]
        );
        $this->set_output(['output' => 'o_task', 'value' => $o_task]);
        */

        return TRUE;
    }

    protected function _implement() {

        $o_task = $this->get_output(['output' => 'o_task']);

        //Execute the task.
        $this->_execute_task(['o_task' => $o_task]);
        $this->set_output(['output' => 'o_task', 'value' => $o_task]);
        
        return TRUE;
    }

    protected function _complete() {

        $environment = $this->get_output(['output' => 'environment']);
        $o_task = $this->get_output(['output' => 'o_task']);
        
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
