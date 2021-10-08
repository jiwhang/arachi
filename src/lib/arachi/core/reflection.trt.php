<?php
namespace arachi\core\reflection;

/*
 *
 */

use arachi\system\errors\crit;
use arachi\system\summaries\summary;
use ReflectionClass;

trait implementations {

    /**
      *
      *
      *
      */
    public function get_cls(): string {

        return '\\' . get_called_class();
    }

    /**
      *
      *
      *
      */
    public function get_name(): string {

        $a_names = explode('\\', get_called_class());

        return array_pop($a_names);
    }

    /**
      *
      *
      *
      */
    protected function _is_local() {

       $a_path = explode('\\', get_class($this));
       if($a_path[0] != 'arachi') {
           return $a_path[0];
       }

       return FALSE;
    }

    /*
    public function arachi_get_domain(
        array $h_params = [],
        array $h_args = [
            'want' => [
                'required' => TRUE,
                'default' => 'string',
                'a_values' => ['array', 'string']
            ]
        ]
    ) {

        $a_available_types = ['apps', 'capabilities', 'helpers', 'services', 'tasks'];

        $a_frags = explode('\\', get_called_class());

        $a_domains = [];
        $domain = NULL;
        foreach($a_frags as $frag) {
            if(!in_array($frag, $a_available_types)) {
                $a_domains[] = "$domain\\$frag";
            } else {
                break;
            }
        }

        if($h_params['want'] == 'array') {
            return $a_domains;
        }

        return empty($a_domains) ? NULL : end($a_domains);
    }

    public function arachi_get_domain_path(
        array $h_params = [],
        array $h_args = [
            'want' => [
                'required' => TRUE,
                'default' => 'string',
                'a_values' => ['array', 'string']
            ]
        ]
    ) {

        $a_domains = $this->arachi_get_domain(['want' => 'array']);

        if($h_params['want'] == 'array') {
            $a_domain_paths = [];
            foreach($a_domains as $domain) {
                $a_domain_paths[] = str_replace('\\', '/', ltrim($domain, '\\'));
            }
            return $a_domain_paths;
        }

        return empty($a_domains) ? NULL : str_replace('\\', '/', ltrim(end($a_domains), '\\'));
    }
    
    protected function _arachi_get_type(
        array $h_params = [],
        array $h_args = []
    ) {

        $a_frags = explode('\\', get_called_class());
        $a_domains = $this->arachi_get_domain();
        $a_frags = array_diff_assoc($a_frags, $a_domains);

        return $a_frags[count($a_domains) + 1];
    }
    */

    /**
      *
      *
      *
      */
    protected function _get_path(): string {

        $a_namespaces = explode('\\', get_called_class());
        
        return implode('/', $a_namespaces);
    }

    /**
      *
      *
      *
      */
    public function capable_of(
        array $h_params = [],
        array $h_args = [
            'capability' => [
                'required' => TRUE,
            ]
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $cls = get_class($this);
        $a_traits = class_uses($cls);
        while($cls = get_parent_class($cls)) {
            $a_traits = array_merge(class_uses($cls), $a_traits);
        }
        if(!empty(preg_grep("/capabilities\\\\{$h_params['capability']}$/", $a_traits))) {
            return TRUE;
        }

        return FALSE;
    }

    /**
      *
      *
      *
      */
    public function is_instantiable(
        array $h_params = [],
        array $h_args = [
            'cls' => [
                'required' => TRUE,
            ]
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);
        
        $o_rfl = new ReflectionClass($h_params['cls']);

        return $o_rfl->IsInstantiable();
    }

    public function call_callback(
        array $h_params = [],
        array $h_args = [
            'resource' => [],
            'callback' => [
                'required' => TRUE, 
            ],
            'h_params' => [
                'default' => [],
            ],
            'return_as' => [
                'default' => NULL,
            ],
            'm_return' => [],
            'b_passive' => [],
            'b_summary' => [],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);
        
        $o_resource = empty($h_params['resource']) ? $this : $this->get_resource_object(['type' => $h_params['resource']]);
        if(method_exists($o_resource, $h_params['callback']) and is_callable([$o_resource, $h_params['callback']])) {
            if(!empty($h_params['b_summary'])) {
                new summary(['o_obj' => $this, 'message' => "Calling callback: {$h_params['callback']}"]);
            }
            $return = $o_resource->{$h_params['callback']}($h_params['h_params']);
            if($h_params['return_as'] == 'array') {
                return [$return];
            } elseif(!empty($h_params['return_as'])) {
                return [$h_params['return_as'] => $return]; 
            } else {
                return $return;
            }
        }

        if(!empty($h_params['b_passive'])) {
            return $h_params['m_return'] ?? TRUE;
        }

        return new crit(['message' => "Cannot call callback '{$h_params['callback']}'."]);
    }
}
