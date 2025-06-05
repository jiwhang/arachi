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
     * Create and initialize an object
     * 
     * Creates a new object of the specified class and initializes it with the provided parameters.
     * If inherited properties are specified, it will copy those properties from the current object
     * to the new object using getter and setter methods.
     * 
     * This method is a core utility for object creation throughout the framework,
     * particularly for resource management and dependency injection.
     *
     * @param string $cls The fully qualified class name to instantiate
     * @param array<string, mixed> $h_params Parameters to pass to the new object's constructor
     * @param array<int, string> $a_inherited_properties List of property names to inherit from the current object
     * @return object The newly created and initialized object
     */
    public function get_object(
        string $cls,
        array $h_params = [],
        array $a_inherited_properties = [],
    ): object;
}
