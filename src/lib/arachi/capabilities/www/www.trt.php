<?php
declare(strict_types=1);
namespace arachi\capabilities\www;

/**
 * www capabilities trait for Arachi framework
 *
 * Provides web application functionality including operation handling,
 * activity management, and item processing.
 *
 * @package Arachi
 * @subpackage capabilities.www
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors;
use arachi\system\summaries\summary;

trait implementations {

    /**
     * Check if item processing should be stopped
     *
     * Determines if processing of an item should be stopped based on its configuration.
     * If the item is configured to be ignored when empty and it is empty, processing stops.
     *
     * @param array{
     *     on_empty?: 'ignore'|'process',
     *     value?: mixed
     * } $h_item Item configuration array with optional 'on_empty' setting
     * @return bool TRUE if processing should stop, FALSE otherwise
     */
    protected function _www_stop_processing_item(
        array $h_item
    ) {
        if(
            !empty($h_item['on_empty']) and
            $h_item['on_empty'] == 'ignore' and
            $this->_www_empty(h_item: $h_item)
        ) {
            return TRUE;
        }

        return FALSE;
    }

    /**
     * Check if an item is empty
     *
     * Determines if an item is considered empty based on its value.
     * An item is considered empty if it has no value key, or if its value
     * is empty and not numeric.
     *
     * @param array{
     *     value?: mixed
     * } $h_item Item configuration array to check
     * @return bool TRUE if the item is empty, FALSE otherwise
     */
    protected function _www_empty(
        array $h_item
    ) {
        if(
            !array_key_exists('value', $h_item) or
            (
                !is_numeric($h_item['value']) and
                empty($h_item['value'])
            )
        ) {
            return TRUE;
        }

        return FALSE;
    }

    /**
     * Create parameters for a callback
     *
     * Builds a parameter array for a callback function by processing placeholder values
     * and resolving references to other items. Supports recursive parameter structures.
     *
     * @param string $item_key Key of the current item being processed
     * @param array<string, array{
     *     value?: mixed,
     *     a_callbacks?: array<int, array{
     *         callback: string,
     *         resource?: array,
     *         return_as?: string,
     *         h_params?: array<string, mixed>,
     *         on_empty?: 'ignore'|'process'
     *     }>
     * }> $h_items Collection of all items
     * @param array<string, mixed> $h_params Parameters to process, may contain placeholders
     * @return array<string, mixed>|crit Processed parameters array or error if reference resolution fails
     */
    protected function _www_create_callback_params(
        string $item_key,
        array $h_items,
        array $h_params = []
    ) {
        $h_callback_params = [];
        foreach($h_params as $param => $value) {
            if(is_array($value)) {
            //Make a recursive call
                $h_callback_params[$param] = $this->_www_create_callback_params(
                    item_key: $item_key,
                    h_items: $h_items,
                    h_params: $value
                );
            } else {
                if(stripos($value, ':') === 0) {
                    $place_holder = substr($value, 1);
                    $a_data = explode('.', $place_holder);
                    if(empty($a_data[1])) {
                    //No reference to other data.
                        $h_callback_params[$param] = $h_items[$item_key][$place_holder] ?? NULL;
                    } else {
                    //The referenced data and its meta doesn't exist.
                        if(empty($h_items[$a_data[0]][$a_data[1]])) {
                            return errors\crit::create(message: "Cannot apply a callback '$item_key', the referenced data '$a_data[0]' or its meta '$a_data[1]' does not exist.");
                        }
                        $h_callback_params[$param] = $h_items[$a_data[0]][$a_data[1]];
                    }
                } else {
                    $h_callback_params[$param] = $value;
                }
            }
        }

        return $h_callback_params;
    }

    /**
     * Apply callbacks to an item
     *
     * Processes all callbacks defined for an item, applying them in sequence.
     * Each callback can transform the item's data based on its configuration.
     *
     * @param string $item_key Key of the item to process
     * @param array<string, array{
     *     value?: mixed,
     *     a_callbacks?: array<int, array{
     *         callback: string,
     *         resource?: array,
     *         return_as?: string,
     *         h_params?: array<string, mixed>,
     *         on_empty?: 'ignore'|'process'
     *     }>
     * }> $h_items Collection of all items
     * @return array{
     *     value?: mixed,
     *     a_callbacks?: array<int, array{
     *         callback: string,
     *         resource?: array,
     *         return_as?: string,
     *         h_params?: array<string, mixed>,
     *         on_empty?: 'ignore'|'process'
     *     }>
     * }|crit Processed item or error if callback application fails
     */
    protected function _www_apply_callback(
        string $item_key,
        array $h_items
    ) {
        if(!array_key_exists($item_key, $h_items)) {
            return errors\crit::create(message: "Cannot apply callbacks, '$item_key' does not exist in h_items.");
        }

        $h_item = $h_items[$item_key];

        //Callback not defined for this item?
        if(empty($h_item['a_callbacks'])) {
            return $h_item;
        }

        //For every callbacks
        foreach($h_item['a_callbacks'] as $h_callback) {
            //Ignore this callback on empty value?
            if(
                !empty($h_callback['on_empty']) and
                $this->_www_empty(h_item: $h_item)
            ) {
                continue;
            }

            //'callback' defined?
            if(empty($h_callback['callback'])) {
                return errors\crit::create(message: "Cannot apply a callback to '$item_key', 'callback' is not defined.");
            }

            //Create callback params
            $h_callback_params = $this->_www_create_callback_params(
                item_key: $item_key,
                h_items: $h_items,
                h_params: $h_callback['h_params'] ?? []
            );

            //Call the callback and move on to the next callback.
            $h_items[$item_key] = array_replace($h_items[$item_key], $this->call_callback(
                callback: $h_callback['callback'],
                resource: $h_callback['resource'] ?? [],
                return_as: $h_callback['return_as'] ?? NULL,
                h_params: $h_callback_params
            ));
        }

        return $h_items[$item_key];
    }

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
    public function www_get_operation() {
        $h_meta = $this->get_meta();

        $ah_messages = [];
        $op = NULL;

        //IF 'op' query string not exists, use 'default op'.
        if(FALSE === ($op = $this->http_query_string_exists(query_string: 'op'))) {
            //'default_operation' not defined? Throw crit.
            if(empty($h_meta['default_operation'])) {
                return errors\crit::create(message: "Cannot get operation, 'default_operation' not defined.");
            }

            $op = $h_meta['default_operation'];
        }

        //The op is not supported?
        if(empty($h_meta['h_operations'][$op])) {
            //'default operation' does not work, throw crit.
            if($op == $h_meta['default_operation']) {
                return errors\crit::create(message: "Default operation '$op' is not supported.");
            }
            $ah_messages[] = ['alert' => 'danger', 'level' => 'error', 'message' => "Operation '$op' is not supported."];
            $this->www_set_operation(op: $h_meta['default_operation']);
            return $ah_messages;
        }

        summary::write(o_obj: $this, message: "Getting 'op' <=  '$op'");
        return $op;
    }

    /**
     * Set the current operation
     * 
     * Sets the current operation in the query string. Operations represent
     * high-level actions that can be performed by the web application.
     * 
     * This method updates the query string with the new operation value,
     * which affects subsequent calls to www_get_operation().
     *
     * @param string $op Operation name to set
     * @return bool TRUE on success
     */
    public function www_set_operation(
        string $op
    ) {
        summary::write(o_obj: $this, message: "Setting 'op' =>  '$op'");
        $this->http_merge_query_string(h_query_strings: ['get' => ['op' => $op]]);

        return TRUE;
    }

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
     * @param string $op Operation name to get activity for
     * @return string|array<int, array{
     *     alert: 'danger'|'warning'|'info'|'success',
     *     level: 'error'|'warning'|'info'|'success',
     *     message: string
     * }>|crit The activity name, error messages array, or critical error
     */
    public function www_get_activity(
        string $op
    ) {
        $h_meta = $this->get_meta();
        $ah_messages = [];
        $activity = NULL;

                    if(FALSE === ($activity = $this->http_query_string_exists(query_string: 'activity'))) {            if(empty($h_meta['h_operations'][$op]['default_activity'])) {
                return errors\crit::create(message: "Cannot get 'activity', 'default_activity' not defined or op '$op'.");
            }
            $activity = $h_meta['h_operations'][$op]['default_activity'];
        }

        //Activity not supported?
        if(!array_key_exists($activity, $h_meta['h_operations'][$op]['h_activities'])) {
            //'default op' / 'default activity' does not work, throw crit.
            if($op == $h_meta['default_operation'] and $activity == $h_meta['default_operation']) {
                return errors\crit::create(message: "Default activity '$activity' is not supported for default operation '$op'.");
            }
            $this->www_set_operation(op: $h_meta['default_operation']);
            $this->www_set_activity(activity: $h_meta['default_activity']);
            $ah_messages[] = ['alert' => 'danger', 'level' => 'error', 'message' => "Activity '$activity' is not supported for operation '$op'."];

            return $ah_messages;
        }

        summary::write(o_obj: $this, message: "Getting 'activity' <=  '$activity'");

        return $activity;
    }

    /**
     * Set the current activity
     * 
     * Sets the current activity in the query string. Activities represent
     * specific actions within an operation in the web application.
     * 
     * This method updates the query string with the new activity value,
     * which affects subsequent calls to www_get_activity().
     *
     * @param string $activity Activity name to set
     * @return bool TRUE on success
     */
    public function www_set_activity(
        string $activity
    ) {
        summary::write(o_obj: $this, message: "Setting 'activity' => '$activity'");
        $this->http_merge_query_string(h_query_strings: ['get' => ['activity' => $activity]]);

        return TRUE;
    }

    /**
     * Get the associated business object
     * 
     * Retrieves the business object associated with this www object based on
     * the business_type and business_name defined in the meta data.
     * 
     * This method is used to connect web functionality with business logic
     * by retrieving the appropriate business object from the resource system.
     *
     * @return object|bool The associated business object or FALSE if not defined
     */
    protected function _www_get_associated_object() {
        $h_meta = $this->get_meta();

        if(empty($h_meta['business_type'])) {
            return FALSE; 
            //return new \arachi\system\errors\crit(['message' => "Associated business object not defined."]);
        }

        return $this->get_resource_object(
            type: "business/{$h_meta['business_type']}",
            name: $h_meta['business_name'] ?? 'default'
        );
    }
}
