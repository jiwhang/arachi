<?php
namespace system\errors;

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

    /**
     * Checks if the given argument is an instance of `system\errors`.
     *
     * @param mixed $m_arg The argument to check.
     * @return bool|\system\errors The `errors` object if it's an instance, otherwise FALSE.
     */
    public static function is_errors(mixed $m_arg) : bool|\system\errors;

    /**
     * Checks if the given argument is an instance of `system\errors\error`.
     *
     * @param mixed $m_arg The argument to check.
     * @return bool|error The `error` object if it's an instance, otherwise FALSE.
     */
    public static function is_error(mixed $m_arg) : bool|error;

    /**
     * Checks if the given argument is an instance of `system\errors\warn`.
     *
     * @param mixed $m_arg The argument to check.
     * @return bool|warn The `warn` object if it's an instance, otherwise FALSE.
     */
    public static function is_warn(mixed $m_arg) : bool|warn;

    /**
     * Checks if the given argument is an instance of `system\errors\notice`.
     *
     * @param mixed $m_arg The argument to check.
     * @return bool|notice The `notice` object if it's an instance, otherwise FALSE.
     */
    public static function is_notice(mixed $m_arg) : bool|notice;

    /**
     * Checks if the given argument is an instance of `system\errors\info`.
     *
     * @param mixed $m_arg The argument to check.
     * @return bool|info The `info` object if it's an instance, otherwise FALSE.
     */
    public static function is_info(mixed $m_arg) : bool|info;

    /**
     * Checks if the given argument is an instance of `system\errors\debug`.
     *
     * @param mixed $m_arg The argument to check.
     * @return bool|debug The `debug` object if it's an instance, otherwise FALSE.
     */
    public static function is_debug(mixed $m_arg) : bool|debug;

    /**
     * Checks if the given argument is an instance of `system\errors\crit`.
     *
     * @param mixed $m_arg The argument to check.
     * @return bool|crit The `crit` object if it's an instance, otherwise FALSE.
     */
    public static function is_crit(mixed $m_arg) : bool|crit;
}
