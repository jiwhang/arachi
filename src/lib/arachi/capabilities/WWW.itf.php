<?php
namespace arachi\capabilities\WWW;

/**
 * WWW interface for Arachi framework
 *
 * Defines the contract for web application capabilities in the Arachi framework.
 * Implementing classes must provide methods for handling web operations and activities.
 *
 * @package Arachi
 * @subpackage Capabilities.WWW
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
interface contracts {

    /**
     * Get current operation
     *
     * Retrieves the current operation being performed in the web application.
     *
     * @return mixed Current operation
     */
    public function WWW_get_operation();
        
    /**
     * Set operation
     *
     * Sets the current operation for the web application.
     *
     * @param array $h_params Parameters for the operation
     * @param array $h_args Operation arguments with validation rules
     * @return mixed Result of setting the operation
     */
    public function WWW_set_operation(
        array $h_params = [],
        array $h_args = [
            'op' => [
                'required' => TRUE,
            ]
        ]
    );

    /**
     * Get activity
     *
     * Retrieves the current activity based on the operation.
     *
     * @param array $h_params Parameters for the activity
     * @param array $h_args Activity arguments with validation rules
     * @return mixed Current activity
     */
    public function WWW_get_activity(
        array $h_params = [],
        array $h_args = [
            'op' => [
                'required' => TRUE,
            ]
        ]
    );

    /**
     * Set activity
     *
     * Sets the current activity for the web application.
     *
     * @param array $h_params Parameters for the activity
     * @param array $h_args Activity arguments with validation rules
     * @return mixed Result of setting the activity
     */
    public function WWW_set_activity(
        array $h_params = [],
        array $h_args = [
            'activity' => [
                'required' => TRUE,
            ]
        ]
    );
}