<?php
namespace arachi\capabilities\WWW\stage;

/*
 *
 */
trait implementations {

    public function WWW_goto_stage(
        array $h_params = [],
        array $h_args = [
            'activity' => [],
            'op' => [],
            'ah_messages' => [
                'required' => TRUE,
                'default' => [],
            ],
            'result' => [
                'required' => TRUE,
            ]
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);
        $h_meta = $this->get_meta();
        $op = NULL;
        $activity = NULL;
        $phase = NULL;

        foreach($h_params['ah_messages'] as $h_message) {
            $this->append_output(
                [
                    'output' => 'h_validations',
                    'value' => $h_message,
                ]
            );
        }

        //Default op/activity
        //This happens when unable to get op/activity.
        //If default op/activity is not properly working, we will get 'maximum function nesting level' error
        if(empty($h_params['op']) or empty($h_params['activity'])) {
            if(
                empty($h_meta['default_operation']) or
                empty($h_meta['default_activity'])
            ) {
                return new \arachi\system\errors\crit(['message' => "Default operation/activity not properly defined.'."]);
            }
            
            $op = $h_meta['default_operation'];
            $activity = $h_meta['default_activity'];
            
            if(
                //empty($h_meta['h_stages'][$h_params['result']]) or 
                //!is_array($h_meta['h_stages'][$h_params['result']]) or
                empty($h_meta['h_stages'][$h_params['result']]['op']) or
                empty($h_meta['h_stages'][$h_params['result']]['activity']) or
                empty($h_meta['h_stages'][$h_params['result']]['phase'])
            ) {
                return new \arachi\system\errors\crit(['message' => "Default stage not properly defined for '{$h_params['result']}'."]);
            }
            $phase = $h_meta['h_stages'][$h_params['result']]['phase'];
        } else {

            //stage defined?
            if(empty($h_meta['h_operations'][$h_params['op']]['h_activities'][$h_params['activity']]['h_stages'])) {
                return new \arachi\system\errors\crit(['message' => "A stage not defined for '{$h_params['op']}'/'{$h_params['activity']}'/'{$h_params['result']}'."]);
            }

            $h_stages = $h_meta['h_operations'][$h_params['op']]['h_activities'][$h_params['activity']]['h_stages'];
            if(!array_key_exists($h_params['result'], $h_stages)) {
                return new \arachi\system\errors\crit(['message' => "A stage not defined for '{$h_params['op']}'/'{$h_params['activity']}'/'{$h_params['result']}'."]);
            }
/*
            //Set messeges.
            foreach($h_params['ah_messages'] as $h_message) {
                $this->append_output(
                    [
                        'output' => 'h_validations',
                        'value' => $h_message,
                    ]
                );
            }
 */

            //No stage to go, just return
            if(!is_array($h_stages[$h_params['result']])) {
                return $h_stages[$h_params['result']];
            }

            //Stage properly defined?
            if(
                empty($op = $h_stages[$h_params['result']]['op']) or
                empty($activity = $h_stages[$h_params['result']]['activity']) or
                empty($phase = $h_stages[$h_params['result']]['phase'])
            ) {
                return new \arachi\system\errors\crit(['message' => "A stage not properly defined for '{$h_params['op']}'/'{$h_params['activity']}'/'{$h_params['result']}'."]);
            }

            //Set HTTP_response_code
            if(!empty($h_stages[$h_params['result']]['HTTP_code'])) {
                $this->set_output(['output' => 'HTTP_response_code', 'value' => $h_stages[$h_params['result']]['HTTP_code']]);
            }

            //Set HTTP_headers?
            if(!empty($h_stages[$h_params['result']]['a_HTTP_headers'])) {
                $this->set_output(['output' => 'a_HTTP_headers', 'value' => $h_stages[$h_params['result']]['a_HTTP_headers']]);
            }
        }

        //Set 'operation'
        $this->WWW_set_operation(['op' => $op]);
        
        //Set 'activity'
        $this->WWW_set_activity(['activity' => $activity]);
        
        return $phase;
    }
}
