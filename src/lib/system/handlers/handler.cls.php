<?php
namespace arachi\system\handlers;

use arachi\system\errors\crit;
use arachi\system\handlers;

/**
 * Abstract handler class for Arachi framework
 *
 * Provides a structured and consistent way to handle various types of events
 * and processes within the Arachi framework. This class is designed to be
 * extended by concrete handler implementations that define specific behaviors
 * for handling different scenarios, such as error handling, event processing,
 * or other system-level tasks.
 *
 * @package Arachi
 * @subpackage System
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 *
 * @see system\handlers
 */
abstract class handler {

    /**
     * @var string|null The name of the handler, used for registration and retrieval.
     */
    protected ?string $s_name = null;

    /**
     * @var callable|null The callback function to be executed by the handler.
     */
    protected $f_callback = null;

    /**
     * Constructor for the handler class.
     *
     * @param string $s_name The name of the handler.
     * @param callable $f_callback The callback function to be executed.
     */
    public function __construct(
        string $s_name,
        callable $f_callback
    ) {
        $this->s_name = $s_name;
        $this->f_callback = $f_callback;
    }

    /**
     * Abstract method to be implemented by concrete handler classes.
     *
     * This method should contain the logic for handling the specific event or process
     * that the handler is responsible for. It can return a value or an error object.
     *
     * @return mixed The result of the handler's execution, or an error object on failure.
     */
    abstract public function handle();

    /**
     * Creates a new handler instance.
     *
     * @param string $s_name The name of the handler.
     * @param callable $f_callback The callback function.
     * @return handler A new handler instance.
     */
    public static function create(
        string $s_name,
        callable $f_callback
    ): handler {
        return new static($s_name, $f_callback);
    }
}