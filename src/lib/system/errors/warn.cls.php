<?php
declare(strict_types=1);
namespace system\errors;

use system\errors;
/**
 * Warning Error Handler Class
 * 
 * Handles warning errors in the Arachi framework. This class extends the base
 * errors class to provide specialized handling for warning-level issues that
 * are non-critical but should be addressed. Warnings indicate potential problems
 * or deprecated usage that may cause issues in future versions.
 * 
 * @package arachi
 * @subpackage system\errors
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @see arachi\system\errors
 */
/**
 * Warning Class
 *
 * Represents a warning-level error. This class extends the base `errors` class
 * and is used to log and handle messages that indicate potential problems or
 * deprecated usage that may not immediately halt execution but should be addressed.
 */
class warn
    extends errors {

    /**
     * Constructor for Warning Error Handler.
     *
     * Initializes a new warning error object with the specified message and an
     * optional code. It automatically sets the error level to 'WARN' and
     * triggers the system's error handling mechanism for warnings.
     *
     * @param string $message The warning message.
     * @param string|null $code An optional code associated with the warning.
     */
    public function __construct(
        string $message,
        ?string $code = NULL,
    ) {

        // Call the parent constructor, setting the error level to 'WARN'.
        parent::__construct(message: $message, level: 'WARN', code: $code);
        // Trigger the system's error handling mechanism for this warning.
        $this->_system_handle_error();
    }

    /**
     * Factory method for creating new warning objects.
     *
     * This static method provides a convenient way to instantiate a `warn` object,
     * leveraging the parent `_create_error` factory method to ensure consistency.
     *
     * @param string $message The warning message.
     * @param string|null $code Optional error code.
     * @return errors\warn A new `warn` object.
     */
    public static function create(
        string $message,
        ?string $code = null
    ): errors\warn {

        // Delegate to the parent's factory method, specifying 'warn' as the level.
        return parent::_create_error('warn', $message, $code);
    }

    /**
     * Delegates warning handling to the parent class's system error handler.
     *
     * This method ensures that warning messages are processed consistently
     * with other error types within the framework's centralized error handling system.
     *
     * @return mixed The result of the parent's error handling process.
     */
    protected function _system_handle_error(): mixed {

        // Call the parent's error handling method to process the warning.
        return parent::_system_handle_error();
    }
}
