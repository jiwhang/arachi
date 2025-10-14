<?php
namespace arachi\core\helper;

/**
 * Helper Interface for Arachi Framework
 *
 * This file defines the `contracts` interface for helper functionality within
 * the Arachi framework. It specifies the methods that any class implementing
 * helper capabilities must provide, ensuring a consistent API for common
 * utility operations and object management.
 *
 * @package Arachi
 * @subpackage Core.Helper
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

/**
 * Helper Contracts Interface
 *
 * This interface defines the contract for classes that provide helper utilities.
 * Implementations must provide methods for common operations such as object
 * creation and potentially string manipulation (e.g., slug generation).
 */
interface contracts {

    /**
     * This commented-out method (`arachi_create_slug`) would typically define a contract
     * for generating a URL-safe slug from a given string. It would involve cleaning
     * and transforming the input to create a web-friendly identifier.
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
    */

    /**
     * Creates and initializes a new object of the specified class.
     *
     * This method is a core utility for object creation throughout the framework.
     * It can pass parameters to the new object's constructor and optionally
     * inherit properties from the current object using getter and setter methods.
     *
     * @param string $cls The fully qualified class name to instantiate.
     * @param array<string, mixed> $h_params Parameters to pass to the new object's constructor.
     * @param array<int, string> $a_inherited_properties A list of property names to inherit from the current object.
     * @return object The newly created and initialized object.
     */
    public function get_object(
        string $cls,
        array $h_params = [],
        array $a_inherited_properties = [],
    ): object;
}