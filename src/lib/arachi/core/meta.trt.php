<?php

namespace arachi\core\meta;

use arachi\system\errors;
use arachi\system\errors\crit;

/**
 * Meta data management trait for Arachi framework
 *
 * Provides meta data management functionality for the Arachi framework.
 * Includes methods for appending, getting, and setting meta data.
 * Supports both single and multiple meta data operations.
 *
 * @package Arachi
 * @subpackage Core.Meta
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
trait implementations {

    protected array $h_arachi_meta = [];

    /**
     * @param string|null $meta
     * @param mixed|null $value
     * @return bool|errors
     */
    public function append_meta(
        ?string $meta = NULL,
        mixed $value = NULL,
    ): bool|errors {

        return $this->append_property(property: 'h_arachi_meta', key: 'meta', value: $value);
    }

    /**
     * @param string|null $meta
     * @param array $a_meta
     * @param array $h_meta
     * @return mixed
     */
    public function get_meta(
        ?string $meta = NULL,
        array $a_meta = [],
        array $h_meta = [],
    ): mixed {

        $argc = func_num_args();

        if($argc == 0) {
          return $this->get_property(property: 'h_arachi_meta');
        }

        if($argc == 1 and $meta) {
            return $this->get_property(property:  'h_arachi_meta', key: $meta);
        }

        if($argc == 2 and !empty($a_meta)) {
            return $this->get_property(property: 'h_arachi_meta', a_keys:  $a_meta);
        }

        return new crit(message: 'Failed to parse $h_params.');
    }

    /**
     * @param string|null $meta
     * @param mixed|null $value
     * @param array $h_meta
     * @return bool|errors
     */
    public function set_meta(
        ?string $meta = NULL,
        mixed $value = NULL,
        array $h_meta = [],
    ): bool|errors {

        $argc = func_num_args();
        if($argc == 2 and $meta) {
            return $this->set_property(property: 'h_arachi_meta', value: $value, key: $meta);
        }

        if($argc == 3 and $h_meta) {
            return $this->set_property(property: 'h_arachi_meta', h_values: $h_meta);
        }

        return new crit(message: 'Failed to parse params for ' . get_called_class() . '::' . __METHOD__ . '()');
    }
}