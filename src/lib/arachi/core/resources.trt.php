<?php
namespace arachi\core\resources;

/*
 *
 */
trait implementations {

    protected $h_arachi_resources = [];

    /**
      *
      *
      *
      */
    protected function _exists_resource(
        array $h_params = [],
        array $h_args = [
            'type' => [
                'required' => TRUE,
            ],
            'name' => [
                'required' => TRUE,
                'default' => 'default'
            ],
            'key' => [],
            'message' => [],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        //Get h_resources
        $h_resources = $this->get_property(['property' => 'h_arachi_resources']);

        //Resource exists?
        if(!isset($h_resources[$h_params['type']][$h_params['name']])) {
            return FALSE;
        }

        //Resource key exists?
        if(!empty($h_params['key']) and !isset($h_resources[$h_params['type']][$h_params['name']][$h_params['key']])) {
            return FALSE;
        }

        return TRUE;
    }

    /**
      *
      *
      *
      */
    protected function _get_resource(
        array $h_params = [],
        array $h_args = [
            'type' => [
                'required' => TRUE,
            ],
            'name' => [
                'required' => TRUE,
                'default' => 'default'
            ],
            'key' => [],
            'message' => [],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);


        $h_resource = $this->get_property(['property' => 'h_arachi_resources', 'key' => $h_params['type']]);

        if(empty($h_resource = $h_resource[$h_params['name']])) {
            return new \arachi\system\errors\crit(['message' => "Resource type / name: {$h_params['type']} /  {$h_params['name']} is not defined by the class: " . get_class($this)]);
        }

        if(!empty($h_params['key'])) {
            if(!array_key_exists($h_params['key'], $h_resource)) {
               return  new \arachi\system\errors\crit(['message' => "Resource key: {$h_params['key']} is not defined by the class: " . get_class($this)]);
            }
            return $h_resource[$h_params['key']];
        }

        if(empty($h_resource['cls'])) {
            return new \arachi\system\errors\crit(['message' => "Resource cls is not defined by the class: " . get_class($this)]);
        }

        return $this->get_object(
            [
                'cls' => $h_resource['cls'],
                'a_inherited_properties' => $h_resource['a_inherited_properties'] ?? [],
                'b_creator' => TRUE,
            ]
        );
    }
    
    /**
      *
      *
      *
      */
    public function get_resource_object(
        array $h_params = [],
        array $h_args = [
            'type' => [
                'required' => TRUE,
            ],
            'name' => [
                'required' => TRUE,
                'no_empty' => TRUE,
                'default' => 'default'
            ],
            'provider' => [
                'required' => TRUE,
                'default' => 'resource_provider',
            ],
            'h_params' => [],
            'key' => [],
            'message' => [],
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

        $h_resource = $o_provider->get_property(['property' => 'h_arachi_resources', 'key' => $h_params['type']]);
        if(empty($h_resource[$h_params['name']])) {
            return new \arachi\system\errors\crit(['message' => "Resource type / name: {$h_params['type']} /  {$h_params['name']} is not defined by the class: " . get_class($o_provider)]);
        }
        $h_resource = $h_resource[$h_params['name']];

        if(!empty($h_params['key'])) {
            if(!array_key_exists($h_params['key'], $h_resource)) {
               return  new \arachi\system\errors\crit(['message' => "Resource key: {$h_params['key']} is not defined by the class: " . get_class($o_provider)]);
            }
            return $h_resource[$h_params['key']];
        }

        if(empty($h_resource['cls'])) {
            return new \arachi\system\errors\crit(['message' => "Resource cls is not defined by the class: " . get_class($o_provider)]);
        }

        return $this->get_object(
            [
                'cls' => $h_resource['cls'],
                'h_params' => $h_params['h_params'] ?? [],
                'a_inherited_properties' => $h_resource['a_inherited_properties'] ?? []
            ]
        );
    }

    /**
      *
      *
      *
      */
    public function get_resource(
        array $h_params = [],
        array $h_args = [
            'resource' => [],
            'a_resources' => [],
            'provider' => [
                'required' => TRUE,
                'default' => 'resource_provider',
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
            return $o_provider->get_property(['property' => 'h_arachi_resources']);
        }

        if($argc == 1 and !empty($h_params['resource'])) {
            return $o_provider->get_property(['property' => 'h_arachi_resources', 'key' => $h_params['resource']]);
        }

        if($argc == 1 and !empty($h_params['a_resources'])) {
            return $o_provider->get_property(['property' => 'h_arachi_resources', 'a_keys' => $h_params['a_resources']]);
        }

        return new \arachi\system\errors\crit(['message' => 'Failed to parse $h_params.']);
    }

    /**
      *
      *
      *
      */
    public function set_resource(
        array $h_params = [],
        array $h_args = [
            'resource' => [],
            'value' => [],
            'h_resources' => [],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $argc = count($h_params);
        if($argc == 2 and !empty($h_params['resource']) and array_key_exists('value', $h_params)) {
            return $this->set_property(['property' => 'h_arachi_resources', 'key' => $h_params['resource'], 'value' => $h_params['value']]);
        }

        if($argc == 1 and array_key_exists('value', $h_params)) {
            return $this->set_property(['property' => 'h_arachi_resources', 'value' => $h_params['value']]);
        }

        if($argc == 1 and !empty($h_params['h_resources'])) {
            return $this->set_property(['property' => 'h_arachi_resources', 'h_values' => $h_params['h_resources']]);
        }

        return new \arachi\system\errors\crit(['message' => 'Failed to parse \'$h_params\' for ' . get_called_class() . '::' . __METHOD__ . '()']);
    }
}
