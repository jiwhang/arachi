<?php
namespace arachi\capabilities\WWW;

/**
 * WWW capabilities trait for Arachi framework
 *
 * Provides web application functionality including operation handling,
 * activity management, and item processing.
 *
 * @package Arachi
 * @subpackage Capabilities.WWW
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors\crit;
use arachi\system\summaries\summary;

trait implementations {

    protected function _WWW_stop_processing_item(
        array $h_params = [],
        array $h_args = [
            'h_item' => [
                'required' => TRUE,
            ]
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        if(
            !empty($h_params['h_item']['on_empty']) and
            $h_params['h_item']['on_empty'] == 'ignore' and
            $this->_www_empty(['h_item' => $h_params['h_item']])
        ) {
            return TRUE;
        }

        return FALSE;
    }

    protected function _WWW_empty(
        array $h_params = [],
        array $h_args = [
            'h_item' => [
                'required' => TRUE,
            ]
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        if(
            !array_key_exists('value', $h_params['h_item']) or
            (
                !is_numeric($h_params['h_item']['value']) and
                empty($h_params['h_item']['value'])
            )
        ) {
            return TRUE;
        }

        return FALSE;
    }

    protected function _WWW_create_callback_params(
        array $h_params = [],
        array $h_args = [
            'item_key' => [
                'required' => TRUE,
            ],
            'h_items' => [
                'required' => TRUE,
            ],
            'h_params' => [
                'required' => TRUE,
                'default' => [],
            ],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $h_callback_params = [];
        foreach($h_params['h_params'] as $param => $value) {
            if(is_array($value)) {
            //Make a recursive call
                $h_callback_params[$param] = $this->_WWW_create_callback_params(
                    [
                        'item_key' => $h_params['item_key'],
                        'h_items' => $h_params['h_items'],
                        //'data_key' => $h_params['data_key'],
                        //'h_data' => $h_params['h_data'],   
                        'h_params' => $value,
                    ]
                );
            } else {
                if(stripos($value, ':') === 0) {
                    $place_holder = substr($value, 1);
                    $a_data = explode('.', $place_holder);
                    if(empty($a_data[1])) {
                    //No reference to other data.
                        $h_callback_params[$param] = $h_params['h_items'][$h_params['item_key']][$place_holder] ?? NULL;
                    } else {
                    //The referenced data and its meta doesn't exist.
                        if(empty($h_params['h_items'][$a_data[0]][$a_data[1]])) {
                            return new crit(message: "Cannot apply a callback '{$h_params['item_key']}', the referenced data '$a_data[0]' or its meta '$a_data[1]' does not exist.");
                        }
                        $h_callback_params[$param] = $h_params['h_items'][$a_data[0]][$a_data[1]];
                    }
                } else {
                    $h_callback_params[$param] = $value;
                }
            }
        }

        return $h_callback_params;
    }

    protected function _WWW_apply_callback(
        array $h_params = [],
        array $h_args = [
            'item_key' => [
                'required' => TRUE,
            ],
            'h_items' => [
                'required' => TRUE,
            ],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        if(!array_key_exists($h_params['item_key'], $h_params['h_items'])) {
            return new crit(message: "Cannot apply callbacks, '{$h_params['item_key']}' does not exist in h_items.");
        }

        $h_items = $h_params['h_items'];
        $h_item = $h_items[$h_params['item_key']];

        //Callback not defined for this item?
        if(empty($h_item['a_callbacks'])) {
            return $h_item;
        }

        //For every callabcks
        foreach($h_item['a_callbacks'] as $h_callback) {
            //Ignore this callback on empty value?
            if(
                !empty($h_callback['on_empty']) and
                $this->_www_empty(['h_item' => $h_item])
            ) {
                continue;
            }

            //'callback' defined?
            if(empty($h_callback['callback'])) {
                return new crit(message: "Cannot apply a callback to '{$h_params['item_key']}', 'callback' is not defined.");
            }

            //Create callback params
            $h_callback_params = $this->_WWW_create_callback_params(
                [
                    'item_key' => $h_params['item_key'],
                    'h_items' => $h_items,
                    'h_params' => $h_callback['h_params'] ?? [],
                ]
            );

            //Call the callback and move on to the next callback.
            $h_items[$h_params['item_key']] = array_replace($h_items[$h_params['item_key']], $this->call_callback(
                [
                    'callback' => $h_callback['callback'],
                    'resource' => $h_callback['resource'] ?? [],
                    'return_as' => $h_callback['return_as'] ?? NULL,
                    'h_params' => $h_callback_params 
                ]
            ));
        }

        return $h_items[$h_params['item_key']];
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
     * @return string|array<int, array<string, string>>|crit The operation name, error messages array, or critical error
     */
    public function WWW_get_operation() {

        $h_meta = $this->get_meta();

        $ah_messages = [];
        $op = NULL;

        //IF 'op' query string not exists, use 'default op'.
        if(FALSE === ($op = $this->HTTP_query_string_exists(['query_string' => 'op']))) {
            //'default_operation' not defined? Throw crit.
            if(empty($h_meta['default_operation'])) {
                return new crit(message: "Cannot get operation, 'default_operation' not defined.");
            }

            $op = $h_meta['default_operation'];
        }

        //The op is not supported?
        if(empty($h_meta['h_operations'][$op])) {
            //'default operation' does not work, throw crit.
            if($op == $h_meta['default_operation']) {
                return new crit(message: "Default operation '$op' is not supported.");
            }
            $ah_messages[] = ['alert' => 'danger', 'level' => 'error', 'message' => "Operation '$op' is not supported."];
            $this->WWW_set_operation(['op' => $h_meta['default_operation']]);
            return $ah_messages;
        }

        new summary(o_obj: $this, message: "Getting 'op' <=  '$op'");
        return $op;
    }

    /**
     * Set the current operation
     * 
     * Sets the current operation in the query string. Operations represent
     * high-level actions that can be performed by the web application.
     * 
     * This method updates the query string with the new operation value,
     * which affects subsequent calls to WWW_get_operation().
     *
     * @param array<string, mixed> $h_params Parameters array containing the operation
     * @param array<string, array<string, bool>> $h_args Argument validation rules
     * @return bool TRUE on success
     */
    public function WWW_set_operation(
        array $h_params = [],
        array $h_args = [
            'op' => [
                'required' => TRUE,
            ]
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        new summary(o_obj: $this, message: "Setting 'op' =>  '{$h_params['op']}'");
        $this->HTTP_merge_query_string(['h_query_strings' => ['get' => ['op' => $h_params['op']]]]);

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
     * @param array<string, mixed> $h_params Parameters array containing the operation
     * @param array<string, array<string, bool>> $h_args Argument validation rules
     * @return string|array<int, array<string, string>>|crit The activity name, error messages array, or critical error
     */
    public function WWW_get_activity(
        array $h_params = [],
        array $h_args = [
            'op' => [
                'required' => TRUE,
            ]
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $h_meta = $this->get_meta();
        $ah_messages = [];
        $activity = NULL;

        if(FALSE === ($activity = $this->HTTP_query_string_exists(['query_string' => 'activity']))) {
            if(empty($h_meta['h_operations'][$h_params['op']]['default_activity'])) {
                return new crit(message: "Cannot get 'activity', 'default_activity' not defined or op '{$h_params['op']}'.");
            }
            $activity = $h_meta['h_operations'][$h_params['op']]['default_activity'];
        }

        //Activity not supported?
        if(!array_key_exists($activity, $h_meta['h_operations'][$h_params['op']]['h_activities'])) {
            //'default op' / 'default activity' does not work, throw crit.
            if($h_params['op'] == $h_meta['default_operation'] and $activity == $h_meta['default_operation']) {
                return new crit(message: "Default activity '$activity' is not supported for default operation '{$h_params['op']}'.");
            }
            $this->WWW_set_operation(['op' => $h_meta['default_operation']]);
            $this->WWW_set_activity(['activity' => $h_meta['default_activity']]);
            $ah_messages[] = ['alert' => 'danger', 'level' => 'error', 'message' => "Activity '$activity' is not supported for operation '{$h_params['op']}'."];

            return $ah_messages;
        }

        new summary(o_obj: $this, message: "Getting 'activity' <=  '$activity'");

        return $activity;
    }

    /**
     * Set the current activity
     * 
     * Sets the current activity in the query string. Activities represent
     * specific actions within an operation in the web application.
     * 
     * This method updates the query string with the new activity value,
     * which affects subsequent calls to WWW_get_activity().
     *
     * @param array<string, mixed> $h_params Parameters array containing the activity
     * @param array<string, array<string, bool>> $h_args Argument validation rules
     * @return bool TRUE on success
     */
    public function WWW_set_activity(
        array $h_params = [],
        array $h_args = [
            'activity' => [
                'required' => TRUE,
            ]
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        new summary(o_obj: $this, message: "Setting 'activity' => '{$h_params['activity']}'");
        $this->HTTP_merge_query_string(['h_query_strings' => ['get' => ['activity' => $h_params['activity']]]]);

        return TRUE;
    }

    /**
     * Get the associated business object
     * 
     * Retrieves the business object associated with this WWW object based on
     * the business_type and business_name defined in the meta data.
     * 
     * This method is used to connect web functionality with business logic
     * by retrieving the appropriate business object from the resource system.
     *
     * @return object|bool The associated business object or FALSE if not defined
     */
    protected function _WWW_get_associated_object() {

        $h_meta = $this->get_meta();

        if(empty($h_meta['business_type'])) {
            return FALSE; 
            //return new \arachi\system\errors\crit(['message' => "Associated business object not defined."]);
        }

        return $this->get_resource_object(
            [
                'type' => "business/{$h_meta['business_type']}",
                'name' => $h_meta['business_name'] ?? 'default',
            ]
        );
    }
}
