<?php
namespace arachi\core\helper;

/**
 * Helper interface for Arachi framework
 *
 * Defines the contract for helper functionality in the Arachi framework.
 * Implementing classes must provide utility methods for common operations.
 *
 * @package Arachi
 * @subpackage Core.Helper
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
interface contracts {

    /**
     * Create a URL-safe slug
     *
     * Generates a URL-safe slug from the provided parameters.
     * Supports customization through various options.
     *
     * @param array $h_params Parameters for slug creation
     * @param array $h_args Additional arguments for customization
     * @return string Generated slug
     */
    /*
    public function arachi_create_slug(
        array $h_params = [],
        array $h_args = [
            'name' => [
                'required' => TRUE,
            ],
        ]
    );


    /**
     * Get object instance
     *
     * Creates and returns an instance of the specified class with the given parameters.
     * Supports inheritance of properties from parent classes.
     *
     * @param string $cls Class name to instantiate
     * @param array $h_params Parameters to pass to the class constructor
     * @param array $a_inherited_properties Properties to inherit from parent classes
     * @return object Instance of the specified class
     */
    public function get_object(
        string $cls,
        array $h_params = [],
        array $a_inherited_properties = [],
    ): object;
}