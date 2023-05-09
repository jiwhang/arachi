<?php

use arachi\system\errors;
use arachi\core\helper;
use arachi\core\input;
use arachi\core\meta;
use arachi\core\output;
use arachi\core\params;
use arachi\core\properties;
use arachi\core\reflection;
use arachi\core\resources;

/**
 * Base class for the all arachi classes
 *
 */
abstract class arachi
    implements
        params\contracts,
        reflection\contracts,
        helper\contracts,
        properties\contracts,
        meta\contracts,
        input\contracts,
        output\contracts,
        resources\contracts {

    use params\implementations;
    use reflection\implementations;
    use helper\implementations;
    use properties\implementations;
    use meta\implementations;
    use input\implementations;
    use output\implementations;
    use resources\implementations;

    /**
     * @param array $h_properties
     * @param array $h_inputs
     * @param array $h_resources
     * @param array $h_outputs
     */
    public function __construct(
        array $h_properties = [],
        //array $h_fields = [],
        array $h_inputs = [],
        array $h_resources = [],
        array $h_outputs =[],
    ) {

        //Inflate properties
        if(!empty($h_properties)) {
            $this->set_property(h_properties:  $h_properties);
        }

        /*
        //Inflate fields
        if(!empty($h_fields)) {
            $this->arachi_set_field(['h_fields' => $h_fields]);
        }
        */

        //Inflate input
        if(!empty($h_inputs)) {
            $this->set_input(h_inputs: $h_inputs);
        }

        //Inflate output
        if(!empty($h_outputs)) {
            $this->set_output(h_output: $h_outputs);
        }

        //Inflate resources
        if(!empty($h_resources)) {
            $this->set_resource(h_resources: $h_resources);
        }

        return TRUE;
    }

    /**
     * @param string $name
     * @return mixed
     */
    public function __get(string $name) {

        if($this->property_exists(property: $name)) {
            return $this->get_property(property: $name);
        }

        trigger_error('Undefined property ' . get_class($this) . '::' . $name, E_USER_ERROR);
    }

    /**
     * @param string $name
     * @param mixed $value
     * @return bool|errors
     */
    public function __set(string $name, mixed $value) {

        if($this->property_exists(property: $name)) {
            return $this->set_property(property:  $name, value:  $value);
        }

        trigger_error('Undefined property ' . get_class($this) . '::' . $name, E_USER_ERROR);
    }

    /**
     * @param string $method
     * @param mixed $m_args
     */
    public function __call(string $method, mixed $m_args) {

        trigger_error('Call to undefined method ' . get_class($this) . '::' . $method . '()', E_USER_ERROR);
    }
}