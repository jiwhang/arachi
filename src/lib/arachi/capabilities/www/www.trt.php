<?php
namespace arachi\capabilities\www;

/**
 * WWW Capabilities Trait Implementations
 *
 * This trait provides concrete implementations for various web application (WWW) functionalities.
 * It includes methods for managing the processing of individual items, handling callbacks,
 * and managing the application's current operation and activity states. This trait is designed
 * to be used by classes that need to implement core web application behaviors.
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
     * Determines if the processing of a given item should be stopped.
     *
     * This method checks the 'on_empty' configuration of an item. If 'on_empty' is set to 'ignore'
     * and the item's value is determined to be empty, then processing for that item is halted.
     *
     * @param array{
     *     on_empty?: 'ignore'|'process',
     *     value?: mixed
     * } $h_item The item configuration array, potentially containing an 'on_empty' setting and a 'value'.
     * @return bool TRUE if processing should stop for the item, FALSE otherwise.
     */
    protected function _www_stop_processing_item(
        array $h_item
    ) {
        // Check if 'on_empty' is set to 'ignore' and the item is indeed empty.
        if(
            !empty($h_item['on_empty']) and
            $h_item['on_empty'] == 'ignore' and
            $this->_www_empty(h_item: $h_item)
        ) {
            return TRUE; // Stop processing if the item is empty and configured to ignore.
        }

        return FALSE; // Continue processing otherwise.
    }

    /**
     * Checks if an item is considered empty based on its value.
     *
     * An item is deemed empty if it lacks a 'value' key, or if its 'value' is
     * empty (and not a numeric zero, to distinguish between 0 and actual emptiness).
     *
     * @param array{
     *     value?: mixed
     * } $h_item The item configuration array to check for emptiness.
     * @return bool TRUE if the item is empty, FALSE otherwise.
     */
    protected function _www_empty(
        array $h_item
    ) {
        // An item is empty if it doesn't have a 'value' key, or if its value is empty
        // and not a numeric zero (to allow 0 as a valid non-empty value).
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
     * Creates a parameter array for a callback function, resolving placeholders.
     *
     * This method recursively processes a given set of parameters, replacing placeholder
     * strings (e.g., ':item_key.meta_data') with actual values from other items or the current item.
     * This is essential for dynamic callback invocation where parameters depend on other data.
     *
     * @param string $item_key The key of the current item for which callbacks are being processed.
     * @param array<string, array{
     *     value?: mixed,
     *     a_callbacks?: array<int, array{
     *         callback: string,
     *         resource?: array,
     *         return_as?: string,
     *         h_params?: array<string, mixed>,
     *         on_empty?: 'ignore'|'process'
     *     }>
     * }> $h_items A collection of all items, used for resolving references.
     * @param array<string, mixed> $h_params The parameters to process, which may contain placeholder values.
     * @return array<string, mixed>|errors The processed parameters array with placeholders resolved, or an error object if a referenced item is not found.
     */
    protected function _www_create_callback_params(
        string $item_key,
        array $h_items,
        array $h_params = []
    ) {
        $h_callback_params = [];
        // Iterate through each parameter to resolve its value.
        foreach($h_params as $param => $value) {
            if(is_array($value)) {
                // If the value is an array, recursively call this method to process nested parameters.
                $h_callback_params[$param] = $this->_www_create_callback_params(
                    item_key: $item_key,
                    h_items: $h_items,
                    h_params: $value
                );
            } else {
                // Check if the value is a placeholder (starts with ':').
                if(stripos($value, ':') === 0) {
                    $place_holder = substr($value, 1);
                    $a_data = explode('.', $place_holder);
                    if(empty($a_data[1])) {
                        // If no dot notation, it's a direct reference to a property of the current item.
                        $h_callback_params[$param] = $h_items[$item_key][$place_holder] ?? NULL;
                    } else {
                        // If dot notation is used (e.g., 'item.meta'), resolve the reference.
                        // Check if the referenced item and its meta-data exist.
                        if(empty($h_items[$a_data[0]][$a_data[1]])) {
                            return errors\crit::create(message: "Cannot apply a callback '$item_key', the referenced data '$a_data[0]' or its meta '$a_data[1]' does not exist.");
                        }
                        $h_callback_params[$param] = $h_items[$a_data[0]][$a_data[1]];
                    }
                } else {
                    // If not a placeholder, use the value directly.
                    $h_callback_params[$param] = $value;
                }
            }
        }

        return $h_callback_params;
    }

    /**
     * Applies all defined callbacks to a given item.
     *
     * This method iterates through a list of callbacks associated with an item,
     * processes their parameters, and executes them. Callbacks can transform
     * or validate the item's data, providing dynamic behavior.
     *
     * @param string $item_key The key of the item to which callbacks are being applied.
     * @param array<string, array{
     *     value?: mixed,
     *     a_callbacks?: array<int, array{
     *         callback: string,
     *         resource?: array,
     *         return_as?: string,
     *         h_params?: array<string, mixed>,
     *         on_empty?: 'ignore'|'process'
     *     }>
     * }> $h_items The collection of all items, used for context and parameter resolution.
     * @return array{
     *     value?: mixed,
     *     a_callbacks?: array<int, array{
     *         callback: string,
     *         resource?: array,
     *         return_as?: string,
     *         h_params?: array<string, mixed>,
     *         on_empty?: 'ignore'|'process'
     *     }>
     * }|errors The processed item with callback results applied, or a critical error object if a callback fails.
     */
    protected function _www_apply_callback(
        string $item_key,
        array $h_items
    ) {
        // Ensure the item exists before attempting to apply callbacks.
        if(!array_key_exists($item_key, $h_items)) {
            return errors\crit::create(message: "Cannot apply callbacks, '$item_key' does not exist in h_items.");
        }

        $h_item = $h_items[$item_key];

        // If no callbacks are defined for this item, return the item as is.
        if(empty($h_item['a_callbacks'])) {
            return $h_item;
        }

        // Process each callback defined for the item.
        foreach($h_item['a_callbacks'] as $h_callback) {
            // Check if the callback should be ignored if the item's value is empty.
            if(
                !empty($h_callback['on_empty']) and
                $this->_www_empty(h_item: $h_item)
            ) {
                continue; // Skip this callback if the item is empty and configured to ignore.
            }

            // Ensure the 'callback' function/method is defined.
            if(empty($h_callback['callback'])) {
                return errors\crit::create(message: "Cannot apply a callback to '$item_key', 'callback' is not defined.");
            }

            // Create the parameters array for the callback, resolving any placeholders.
            $h_callback_params = $this->_www_create_callback_params(
                item_key: $item_key,
                h_items: $h_items,
                h_params: $h_callback['h_params'] ?? []
            );

            // Call the callback function/method and merge its results back into the item.
            $h_items[$item_key] = array_replace($h_items[$item_key], $this->call_callback(
                callback: $h_callback['callback'],
                resource: $h_callback['resource'] ?? [],
                return_as: $h_callback['return_as'] ?? NULL,
                h_params: $h_callback_params
            ));
        }

        return $h_items[$item_key]; // Return the item after all callbacks have been applied.
    }

    /**
     * Retrieves the current operation of the web application.
     *
     * This method attempts to get the operation from the query string. If not found,
     * it falls back to a default operation defined in the application's metadata.
     * It also validates if the retrieved or default operation is supported.
     *
     * @return string|array<int, array{
     *     alert: 'danger'|'warning'|'info'|'success',
     *     level: 'error'|'warning'|'info'|'success',
     *     message: string
     * }>|errors The operation name, an array of error messages if the operation is not supported,
     *           or a critical error object if default operation is not defined.
     */
    public function www_get_operation() {
        $h_meta = $this->get_meta();

        $ah_messages = [];
        $op = NULL;

        // Attempt to get the 'op' (operation) from the query string. If not present, use the default operation.
        if(FALSE === ($op = $this->http_query_string_exists(query_string: 'op'))) {
            // If 'default_operation' is not defined in the metadata, it's a critical configuration error.
            if(empty($h_meta['default_operation'])) {
                return errors\crit::create(message: "Cannot get operation, 'default_operation' not defined.");
            }

            $op = $h_meta['default_operation']; // Fallback to the default operation.
        }

        // Check if the determined operation is supported by the application.
        if(empty($h_meta['h_operations'][$op])) {
            // If the default operation itself is not supported, it's a critical configuration error.
            if($op == $h_meta['default_operation']) {
                return errors\crit::create(message: "Default operation '$op' is not supported.");
            }
            // If a non-default, unsupported operation was requested, set to default and return a warning.
            $ah_messages[] = ['alert' => 'danger', 'level' => 'error', 'message' => "Operation '$op' is not supported."];
            $this->www_set_operation(op: $h_meta['default_operation']); // Set to default operation.
            return $ah_messages;
        }

        // Record the retrieved operation in the summary for profiling/logging.
        summary::write(o_obj: $this, message: "Getting 'op' <=  '$op'");
        return $op;
    }

    /**
     * Sets the current operation of the web application.
     *
     * This method updates the application's internal state to reflect the new current operation.
     * It also merges this operation into the HTTP query string, ensuring consistency across requests.
     *
     * @param string $op The operation name to set as current.
     * @return bool TRUE on success.
     */
    public function www_set_operation(
        string $op
    ) {
        // Record the operation being set in the summary for profiling/logging.
        summary::write(o_obj: $this, message: "Setting 'op' =>  '$op'");
        // Merge the new operation into the GET query string parameters.
        $this->http_merge_query_string(h_query_strings: ['get' => ['op' => $op]]);

        return TRUE;
    }

    /**
     * Retrieves the current activity for a given operation.
     *
     * This method attempts to get the activity from the query string. If not found,
     * it falls back to a default activity defined for the specified operation in the
     * application's metadata. It also validates if the retrieved or default activity is supported.
     *
     * @param string $op The operation name for which to retrieve the activity.
     * @return string|array<int, array{
     *     alert: 'danger'|'warning'|'info'|'success',
     *     level: 'error'|'warning'|'info'|'success',
     *     message: string
     * }>|errors The activity name, an array of error messages if the activity is not supported,
     *           or a critical error object if default activity is not defined.
     */
    public function www_get_activity(
        string $op
    ) {
        $h_meta = $this->get_meta();
        $ah_messages = [];
        $activity = NULL;

        // Attempt to get the 'activity' from the query string. If not present, use the default activity for the given operation.
        if(FALSE === ($activity = $this->http_query_string_exists(query_string: 'activity'))) {
            // If 'default_activity' is not defined for the operation, it's a critical configuration error.
            if(empty($h_meta['h_operations'][$op]['default_activity'])) {
                return errors\crit::create(message: "Cannot get 'activity', 'default_activity' not defined or op '$op'.");
            }
            $activity = $h_meta['h_operations'][$op]['default_activity']; // Fallback to the default activity for the operation.
        }

        // Check if the determined activity is supported for the current operation.
        if(!array_key_exists($activity, $h_meta['h_operations'][$op]['h_activities'])) {
            // If the default operation and default activity are not supported, it's a critical configuration error.
            if($op == $h_meta['default_operation'] and $activity == $h_meta['default_operation']) {
                return errors\crit::create(message: "Default activity '$activity' is not supported for default operation '$op'.");
            }
            // If a non-default, unsupported activity was requested, set to default operation/activity and return a warning.
            $this->www_set_operation(op: $h_meta['default_operation']);
            $this->www_set_activity(activity: $h_meta['default_activity']);
            $ah_messages[] = ['alert' => 'danger', 'level' => 'error', 'message' => "Activity '$activity' is not supported for operation '$op'."];

            return $ah_messages;
        }

        // Record the retrieved activity in the summary for profiling/logging.
        summary::write(o_obj: $this, message: "Getting 'activity' <=  '$activity'");

        return $activity;
    }

    /**
     * Sets the current activity of the web application.
     *
     * This method updates the application's internal state to reflect the new current activity.
     * It also merges this activity into the HTTP query string, ensuring consistency across requests.
     *
     * @param string $activity The activity name to set as current.
     * @return bool TRUE on success.
     */
    public function www_set_activity(
        string $activity
    ) {
        // Record the activity being set in the summary for profiling/logging.
        summary::write(o_obj: $this, message: "Setting 'activity' => '$activity'");
        // Merge the new activity into the GET query string parameters.
        $this->http_merge_query_string(h_query_strings: ['get' => ['activity' => $activity]]);

        return TRUE;
    }

    /**
     * Retrieves the business object associated with this WWW object.
     *
     * This method connects the web application layer with the underlying business logic.
     * It uses metadata (business_type and business_name) to fetch the appropriate
     * business object from the resource system.
     *
     * @return object|bool The associated business object if found, or FALSE if not defined.
     */
    protected function _www_get_associated_object() {
        $h_meta = $this->get_meta();

        // If no business type is defined in the metadata, no associated object can be retrieved.
        if(empty($h_meta['business_type'])) {
            return FALSE; 
            // The commented-out line below shows how a critical error could be returned instead.
            //return new \arachi\system\errors\crit(['message' => "Associated business object not defined."]);
        }

        // Retrieve the business object from the resource system based on its type and name.
        return $this->get_resource_object(
            type: "business/{$h_meta['business_type']}",
            name: $h_meta['business_name'] ?? 'default'
        );
    }
}