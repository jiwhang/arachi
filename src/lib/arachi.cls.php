<?php

use arachi\core\resources\contracts;
use arachi\core\resources\implementations;

/**
 * Base class for the all arachi classes
 */
abstract class arachi
    implements
        \arachi\core\params\contracts,
        \arachi\core\reflection\contracts,
        \arachi\core\helper\contracts,
        \arachi\core\properties\contracts,
        \arachi\core\meta\contracts,
        \arachi\core\input\contracts,
        \arachi\core\output\contracts,
        contracts {

    use \arachi\core\params\implementations;
    use \arachi\core\reflection\implementations;
    use \arachi\core\helper\implementations;
    use \arachi\core\properties\implementations;
    use \arachi\core\meta\implementations;
    use \arachi\core\input\implementations;
    use \arachi\core\output\implementations;
    use implementations;

    /**
     *
     */
    public function __construct(
        array $h_params = [],
        array $h_args = [
            'h_properties' => [],
            'h_fields'     => [],
            'h_inputs'     => [],
            'h_resources'  => [],
            'h_outputs'    => []
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        //Inflate properties
        if(!empty($h_params['h_properties'])) {
            $this->set_property(['h_properties' => $h_params['h_properties']]);
        }

        /*
        //Inflate fields
        if(!empty($h_params['h_fields'])) {
            $this->arachi_set_field(['h_fields' => $h_params['h_fields']]);
        }
        */

        //Inflate input
        if(!empty($h_params['h_inputs'])) {
            $this->set_input(['h_inputs' => $h_params['h_inputs']]);
        }

        //Inflate resources
        if(!empty($h_params['h_resources'])) {
            $this->set_resource(['h_resources' => $h_params['h_resources']]);
        }

        return TRUE;
    }

    function __call($method, $m_args) {

        trigger_error('Call to undefined method ' . get_class($this) . '::' . $method . '()', E_USER_ERROR);
    }
}