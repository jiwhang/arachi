<?php
namespace arachi\core\meta;

/*
 *
 */
trait implementations {

    protected $h_arachi_meta = [];

    /**
      *
      *
      *
      */
    public function get_meta(
        array $h_params = [],
        array $h_args = [
            'meta' => [],
            'a_meta' => [],
            'h_meta' => [],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $argc = count($h_params);
        if($argc == 0) {
          return $this->get_property(['property' => 'h_arachi_meta']);
        }

        if($argc == 1 and !empty($h_params['meta'])) {
            return $this->get_property(['property' => 'h_arachi_meta', 'key' => $h_params['meta']]);
        }

        if($argc == 1 and !empty($h_params['a_meta'])) {
            return $this->get_property(['property' => 'h_arachi_meta', 'a_keys' => $h_params['a_meta']]);
        }

        return new \arachi\system\errors\crit(['message' => 'Failed to parse $h_params.']);
    }

    /**
      *
      *
      *
      */
    public function set_meta(
        array $h_params = [],
        array $h_args = [
            'meta' => [],
            'value' => [],
            'h_meta' => [],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $argc = count($h_params);
        if($argc == 2 and !empty($h_params['meta']) and array_key_exists('value', $h_params)) {
            return $this->set_property(['property' => 'h_arachi_meta', 'key' => $h_params['meta'], 'value' => $h_params['value']]);
        }

        if($argc == 1 and !empty($h_params['h_meta'])) {
            return $this->set_property(['property' => 'h_arachi_meta', 'h_values' => $h_params['h_meta']]);
        }

        return new \arachi\system\errors\crit(['message' => 'Failed to parse \'$h_params\' for ' . get_called_class() . '::' . __METHOD__ . '()']);
    }

    /**
      *
      *
      *
      */
    public function append_meta(
        array $h_params = [],
        array $h_args = [
            'meta' => [
                'required' => TRUE,
            ],
            'value' => [
                'required' => TRUE,
            ],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        return $this->append_property(['property' => 'h_arachi_meta', 'key' => $h_params['meta'], 'value' => $h_params['value']]);
    }
}
