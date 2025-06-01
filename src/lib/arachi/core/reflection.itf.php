<?php
namespace arachi\core\reflection;

/**
 * Reflection interface for Arachi framework
 *
 * Defines the contract for reflection capabilities in the Arachi framework.
 * Implementing classes must provide methods for introspecting and managing class information.
 *
 * @package Arachi
 * @subpackage Core.Reflection
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
interface contracts {

    /**
     * @return string
     */
    public function get_cls(): string;

    /**
     * @return string
     */
    public function get_name(): string;

    /**
     * @return string
     */
    public function get_path(): string;

    /**
     * Check capability
     *
     * Checks if the class implements a specific capability.
     *
     * @param string $capability Name of the capability to check
     * @return bool TRUE if the class implements the capability
     */
    public function capable_of(
        string $capability,
    ): bool;

    /**
      *
      *
      *
      */
    /*
    public function is_instantiable(
        array $h_params = [],
        array $h_args = [
            'cls' => [
                'required' => TRUE,
            ]
        ]
    );
    */

    /**
      *
      *
      *
      */
    public function call_callback(
        string $callback,
        ?string $resource = NULL,
        array $h_params = [],
        ?string $return_as = NULL,
        mixed $m_return = [],
        bool $b_passive = FALSE,
        bool $b_summary = FALSE,
    ): mixed;
}