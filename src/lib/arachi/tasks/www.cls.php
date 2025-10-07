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

use arachi\system\errors;
use arachi\system\errors\crit;
use arachi\system\summaries\summary;
use arachi\tasks;

abstract class www
    extends tasks
    implements
        \arachi\capabilities\HTTP\contracts,
        \arachi\capabilities\www\templating\contracts {

    use \arachi\capabilities\HTTP\implementations;
    use \arachi\capabilities\www\templating\implementations;

    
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
        if(empty($http_response_code = $this->get_output(output: 'http_response_code'))) {
            return new crit(message: 'HTTP response code is not set.');
        }
        $this->_http_set_response_code(code: $http_response_code);

        //Set HTTP headers.
        if(!empty($a_http_headers = $this->get_output(output: 'a_http_headers') ?? [])) {
            $this->_http_set_header(a_headers: $a_http_headers);
        }

        //Set HTTP content
        $http_content = $this->get_output(output: 'http_content');
        $this->_http_set_content(content: $http_content);

        //Write summary
        summary::write(o_obj: $this, message: "HTTP code: $http_response_code");
        summary::write(o_obj: $this, message: 'HTTP headers: ' . implode(', ', $a_http_headers));
    
        return TRUE;
    }
}