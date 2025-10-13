<?php
namespace arachi\system;

use arachi\system\errors;
use arachi\system\errors\debug;
use arachi\system\errors\error;
use arachi\system\errors\info;
use arachi\system\errors\notice;
use arachi\system\errors\warn;

/**
 * Interface for the core system class of the Arachi framework.
 *
 * Defines the contract for core system functionality, including error handling,
 * process management, and type identification.
 *
 * @package Arachi
 * @subpackage System
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
interface contracts {
    /**
     * Register system component
     *
     * Registers a system component with the framework.
     * Returns TRUE on success or an error object if registration fails.
     *
     * @return bool|errors TRUE on success or error object on failure
     */
    public static function register();

    /**
     * @param mixed $m_arg
     * @return bool|errors\error
     */
    public static function is_error(mixed $m_arg) : bool|errors\error;

    /**
     * @param mixed $m_arg
     * @return bool|errors\warn
     */
    public static function is_warning(mixed $m_arg) : bool|errors\warn;

    /**
     * @param mixed $m_arg
     * @return bool|errors\notice
     */
    public static function is_notice(mixed $m_arg) : bool|errors\notice;

    /**
     * @param mixed $m_arg
     * @return bool|errors\info
     */
    public static function is_info(mixed $m_arg) : bool|errors\info;

    /**
     * @param mixed $m_arg
     * @return bool|errors\debug
     */
    public static function is_debug(mixed $m_arg) : bool|errors\debug;

    /**
     * @param mixed $m_arg
     * @return bool|errors\crit
     */
    public static function is_crit(mixed $m_arg) : bool|errors\crit;

    /**
     * @param string $type
     * @return mixed
     */
    public static function get_process(string $type);

    /**
     * @param string $level
     * @param string $code
     * @return callable|bool
     */
    public static function get_handler(string $level, ?string $code = 'DEFAULT') : callable|bool;

    /**
     * @param string $level
     * @param callable $handler
     * @param string $code
     * @return callable|bool
     */
    public static function set_handler(string $level, callable $handler, string $code = 'DEFAULT') : callable|bool;

    /**
     * @return array<string, array{name: string, a_messages: array<string>}>
     */
    public function get_summary() : array;

    /**
     * @return array<string, array<int, array{
     *     message: string,
     *     code: string|null,
     *     ah_stack: array<int, array{
     *         file: string|null,
     *         class: string|null,
     *         line: int|null,
     *         function: string|null
     *     }>
     * }>>
     */
    public function get_error() : array;

    /**
     * @return array<string, array<int, array{
     *     message: string,
     *     code: string|null,
     *     ah_stack: array<int, array{
     *         file: string|null,
     *         class: string|null,
     *         line: int|null,
     *         function: string|null
     *     }>
     * }>>
     */
    public function get_exception() : array;
}