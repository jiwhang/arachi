<?php
declare(strict_types=1);
namespace arachi\capabilities\www\stage;

/**
 * www Stage capabilities trait for Arachi framework
 *
 * Provides functionality for managing stages in web applications.
 * Includes methods for navigating between different stages and handling stage transitions.
 *
 * @package Arachi
 * @subpackage capabilities.www.stage
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors;

trait implementations {

    /**
     * Navigate to a different stage
     *
     * Handles stage transitions in the web application. Stages represent different
     * states or steps in a workflow, and this method manages the transition between them.
     * 
     * This method:
     * 1. Validates the stage transition parameters
     * 2. Appends any validation messages to the output
     * 3. Determines the target operation, activity, and phase
     * 4. Sets HTTP response codes and headers if specified
     * 5. Updates the current operation and activity
     *
     * @param string|null $op Operation name for the stage
     * @param string|null $activity Activity name for the stage
     * @param array<int, array{
     *     alert: 'danger'|'warning'|'info'|'success',
     *     level: 'error'|'warning'|'info'|'success',
     *     message: string
     * }> $ah_messages Array of validation messages to display
     * @param string $result Result code that determines which stage to navigate to
     * @return string|crit Phase name to execute or error object
     */
    public function www_goto_stage(
        ?string $op = NULL,
        ?string $activity = NULL,
        array $ah_messages = [],
        string $result
    ) {
        $h_meta = $this->get_meta();
        $op_target = NULL;
        $activity_target = NULL;
        $phase = NULL;

        foreach($ah_messages as $h_message) {
            $this->append_output(
                output: 'h_validations',
                value: $h_message
            );
        }

        //Default op/activity
        //This happens when unable to get op/activity.
        //If default op/activity is not properly working, we will get 'maximum function nesting level' error
        if(empty($op) or empty($activity)) {
            if(
                empty($h_meta['default_operation']) or
                empty($h_meta['default_activity'])
            ) {
                return errors\crit::create(message: "Default operation/activity not properly defined.'.");
            }

            $op_target = $h_meta['default_operation'];
            $activity_target = $h_meta['default_activity'];

            if(
                //empty($h_meta['h_stages'][$result]) or 
                //!is_array($h_meta['h_stages'][$result]) or
                empty($h_meta['h_stages'][$result]['op']) or
                empty($h_meta['h_stages'][$result]['activity']) or
                empty($h_meta['h_stages'][$result]['phase'])
            ) {
                return errors\crit::create(message: "Default stage not properly defined for '$result'.");
            }
            $phase = $h_meta['h_stages'][$result]['phase'];
        } else {

            //stage defined?
            if(empty($h_meta['h_operations'][$op]['h_activities'][$activity]['h_stages'])) {
                return errors\crit::create(message: "A stage not defined for '$op'/'$activity'/'$result'.");
            }

            $h_stages = $h_meta['h_operations'][$op]['h_activities'][$activity]['h_stages'];
            if(!array_key_exists($result, $h_stages)) {
                return errors\crit::create(message: "A stage not defined for '$op'/'$activity'/'$result'.");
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
            if(!is_array($h_stages[$result])) {
                return $h_stages[$result];
            }

            //Stage properly defined?
            if(
                empty($op_target = $h_stages[$result]['op']) or
                empty($activity_target = $h_stages[$result]['activity']) or
                empty($phase = $h_stages[$result]['phase'])
            ) {
                return errors\crit::create(message: "A stage not properly defined for '$op'/'$activity'/'$result'.");
            }

            //Set http_response_code
            if(!empty($h_stages[$result]['http_code'])) {
                $this->set_output(
                    output: 'http_response_code',
                    value: $h_stages[$result]['http_code']
                );
            }

            //Set http_headers?
            if(!empty($h_stages[$result]['a_http_headers'])) {
                $this->set_output(
                    output: 'a_http_headers',
                    value: $h_stages[$result]['a_http_headers']
                );
            }
        }

        //Set 'operation'
        $this->www_set_operation(op: $op_target);

        //Set 'activity'
        $this->www_set_activity(activity: $activity_target);

        return $phase;
    }
}
