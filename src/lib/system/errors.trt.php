<?php
declare(strict_types=1);
namespace system\errors;

use system\errors;
use system\errors\crit;
use system\errors\debug;

/**
 * Error Checker Trait
 *
 * Provides methods to check the type of error objects.
 *
 * @package Arachi
 * @subpackage System\Errors
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
trait implementations {
    public static function is_error_object(mixed $m_arg) : bool|errors {

        // Check if the argument is an instance of the specific error class.
        if($m_arg instanceof errors\error) {
            return $m_arg;
        }

        return FALSE;
    }

    /**
     * Checks if the given argument is an instance of `arachi\system\errors\error`.
     *
     * This utility method provides a standardized way to determine if a variable
     * holds a framework-specific error object of type `error`.
     *
     * @param mixed $m_arg The argument to check.
     * @return bool|errors\error The `error` object if it's an instance, otherwise FALSE.
     */
    public static function is_error(mixed $m_arg) : bool|errors\error {

        // Check if the argument is an instance of the specific error class.
        if($m_arg instanceof errors\error) {
            return $m_arg;
        }

        return FALSE;
    }

    /**
     * Checks if the given argument is an instance of `arachi\system\errors\warn`.
     *
     * This utility method provides a standardized way to determine if a variable
     * holds a framework-specific error object of type `warn`.
     *
     * @param mixed $m_arg The argument to check.
     * @return bool|errors\warn The `warn` object if it's an instance, otherwise FALSE.
     */
    public static function is_warn(mixed $m_arg) : bool|errors\warn {

        // Check if the argument is an instance of the specific warning class.
        if($m_arg instanceof errors\warn) {
            return $m_arg;
        }

        return FALSE;
    }

    /**
     * Checks if the given argument is an instance of `arachi\system\errors\notice`.
     *
     * This utility method provides a standardized way to determine if a variable
     * holds a framework-specific error object of type `notice`.
     *
     * @param mixed $m_arg The argument to check.
     * @return bool|errors\notice The `notice` object if it's an instance, otherwise FALSE.
     */
    public static function is_notice(mixed $m_arg) : bool|errors\notice  {

        // Check if the argument is an instance of the specific notice class.
        if($m_arg instanceof errors\notice) {
            return $m_arg;
        }

        return FALSE;
    }

    /**
     * Checks if the given argument is an instance of `arachi\system\errors\info`.
     *
     * This utility method provides a standardized way to determine if a variable
     * holds a framework-specific error object of type `info`.
     *
     * @param mixed $m_arg The argument to check.
     * @return bool|errors\info The `info` object if it's an instance, otherwise FALSE.
     */
    public static function is_info(mixed $m_arg) : bool|errors\info  {

        // Check if the argument is an instance of the specific info class.
        if($m_arg instanceof errors\info) {
            return $m_arg;
        }

        return FALSE;
    }

    /**
     * Checks if the given argument is an instance of `arachi\system\errors\debug`.
     *
     * This utility method provides a standardized way to determine if a variable
     * holds a framework-specific error object of type `debug`.
     *
     * @param mixed $m_arg The argument to check.
     * @return bool|errors\debug The `debug` object if it's an instance, otherwise FALSE.
     */
    public static function is_debug(mixed $m_arg) : bool|errors\debug {

        // Check if the argument is an instance of the specific debug class.
        if($m_arg instanceof debug) {
            return $m_arg;
        }

        return FALSE;
    }

    /**
     * Checks if the given argument is an instance of `arachi\system\errors\crit`.
     *
     * This utility method provides a standardized way to determine if a variable
     * holds a framework-specific error object of type `crit`.
     *
     * @param mixed $m_arg The argument to check.
     * @return bool|system\errors\crit The `crit` object if it's an instance, otherwise FALSE.
     */
    public static function is_crit(mixed $m_arg) : bool|errors\crit {

        // Check if the argument is an instance of the specific critical error class.
        if($m_arg instanceof crit) {
            return $m_arg;
        }

        return FALSE;
    }

    /**
     * Checks if the given argument is an instance of `system\errors`.
     *
     * This utility method provides a standardized way to determine if a variable
     * holds any type of framework-specific error object.
     *
     * @param mixed $m_arg The argument to check.
     * @return bool|errors The `errors` object if it's an instance, otherwise FALSE.
     */
    public static function is_errors(mixed $m_arg) : bool|errors {
        if ($m_arg instanceof errors) {
            return $m_arg;
        }
        return false;
    }
}