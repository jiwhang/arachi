<?php
namespace arachi\tasks; 

/*
 *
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
    
    protected function _complete(
        array $h_params = [],
        array $h_args = []
    ): bool | errors {
        
        //Set HTTP response code.
        if(empty($HTTP_response_code = $this->get_output(['output' => 'HTTP_response_code']))) {
            return new crit(['message' => 'HTTP response code is not set.']);
        }
        $this->_HTTP_set_response_code(['code' => $HTTP_response_code]);

        //Set HTTP headers.
        if(!empty($a_HTTP_headers = $this->get_output(['output' => 'a_HTTP_headers']) ?? [])) {
            $this->_HTTP_set_header(['a_headers' => $a_HTTP_headers]);
        }

        //Set HTTP content
        $HTTP_content = $this->get_output(['output' => 'HTTP_content']);
        $this->_HTTP_set_content(['content' => $HTTP_content]);

        //Write summary
        new summary(['o_obj' => $this, 'message' => "HTTP code: $HTTP_response_code"]);
        new summary(['o_obj' => $this, 'message' => 'HTTP headers: ' . implode(', ', $a_HTTP_headers)]);
    
        return TRUE;
    }
}