<?php
declare(strict_types=1);
namespace arachi\capabilities\www\stage;

/**
 * WWW Stage Capabilities Trait Implementations
 *
 * This trait provides concrete implementations for managing different stages
 * or states within a web application's workflow. It includes logic for
 * navigating between stages, handling validation messages, and setting
 * environment-specific HTTP responses during stage transitions.
 *
 * @package Arachi
 * @subpackage capabilities.www.stage
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors;

trait implementations {

    /**
     * Navigates the application to a different stage based on the provided parameters and result.
     *
     * This method is central to controlling the flow of a web application, allowing for
     * transitions between different operational states (stages). It handles validation
     * messages, determines the next operation and activity, and can set HTTP response
     * codes and headers as part of the transition.
     * 
     * @param string|null $op The target operation name for the stage transition. If NULL, default operation is used.
     * @param string|null $activity The target activity name for the stage transition. If NULL, default activity is used.
     * @param array<int, array{
     *     alert: 'danger'|'warning'|'info'|'success',
     *     level: 'error'|'warning'|'info'|'success',
     *     message: string
     * }> $ah_messages An array of validation messages to be displayed or processed during the stage transition.
     * @param string $result The result code that determines which specific stage to navigate to within the current operation/activity.
     * @return string|errors The name of the phase to execute next, or an error object if the stage transition fails.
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

        // Append any provided validation messages to the application's output for display.
        foreach($ah_messages as $h_message) {
            $this->append_output(
                output: 'h_validations',
                value: $h_message
            );
        }

        // Handle default operation/activity if not explicitly provided.
        // This block is executed when the initial operation or activity is missing,
        // indicating a need to fall back to predefined defaults.
        if(empty($op) or empty($activity)) {
            // Ensure default operation and activity are properly defined in metadata.
            if(
                empty($h_meta['default_operation']) or
                empty($h_meta['default_activity'])
            ) {
                return errors\crit::create(message: "Default operation/activity not properly defined.'.");
            }

            // Set the target operation and activity to the defined defaults.
            $op_target = $h_meta['default_operation'];
            $activity_target = $h_meta['default_activity'];

            // Validate that the default stage for the given result is fully defined.
            if(
                //empty($h_meta['h_stages'][$result]) or 
                //!is_array($h_meta['h_stages'][$result]) or
                empty($h_meta['h_stages'][$result]['op']) or
                empty($h_meta['h_stages'][$result]['activity']) or
                empty($h_meta['h_stages'][$result]['phase'])
            ) {
                return errors\crit::create(message: "Default stage not properly defined for '$result'.");
            }
            // Extract the phase from the default stage definition.
            $phase = $h_meta['h_stages'][$result]['phase'];
        } else {

            // Check if a stage is defined for the given operation, activity, and result.
            if(empty($h_meta['h_operations'][$op]['h_activities'][$activity]['h_stages'])) {
                return errors\crit::create(message: "A stage not defined for '$op'/'$activity'/'$result'.");
            }

            $h_stages = $h_meta['h_operations'][$op]['h_activities'][$activity]['h_stages'];
            // Ensure the specific result code exists within the defined stages.
            if(!array_key_exists($result, $h_stages)) {
                return errors\crit::create(message: "A stage not defined for '$op'/'$activity'/'$result'.");
            }
/*
            // This commented-out block suggests an alternative way to set messages,
            // possibly for a different validation flow or message aggregation strategy.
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

            // If the stage definition is not an array, it means it's a direct phase name to return.
            if(!is_array($h_stages[$result])) {
                return $h_stages[$result];
            }

            // Validate that the target operation, activity, and phase are properly defined within the stage.
            if(
                empty($op_target = $h_stages[$result]['op']) or
                empty($activity_target = $h_stages[$result]['activity']) or
                empty($phase = $h_stages[$result]['phase'])
            ) {
                return errors\crit::create(message: "A stage not properly defined for '$op'/'$activity'/'$result'.");
            }

            // Set the HTTP response code if specified in the stage configuration.
            if(!empty($h_stages[$result]['http_code'])) {
                $this->set_output(
                    output: 'http_response_code',
                    value: $h_stages[$result]['http_code']
                );
            }

            // Set HTTP headers if specified in the stage configuration.
            if(!empty($h_stages[$result]['a_http_headers'])) {
                $this->set_output(
                    output: 'a_http_headers',
                    value: $h_stages[$result]['a_http_headers']
                );
            }
        }

        // Update the current operation of the application.
        $this->www_set_operation(op: $op_target);

        // Update the current activity of the application.
        $this->www_set_activity(activity: $activity_target);

        // Return the determined phase to be executed next.
        return $phase;
    }
}