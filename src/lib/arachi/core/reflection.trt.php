<?php
namespace arachi\core\reflection;

/**
 * Reflection capabilities trait for Arachi framework
 *
 * Provides reflection functionality for the Arachi framework.
 * Includes methods for class inspection, method calling, and capability checking.
 * Enables runtime type inspection and dynamic method invocation.
 *
 * @package Arachi
 * @subpackage Core.Reflection
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors\crit;
use arachi\system\summaries\summary;

trait implementations {

    /**
     * @return string
     */
    public function get_cls(): string {

        return '\\' . get_called_class();
    }

    /**
     * @return string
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
    protected function _is_local(): bool|string {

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
     * @return string
     */
    public function get_path(): string {

        $a_namespaces = explode('\\', get_called_class());
        
        return implode('/', $a_namespaces);
    }

    /**
     * @param string $capability
     * @return bool
     */
    public function capable_of(
        string $capability,
    ): bool {

        $cls = get_class($this);
        $a_traits = class_uses($cls);
        while($cls = get_parent_class($cls)) {
            $a_traits = array_merge(class_uses($cls), $a_traits);
        }
        if(!empty(preg_grep("/capabilities\\\\$capability$/", $a_traits))) {
            return TRUE;
        }

        return FALSE;
    }

    /**
      *
      *
      *
      */
    /*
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
*/

    /**
     * @param string $callback
     * @param string|null $resource
     * @param array $h_params
     * @param string|null $return_as
     * @param mixed|array $m_return
     * @param bool $b_passive
     * @param bool $b_summary
     * @return mixed
     */
    public function call_callback(
        string $callback,
        ?string $resource = NULL,
        array $h_params = [],
        ?string $return_as = NULL,
        mixed $m_return = [],
        bool $b_passive = FALSE,
        bool $b_summary = FALSE,
    ): mixed {

        $o_resource = empty($resource) ? $this : $this->get_resource_object(type: $resource);
        if(method_exists($o_resource, $callback) and is_callable([$o_resource, $callback])) {
            if($b_summary) {
                new summary(o_obj: $this, message: "Calling callback: $callback");
            }
            $return = $o_resource->{$callback}($h_params);
            if($return_as == 'array') {
                return [$return];
            } elseif($return_as) {
                return [$return_as => $return];
            } else {
                return $return;
            }
        }

        if($b_passive) {
            return $m_return ?? TRUE;
        }

        return new crit(message: "Cannot call callback '$callback'.");
    }
}