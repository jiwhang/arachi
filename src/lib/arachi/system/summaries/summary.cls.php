<?php
namespace arachi\system\summaries;

/*
 *
 */

use arachi\system;

class summary
    extends system{

    /**
      *
      *
      *
      */
    public function __construct(
        array $h_params = [],
        array $h_args = [
            'o_obj' => [
                'required' => TRUE,
            ],
            'message' => [
                'required' => TRUE,
            ],
        ]
    ) {


        if(self::$b_system_keep_summaries) {
            $hash = spl_object_hash($h_params['o_obj']);
            self::$ah_system_summaries[$hash]['name'] = get_class($h_params['o_obj']);
            self::$ah_system_summaries[$hash]['a_messages'][] = $h_params['message'];
        }    
    }
}