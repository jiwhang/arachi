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
     * Get the current operation
     * 
     * Retrieves the current operation from the query string or uses the default operation
     * if no operation is specified. Operations are defined in the meta data and represent
     * high-level actions that can be performed by the web application.
     * 
     * If the requested operation is not supported, it will return an error message array
     * and set the operation to the default operation.
     *
     * @return string|array<int, array{
     *     alert: 'danger'|'warning'|'info'|'success',
     *     level: 'error'|'warning'|'info'|'success',
     *     message: string
     * }>|crit The operation name, error messages array, or critical error
     */
    public function WWW_get_operation();

    /**
     * Set the current operation
     * 
     * Sets the current operation in the query string. Operations represent
     * high-level actions that can be performed by the web application.
     * 
     * This method updates the query string with the new operation value,
     * which affects subsequent calls to WWW_get_operation().
     *
     * @param array{
     *     op?: string
     * } $h_params Parameters array containing the operation
     * @param array<string, array{
     *     required: bool
     * }> $h_args Argument validation rules
     * @return bool TRUE on success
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
     * Get the current activity for an operation
     * 
     * Retrieves the current activity from the query string or uses the default activity
     * for the specified operation if no activity is specified. Activities are defined in 
     * the meta data and represent specific actions within an operation.
     * 
     * If the requested activity is not supported for the operation, it will return an error 
     * message array and set both the operation and activity to their defaults.
     *
     * @param array{
     *     op?: string
     * } $h_params Parameters array containing the operation
     * @param array<string, array{
     *     required: bool
     * }> $h_args Argument validation rules
     * @return string|array<int, array{
     *     alert: 'danger'|'warning'|'info'|'success',
     *     level: 'error'|'warning'|'info'|'success',
     *     message: string
     * }>|crit The activity name, error messages array, or critical error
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
     * Set the current activity
     * 
     * Sets the current activity in the query string. Activities represent
     * specific actions within an operation in the web application.
     * 
     * This method updates the query string with the new activity value,
     * which affects subsequent calls to WWW_get_activity().
     *
     * @param array{
     *     activity?: string
     * } $h_params Parameters array containing the activity
     * @param array<string, array{
     *     required: bool
     * }> $h_args Argument validation rules
     * @return bool TRUE on success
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
