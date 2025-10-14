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
class crit
    extends errors {

    /**
     * Constructor for Critical Error Handler
     * 
     * Initializes a new critical error handler instance with the specified
     * error handler function and error code.
     * 
     * @param callable $f_handler The error handler function to be called
     * @param string $code The error code identifier (defaults to 'DEFAULT')
     */
    function __construct(
        callable $f_handler,
        string $code = 'DEFAULT',
    ) {

        parent::__construct('crit', f_handler: $f_handler, code: $code);
    }
}