<?php
namespace arachi\system\errors;

/**
 * Interface for error handling in the Arachi framework.
 *
 * Defines the contract for error objects, ensuring they provide
 * a consistent way to retrieve error messages.
 *
 * @package Arachi
 * @subpackage System\Errors
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

/**
 * Error Contracts Interface
 *
 * This interface defines the contract for error objects within the Arachi framework.
 * Implementations must provide a method to retrieve the error message, ensuring
 * a standardized way to access error descriptions.
 */
interface contracts {
    /**
     * Retrieves the error message associated with this error object.
     *
     * @return string The descriptive error message.
     */
    public function get_message(): string;
}
