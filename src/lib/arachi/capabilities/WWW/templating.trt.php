<?php
namespace arachi\capabilities\WWW\templating;

/**
 * WWW Templating capabilities trait for Arachi framework
 *
 * Provides functionality for template management in web applications.
 * Includes methods for template validation, translation, and content retrieval.
 *
 * @package Arachi
 * @subpackage Capabilities.WWW.Templating
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors\crit;
use arachi\system\summaries\summary;

trait implementations {

    public function WWW_validate_tpl() {

        $h_tpl = $this->get_input(['input' => 'h_tpl']);
        if(empty($h_tpl['TPL_theme'])) {
            return new crit(message: "'TPL_theme' is not defined in 'input'.");
        }

        if(empty($h_tpl['TPL_base_path'])) {
            return new crit(message: "'TPL_base_path' is not defined in 'input'.");
        }

        return TRUE;
    }

    public function WWW_translate_tpl() {

        $h_tpl = $this->get_input(['input' => 'h_tpl']);

        $this->merge_output(
            [
                'output' => 'h_tpl',
                'value' => [
                    'base_path' => $h_tpl['TPL_base_path'],
                    'theme' => $h_tpl['TPL_theme'],
                ],
            ]
        );

        return TRUE;
    }

    public function WWW_get_tpl_files(
        array $h_params = [],
        array $h_args = [
            'type' => [
                'required' => TRUE,
            ],
            'name' => [],
            'op' => []
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $h_tpl = $this->get_output(['output' => 'h_tpl']);
        
        $a_tpl_task_paths = [];
        if(!empty($tpl_task_path = $this->get_meta(['meta' => 'tpl']))) {
            $a_tpl_task_paths = explode('/', $tpl_task_path);
        }
        array_unshift($a_tpl_task_paths, NULL);

        $a_tpl_files = [];
        $h_tpl_files = [];
        $task_path = NULL;
        while(!empty($a_tpl_task_paths)) {
            if(!empty($frag = array_shift($a_tpl_task_paths))) {
                $task_path .= "$frag/";
            }
            $file_name = NULL;
            foreach([NULL, '.pp', '.ap', '.rap'] as $attribute) {
           
                //region.tpl.php
                $file_name = "{$h_params['type']}$attribute.tpl.php";
                $tpl_file = "{$h_tpl['base_path']}/$task_path$file_name";
                if(is_readable($tpl_file)) {
                    $a_tpl_files[] = $tpl_file;
                    $h_tpl_files[$file_name][] = count($a_tpl_files) - 1;
                }

                //region-footer.tpl.php
                if(!empty($h_params['name'])) {
                    $file_name = "{$h_params['type']}-{$h_params['name']}$attribute.tpl.php";
                    $tpl_file = "{$h_tpl['base_path']}/$task_path$file_name";
                    if(is_readable($tpl_file)) {
                        $a_tpl_files[] = $tpl_file;
                        $h_tpl_files[$file_name][] = count($a_tpl_files) - 1;
                    }
                }

                //region-list.tpl.php
                if(!empty($h_params['op'])) { 
                    $file_name = "{$h_params['type']}-{$h_params['op']}$attribute.tpl.php";
                    $tpl_file = "{$h_tpl['base_path']}/$task_path$file_name";
                    if(is_readable($tpl_file)) {
                        $a_tpl_files[] = $tpl_file;
                        $h_tpl_files[$file_name][] = count($a_tpl_files) - 1;
                    }
                }

                //region-footer-list.tpl.php
                if(!empty($h_params['op']) and !empty($h_params['name'])) { 
                    $file_name = "{$h_params['type']}-{$h_params['name']}-{$h_params['op']}$attribute.tpl.php";
                    $file_name_ap = "{$h_params['type']}-{$h_params['name']}-{$h_params['op']}.ap.tpl.php";
                    $tpl_file = "{$h_tpl['base_path']}/$task_path$file_name";
                    if(is_readable($tpl_file)) {
                        $a_tpl_files[] = $tpl_file;
                        $h_tpl_files[$file_name][] = count($a_tpl_files) - 1;
                        if($attribute == '.rap') {
                            if(!empty($h_tpl_files[$file_name_ap]) and $ap_index = end($h_tpl_files[$file_name_ap])) {
                                unset($a_tpl_files[$ap_index]);
                            }
                        }
                    }

                }
            }
        }

        return $a_tpl_files;
    }

    public function WWW_get_tpl_content(
        array $h_params = [],
        array $h_args = [
            'op' => [
                'required' => TRUE,
            ],
            'activity' => [
                'required' => TRUE,
            ],
            'a_tpl_files' => [
                'required' => TRUE,
            ],
            'h_tpls' => [
                'required' => TRUE,
            ],
            'h_meta' => [
                'required' => TRUE,
                'default' => [],
            ],
            'h_data' => [
                'required' => TRUE,
                'default' => [],
            ],
            'h_form' => [
                'required' => TRUE,
                'default' => [],
            ],
            'h_auth' => [
                'required' => TRUE,
                'default' => [],
            ],
            'h_output' => [
                'required' => TRUE,
                'default' => [],
            ],
            'h_input' => [
                'required' => TRUE,
                'default' => [],
            ],
            'ah_validations' => [
                'required' => TRUE,
                'default' => [],
            ],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);
        $content = NULL;
        $op = $h_params['op'];
        $activity = $h_params['activity'];
        $h_tpls = $h_params['h_tpls'];
        $h_meta = $h_params['h_meta'];
        $h_data = $h_params['h_data'];
        $h_form = $h_params['h_form'];
        $h_auth = $h_params['h_auth'];
        $h_output = $h_params['h_output'];
        $h_input = $h_params['h_input'];
        $ah_validations = $h_params['ah_validations'];

        //$h_query_strings = $this->WWW_get_query_string();//(['output' => 'h_query_strings']);
        $a_included_tpl_files = [];
        foreach($h_params['a_tpl_files'] as $tpl_file) {
            ob_start();
            if(include_once($tpl_file)) {
                $a_included_tpl_files[] = $tpl_file;
            }
            if(stristr($tpl_file, 'pp.tpl.php')) {
            //prepend
                $content = ob_get_clean() . $content; 
            } elseif(stristr($tpl_file, 'ap.tpl.php')) {
            //append
                $content .= ob_get_clean(); 
            } else {
            //replace
                $content = ob_get_clean(); 
            }
        }

        foreach($a_included_tpl_files as $tpl_file) {
            new summary(o_obj: $this, message: "Included TPL file: $tpl_file");
        }

        return $content;
    }
}