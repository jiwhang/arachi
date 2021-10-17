<?php
namespace arachi\system\summaries;

/*
 *
 */

use arachi\system;

class summary
    extends system{

    /**
     * @param object $o_obj
     * @param string $message
     */
    public function __construct(
        object $o_obj,
        string $message,
    ) {

        if(self::$b_system_keep_summaries) {
            $hash = spl_object_hash($o_obj);
            self::$ah_system_summaries[$hash]['name'] = get_class($o_obj);
            self::$ah_system_summaries[$hash]['a_messages'][] = $message;
        }
    }
}