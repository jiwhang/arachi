<?php
declare(strict_types=1);
namespace arachi\capabilities\www\templating;

/**
 * www Templating capabilities trait for Arachi framework
 *
 * Provides functionality for template management in web applications.
 * Includes methods for template validation, translation, and content retrieval.
 *
 * @package Arachi
 * @subpackage capabilities.www.templating
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors;
use arachi\system\summaries\summary;

trait implementations {

    /**
     * Validate template configuration
     *
     * Checks if the required template configuration parameters are defined.
     * Verifies that TPL_theme and TPL_base_path are set in the input.
     *
     * @return bool|crit TRUE if validation passes, error object if validation fails
     */
    public function www_validate_tpl() {
        $h_tpl = $this->get_input(input: 'h_tpl');
        if(empty($h_tpl['TPL_theme'])) {
            return errors\crit::create(message: "'TPL_theme' is not defined in 'input'.");
        }

        if(empty($h_tpl['TPL_base_path'])) {
            return errors\crit::create(message: "'TPL_base_path' is not defined in 'input'.");
        }

        return TRUE;
    }

    /**
     * Translate template configuration
     *
     * Converts the template configuration from input format to output format.
     * Maps TPL_base_path to base_path and TPL_theme to theme in the output.
     *
     * @return bool TRUE on successful translation
     */
    public function www_translate_tpl() {
        $h_tpl = $this->get_input(input: 'h_tpl');

        $this->merge_output(
            output: 'h_tpl',
            value: [
                'base_path' => $h_tpl['TPL_base_path'],
                'theme' => $h_tpl['TPL_theme'],
            ]
        );

        return TRUE;
    }

    /**
     * Get template files
     *
     * Locates template files based on the specified type, name, and operation.
     * Searches for template files in the template path hierarchy and returns
     * an array of found template file paths.
     *
     * @param string $type Template type to search for
     * @param string|null $name Optional template name
     * @param string|null $op Optional operation name
     * @return array<int, string> Array of found template file paths
     */
    public function www_get_tpl_files(
        string $type,
        ?string $name = NULL,
        ?string $op = NULL
    ) {
        $h_tpl = $this->get_output(output: 'h_tpl');

        $a_tpl_task_paths = [];
        if(!empty($tpl_task_path = $this->get_meta(meta: 'tpl'))) {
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
                $file_name = "{$type}$attribute.tpl.php";
                $tpl_file = "{$h_tpl['base_path']}/$task_path$file_name";
                if(is_readable($tpl_file)) {
                    $a_tpl_files[] = $tpl_file;
                    $h_tpl_files[$file_name][] = count($a_tpl_files) - 1;
                }

                //region-footer.tpl.php
                if(!empty($name)) {
                    $file_name = "{$type}-{$name}$attribute.tpl.php";
                    $tpl_file = "{$h_tpl['base_path']}/$task_path$file_name";
                    if(is_readable($tpl_file)) {
                        $a_tpl_files[] = $tpl_file;
                        $h_tpl_files[$file_name][] = count($a_tpl_files) - 1;
                    }
                }

                //region-list.tpl.php
                if(!empty($op)) { 
                    $file_name = "{$type}-{$op}$attribute.tpl.php";
                    $tpl_file = "{$h_tpl['base_path']}/$task_path$file_name";
                    if(is_readable($tpl_file)) {
                        $a_tpl_files[] = $tpl_file;
                        $h_tpl_files[$file_name][] = count($a_tpl_files) - 1;
                    }
                }

                //region-footer-list.tpl.php
                if(!empty($op) and !empty($name)) { 
                    $file_name = "{$type}-{$name}-{$op}$attribute.tpl.php";
                    $file_name_ap = "{$type}-{$name}-{$op}.ap.tpl.php";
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

    /**
     * Get template content
     *
     * Processes template files and generates content by including the template files.
     * Handles prepend, append, and replace operations based on template file naming.
     * Makes template variables available to the included template files.
     *
     * @param string $op Current operation name
     * @param string $activity Current activity name
     * @param array<int, string> $a_tpl_files Array of template files to process
     * @param array<string, mixed> $h_tpls Template configuration
     * @param array<string, mixed> $h_meta Metadata for templates
     * @param array<string, mixed> $h_data Data to make available to templates
     * @param array<string, mixed> $h_form Form data to make available to templates
     * @param array<string, mixed> $h_auth Authentication data to make available to templates
     * @param array<string, mixed> $h_output Output data to make available to templates
     * @param array<string, mixed> $h_input Input data to make available to templates
     * @param array<int, array{
     *     alert: 'danger'|'warning'|'info'|'success',
     *     level: 'error'|'warning'|'info'|'success',
     *     message: string
     * }> $ah_validations Validation messages to make available to templates
     * @return string Generated template content
     */
    public function www_get_tpl_content(
        string $op,
        string $activity,
        array $a_tpl_files,
        array $h_tpls,
        array $h_meta = [],
        array $h_data = [],
        array $h_form = [],
        array $h_auth = [],
        array $h_output = [],
        array $h_input = [],
        array $ah_validations = []
    ) {
        $content = NULL;

        //$h_query_strings = $this->www_get_query_string();//(['output' => 'h_query_strings']);
        $a_included_tpl_files = [];
        foreach($a_tpl_files as $tpl_file) {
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
            summary::write(o_obj: $this, message: "Included TPL file: $tpl_file");
        }

        return $content;
    }
}