<?php
namespace arachi\capabilities\www;

/**
 * WWW Interface for Arachi Framework
 *
 * This file defines the `contracts` interface for web application (WWW) capabilities
 * within the Arachi framework. It specifies the methods that any class implementing
 * WWW functionality must provide, ensuring a consistent API for handling web operations,
 * activities, and related request parameters.
 *
 * @package Arachi
 * @subpackage capabilities.www
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

/**
 * WWW Contracts Interface
 *
 * This interface defines the contract for classes that implement web application
 * functionalities. Implementations must provide methods for managing operations
 * and activities, which represent high-level and specific actions within the web application.
 */
interface contracts {

    /**
     * Retrieves the current operation of the web application.
     *
     * This method is responsible for determining the current high-level action
     * being performed by the application, typically based on query string parameters
     * or default configurations.
     *
     * @return string|array<int, array{
     *     alert: 'danger'|'warning'|'info'|'success',
     *     level: 'error'|'warning'|'info'|'success',
     *     message: string
     * }>|errors\crit The operation name, an array of error messages if the operation is not supported,
     *           or a critical error object if default operation is not defined.
     */
    public function www_get_operation();

    /**
     * Sets the current operation in the query string.
     *
     * This method updates the application's state to reflect a new current operation.
     * It typically modifies the query string to ensure consistency across requests
     * and influences subsequent calls to `www_get_operation()`.
     *
     * @param array{
     *     op?: string
     * } $h_params An associative array containing the operation name to set.
     * @param array<string, array{
     *     required: bool
     * }> $h_args Argument validation rules for the operation parameter.
     * @return bool TRUE on success.
     */
    public function www_set_operation(
        array $h_params = [],
        array $h_args = [
            'op' => [
                'required' => TRUE,
            ]
        ]
    );

    /**
     * Retrieves the current activity for a given operation.
     *
     * This method determines the specific action being performed within the context
     * of a larger operation. It typically uses query string parameters or default
     * configurations for the specified operation.
     *
     * @param array{
     *     op?: string
     * } $h_params An associative array containing the operation name for which to retrieve the activity.
     * @param array<string, array{
     *     required: bool
     * }> $h_args Argument validation rules for the operation parameter.
     * @return string|array<int, array{
     *     alert: 'danger'|'warning'|'info'|'success',
     *     level: 'error'|'warning'|'info'|'success',
     *     message: string
     * }>|errors\crit The activity name, an array of error messages if the activity is not supported,
     *           or a critical error object if default activity is not defined.
     */
    public function www_get_activity(
        array $h_params = [],
        array $h_args = [
            'op' => [
                'required' => TRUE,
            ]
        ]
    );

    /**
     * Sets the current activity in the query string.
     *
     * This method updates the application's state to reflect a new current activity
     * within an operation. It typically modifies the query string to ensure consistency
     * and influences subsequent calls to `www_get_activity()`.
     *
     * @param array{
     *     activity?: string
     * } $h_params An associative array containing the activity name to set.
     * @param array<string, array{
     *     required: bool
     * }> $h_args Argument validation rules for the activity parameter.
     * @return bool TRUE on success.
     */
    public function www_set_activity(
        array $h_params = [],
        array $h_args = [
            'activity' => [
                'required' => TRUE,
            ]
        ]
    );
}