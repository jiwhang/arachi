<?php
namespace arachi\core\output;

/**
 * Output management trait for Arachi framework
 *
 * Provides output handling functionality for the Arachi framework.
 * Includes methods for getting, setting, appending, and merging outputs.
 * Supports both single and multiple output operations.
 *
 * @package Arachi
 * @subpackage Core.Output
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors;
use arachi\system\errors\crit;

trait implementations {

    use \arachi\core\properties\implementations;

    protected array $h_arachi_output = [];

    /**
     * @param string|null $output
     * @param array $a_outputs
     * @return mixed
     */
    public function get_output(
        ?string  $output = NULL,
        array $a_outputs = [],
    ): mixed {

        $argc = func_num_args();
        
        if($argc == 0) {
            return $this->get_property(property: 'h_arachi_output');
        }

        if($argc == 1 and $output) {
            return $this->get_property(property: 'h_arachi_output', key: $output);
        }

        if($argc == 2 and $a_outputs) {
            return $this->get_property(property: 'h_arachi_output', a_keys: $a_outputs);
        }

        return new crit(message: 'Failed to parse params for ' . get_called_class() . '::' . __METHOD__ . '()');
    }

    /**
     * @param string|null $output
     * @param mixed|null $value
     * @param array $h_output
     * @return bool|errors
     */
    public function set_output(
        ?string $output = NULL,
        mixed $value = NULL,
        array $h_output = [],
    ): bool|errors {

        $argc = func_num_args();

        if($argc == 2 and $output) {
            return $this->set_property(property: 'h_arachi_output', value: $value, key: $output);
        }

        if($argc == 3 and $h_output) {
            return $this->set_property(property: 'h_arachi_output', h_values: $h_output);
        }

        return new crit(message: 'Failed to parse params for ' . get_called_class() . '::' . __METHOD__ . '()');
    }

    /**
     * @param string|null $output
     * @param mixed|null $value
     * @param array $h_output
     * @return bool|errors
     */
    public function append_output(
        ?string $output = NULL,
        mixed $value = NULL,
        array $h_output = [],
    ): bool|errors {

        $argc = func_num_args();

        if($argc == 2 and $output) {
            return $this->append_property(property: 'h_arachi_output', key: $output, value: $value);
        }
        /*
        if($argc == 1 and !empty($h_params['h_arachi_output'])) {
            return $this->set_property(array('property' => 'h_arachi_output', 'h_values' => $h_params['h_arachi_output']));
        }
        */

        return new crit(message: 'Failed to parse params for ' . get_called_class() . '::' . __METHOD__ . '()');
    }

    /**
     * @param string|null $output
     * @param mixed|null $value
     * @return bool|errors
     */
    public function merge_output(
        ?string $output = NULL,
        mixed $value = NULL,
    ): bool|errors {

        //Only arrays can be merged.
        if(!is_array($value)) {
            return new crit(message: 'Only array output values can be merged');
        }

        //Get specified output
        $h_output = $this->get_output(output: $output);

        //If the output is NULL, initialize it as an array.
        if($h_output === NULL) {
            $h_output = [];
        }
        //Only arrays can be merged.
        if(!is_array($h_output)) {
            return new crit(message: 'Only array output values can be merged');
        }

        return $this->set_property(
            property: 'h_arachi_output',
            value: array_replace_recursive($h_output, $value),
            key: $output,
        );
    }
}