<?php
namespace arachi\tasks; 

/**
 * WWW Task class for Arachi framework
 *
 * Abstract base class for web tasks in the Arachi framework.
 * Extends the tasks class and implements HTTP capabilities.
 * Provides web-specific functionality including HTTP response handling.
 *
 * @package Arachi
 * @subpackage Tasks.WWW
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\capabilities\HTTP\contracts;
use arachi\capabilities\HTTP\implementations;
use arachi\system\errors;
use arachi\system\errors\crit;
use arachi\system\summaries\summary;
use arachi\tasks;

abstract class WWW
    extends tasks
    implements contracts {

    use implementations;

    /**
     * Complete task execution
     *
     * Completes the task execution by setting HTTP response code, headers, and content.
     * Returns TRUE on success or an error object if any step fails.
     *
     * @param array{
     *     HTTP_response_code?: int,
     *     a_HTTP_headers?: array<string, string>,
     *     HTTP_content?: string
     * } $h_params Parameters for task completion
     * @return bool|errors TRUE on success or error object on failure
     */
    protected function _complete(
        array $h_params = [],
    ): bool | errors {
        
        //Set HTTP response code.
        if(empty($HTTP_response_code = $this->get_output(output: 'HTTP_response_code'))) {
            return new crit(message: 'HTTP response code is not set.');
        }
        $this->_HTTP_set_response_code(code: $HTTP_response_code);

        //Set HTTP headers.
        if(!empty($a_HTTP_headers = $this->get_output(output: 'a_HTTP_headers') ?? [])) {
            $this->_HTTP_set_header(a_headers: $a_HTTP_headers);
        }

        //Set HTTP content
        $HTTP_content = $this->get_output(output: 'HTTP_content');
        $this->_HTTP_set_content(content: $HTTP_content);

        //Write summary
        summary::write(o_obj: $this, message: "HTTP code: $HTTP_response_code");
        summary::write(o_obj: $this, message: 'HTTP headers: ' . implode(', ', $a_HTTP_headers));
    
        return TRUE;
    }
}