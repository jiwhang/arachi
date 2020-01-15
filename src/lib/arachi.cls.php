<?php
/**
 * Base class for the all arachi classes
 */
abstract class arachi
    implements
        \arachi\core\params\obligations,
        \arachi\core\reflection\obligations,
        \arachi\core\helper\obligations,
        \arachi\core\properties\obligations,
        \arachi\core\meta\obligations,
        \arachi\core\input\obligations,
        \arachi\core\output\obligations,
        \arachi\core\resources\obligations {

    use \arachi\core\params\implementations;
    use \arachi\core\reflection\implementations;
    use \arachi\core\helper\implementations;
    use \arachi\core\properties\implementations;
    use \arachi\core\meta\implementations;
    use \arachi\core\input\implementations;
    use \arachi\core\output\implementations;
    use \arachi\core\resources\implementations;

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
