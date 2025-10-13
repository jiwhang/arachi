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
interface contracts {
    /**
     * Get error message.
     *
     * Returns the error message associated with this error.
     *
     * @return string The error message.
     */
    public function get_message(): string;
}