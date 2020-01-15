<?php
namespace arachi\tasks; 

/*
 *
 */
abstract class WWW
    extends \arachi\tasks
    implements \arachi\capabilities\HTTP\obligations {

    use \arachi\capabilities\HTTP\implementations;
    
    protected function _complete(
        array $h_params = [],
        array $h_args = []
    ) {
        
        //Set HTTP response code.
        if(empty($HTTP_response_code = $this->get_output(['output' => 'HTTP_response_code']))) {
            return new \arachi\system\errors\crit(['message' => 'HTTP response code is not set.']);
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
        new \arachi\system\summaries\summary(['o_obj' => $this, 'message' => "HTTP code: $HTTP_response_code"]);
        new \arachi\system\summaries\summary(['o_obj' => $this, 'message' => "HTTP headers: " . implode(', ', $a_HTTP_headers)]);
    
        return TRUE;
    }
}
