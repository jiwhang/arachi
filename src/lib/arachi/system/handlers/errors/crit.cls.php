<?php
declare(strict_types=1);
namespace arachi\system\handlers\errors;

use arachi\system\handlers\errors;

/**
 * Critical Error Handler Class
 * 
 * Handles critical errors in the Arachi framework. Critical errors are severe
 * issues that may cause the application to fail or behave unexpectedly.
 * This class extends the base errors class to provide specialized handling
 * for critical errors that require immediate attention and may cause application
 * termination.
 * 
 * @package arachi
 * @subpackage system\handlers\errors
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @see arachi\system\handlers\errors
 */
/**
 * Critical Error Handler Class
 *
 * This class specializes in handling critical errors. It extends the base `errors`
 * handler class and is designed to register specific callable functions that will
 * be invoked when a critical error occurs, allowing for custom, immediate responses
 * to severe application issues.
 */
class crit
    extends errors {

    /**
     * Constructor for the Critical Error Handler.
     *
     * Initializes a new critical error handler instance. It registers the provided
     * callable function (`$f_handler`) to be executed when a critical error
     * with the specified `$code` (or 'DEFAULT') occurs.
     *
     * @param callable $f_handler The callable function or method that will handle the critical error.
     * @param string $code An optional specific error code. Defaults to 'DEFAULT' if not provided.
     */
    function __construct(
        callable $f_handler,
        string $code = 'DEFAULT',
    ) {

        // Call the parent constructor to register the handler for the 'crit' level.
        parent::__construct('crit', f_handler: $f_handler, code: $code);
    }
}
