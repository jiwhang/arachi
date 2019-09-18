<?php
namespace arachi\core\output;

/*
 *
 */
trait implementations {

    protected $h_arachi_output = [];

    /**
      *
      *
      *
      */
    public function get_output(
        array $h_params = [],
        array $h_args = [
            'output' => [],
            'a_outputs' => [],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $argc = count($h_params);
        
        if($argc == 0) {
            return $this->get_property(['property' => 'h_arachi_output']);
        }

        if($argc == 1 and !empty($h_params['output'])) {
            return $this->get_property(['property' => 'h_arachi_output', 'key' => $h_params['output']]);
        }

        if($argc == 1 and !empty($h_params['a_outputs'])) {
            return $this->get_property(['property' => 'h_arachi_output', 'a_keys' => $h_params['a_outputs']]);
        }

        return new \arachi\system\errors\crit(['message' => 'Failed to parse \'$h_params\' for ' . get_called_class() . '::' . __METHOD__ . '()']);
    }

    /**
      *
      *
      *
      */
    public function set_output(
        array $h_params = [],
        array $h_args = [
            'output' => [],
            //'key' => [],
            'value' => [],
            'h_output' => [],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $argc = count($h_params);

        if($argc == 2 and !empty($h_params['output']) and array_key_exists('value', $h_params)) {
            return $this->set_property(['property' => 'h_arachi_output', 'key' => $h_params['output'], 'value' => $h_params['value']]);
        }

        if($argc == 1 and !empty($h_params['h_output'])) {
            return $this->set_property(['property' => 'h_arachi_output', 'h_values' => $h_params['h_output']]);
        }

        return new \arachi\system\errors\crit(['message' => 'Failed to parse \'$h_params\' for ' . get_called_class() . '::' . __METHOD__ . '()']);
    }

    /**
      *
      *
      *
      */
    public function append_output(
        array $h_params = [],
        array $h_args = [
            'output' => [],
            'value' => [],
            'h_output' => [],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $argc = count($h_params);

        if($argc == 2 and !empty($h_params['output']) and array_key_exists('value', $h_params)) {
            return $this->append_property(['property' => 'h_arachi_output', 'key' => $h_params['output'], 'value' => $h_params['value']]);
        }
        /*
        if($argc == 1 and !empty($h_params['h_arachi_output'])) {
            return $this->set_property(array('property' => 'h_arachi_output', 'h_values' => $h_params['h_arachi_output']));
        }
        */

        return new \arachi\system\errors\crit(['message' => 'Failed to parse \'$h_params\' for ' . get_called_class() . '::' . __METHOD__ . '()']);
    }

    /**
      *
      *
      *
      */
    public function merge_output(
        array $h_params = [],
        array $h_args = [
            'output' => [
                'required' => TRUE,
            ],
            'value' => [
                'required' => TRUE,
            ],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        //Only arrays can be merged.
        if(!is_array($h_params['value'])) {
            return new \arachi\system\errors\crit(['message' => 'Only array output values can be merged']);
        }

        //Get specified output
        $h_output = $this->get_output(['output' => $h_params['output']]);

        //If the output is NULL, initialize it as an array.
        if($h_output === NULL) {
            $h_output = [];
        }
        //Only arrays can be merged.
        if(!is_array($h_output)) {
            return new \arachi\system\errors\crit(['message' => 'Only array output values can be merged']);
        }

        return $this->set_property(
            [
                'property' => 'h_arachi_output',
                'key' => $h_params['output'],
                'value' => array_replace_recursive($h_output, $h_params['value']),
            ]
        );
    }
}
