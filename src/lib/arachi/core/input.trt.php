<?php
namespace arachi\core\input;

/*
 *
 */
trait implementations {

    protected $h_arachi_input = [];
    
    /**
      *
      *
      *
      */
    public function get_input(
        array $h_params = [],
        array $h_args = [
            'input' => [],
            'a_inputs' => [],
            'provider' => [
                'required' => TRUE,
                'default' => 'input_provider',
            ],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $o_provider = NULL;
        if($h_params['provider'] == 'self') {
        //Set $this as the provider.
            $o_provider = $this;
        } elseif(FALSE === ($o_provider = (new \arachi\system\processes\process())->system_get_process(['type' => $h_params['provider']]))) {
        //Can we find the specfied input provider?
            return new \arachi\system\errors\crit(['message' => "Cannot find provider '{$h_params['provider']}."]);
        }
        $argc = count($h_params) - 1;

        if($argc == 0) {
            return $o_provider->get_property(['property' => 'h_arachi_input']);
        }

        if($argc == 1 and !empty($h_params['input'])) {
            return $o_provider->get_property(['property' => 'h_arachi_input', 'key' => $h_params['input']]);
        }

        if($argc == 1 and !empty($h_params['a_inputs'])) {
            return $o_provider->get_property(['property' => 'h_arachi_input', 'a_keys' => $h_params['a_inputs']]);
        }

        return new \arachi\system\errors\crit(['message' => 'Failed to parse $h_params.']);
    }

    /**
      *
      *
      *
      */
    public function set_input(
        array $h_params = [],
        array $h_args = [
            'input' => [],
            'value' => [],
            'h_inputs' => [],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $argc = count($h_params);
        if($argc == 2 and !empty($h_params['input']) and array_key_exists('value', $h_params)) {
            return $this->set_property(['property' => 'h_arachi_input', 'key' => $h_params['input'], 'value' => $h_params['value']]);
        }

        if($argc == 1 and array_key_exists('value', $h_params)) {
            return $this->set_property(['property' => 'h_arachi_input', 'value' => $h_params['value']]);
        }

        if($argc == 1 and !empty($h_params['h_inputs'])) {
            return $this->set_property(['property' => 'h_arachi_input', 'h_values' => $h_params['h_inputs']]);
        }

        return new \arachi\system\errors\crit(['message' => 'Failed to parse \'$h_params\' for ' . get_called_class() . '::' . __METHOD__ . '()']);
    }

    /**
      *
      *
      *
      */
    public function merge_input(
        array $h_params = [],
        array $h_args = [
            'input' => [
                'required' => TRUE,
            ],
            'value' => [
                'required' => TRUE,
            ],
        ]
    ) {

        if(!$this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args])) {
            return $m_return;
        }

        //Only arrays can be merged.
        if(!is_array($h_params['value'])) {
            return new \arachi\system\errors\crit(['message' => 'Only array input values can be merged']);
        }

        //Get specified input
        $h_input = $this->get_input(['input' => $h_params['input'], 'provider' => 'self']);

        //If the input is NULL, initialize it as an array.
        if($h_input === NULL) {
            $h_input = [];
        }

        //Only arrays can be merged.
        if(!is_array($h_input)) {
            return new \arachi\system\errors\crit(['message' => 'Only array input values can be merged']);
        }

        //Merge the property
        $this->set_property(
            [
                'property' => 'h_arachi_input',
                'key' => $h_params['input'],
                'value' => array_replace_recursive($h_input, $h_params['value']),
            ]
        );

        return TRUE;
    }
}
