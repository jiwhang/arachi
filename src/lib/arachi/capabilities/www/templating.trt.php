<?php
declare(strict_types=1);
namespace arachi\capabilities\www\templating;

/**
 * WWW Templating Capabilities Trait Implementations
 *
 * This trait provides concrete implementations for managing templates within
 * web applications. It includes functionalities for validating template configurations,
 * translating them into usable paths, locating template files based on various criteria,
 * and processing these files to generate the final HTML content. It supports a flexible
 * template hierarchy and content assembly mechanism.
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
     * Validates the essential template configuration parameters.
     *
     * This method ensures that critical template settings, such as the theme and
     * base path, are properly defined in the application's input. Without these,
     * the templating system cannot function correctly.
     *
     * @return bool|errors TRUE if validation passes, or a critical error object if required parameters are missing.
     */
    public function www_validate_tpl() {
        // Retrieve the template configuration from the application's input.
        $h_tpl = $this->get_input(input: 'h_tpl');

        // Check if 'TPL_theme' is defined. This is essential for theme-based rendering.
        if(empty($h_tpl['TPL_theme'])) {
            return errors\crit::create(message: "'TPL_theme' is not defined in 'input'.");
        }

        // Check if 'TPL_base_path' is defined. This specifies where template files are located.
        if(empty($h_tpl['TPL_base_path'])) {
            return errors\crit::create(message: "'TPL_base_path' is not defined in 'input'.");
        }

        return TRUE; // All required template configurations are present.
    }

    /**
     * Translates and prepares template configuration for use.
     *
     * This method takes the raw template configuration from input and transforms it
     * into a more usable format for the templating engine, mapping specific input
     * keys to internal output keys.
     *
     * @return bool TRUE on successful translation.
     */
    public function www_translate_tpl() {
        // Retrieve the template configuration from the application's input.
        $h_tpl = $this->get_input(input: 'h_tpl');

        // Merge the translated template configuration into the application's output.
        // This makes the 'base_path' and 'theme' readily available for template loading.
        $this->merge_output(
            output: 'h_tpl',
            value: [
                'base_path' => $h_tpl['TPL_base_path'],
                'theme' => $h_tpl['TPL_theme'],
            ]
        );

        return TRUE; // Translation successful.
    }

    /**
     * Locates and returns an ordered list of template files based on type, name, and operation.
     *
     * This is a complex method that implements a hierarchical template lookup strategy.
     * It searches for template files in various locations and with different naming conventions
     * (e.g., `region.tpl.php`, `region-footer.tpl.php`, `region-list.tpl.php`, `region-footer-list.tpl.php`)
     * and attributes (`.pp`, `.ap`, `.rap` for prepend, append, replace).
     *
     * @param string $type The base type of the template (e.g., 'page', 'region').
     * @param string|null $name Optional name for the template (e.g., 'footer', 'header').
     * @param string|null $op Optional operation name, used for more specific template variants.
     * @return array<int, string> An array of absolute paths to found template files, ordered by precedence.
     */
    public function www_get_tpl_files(
        string $type,
        ?string $name = NULL,
        ?string $op = NULL
    ) {
        // Retrieve the processed template configuration (base_path and theme).
        $h_tpl = $this->get_output(output: 'h_tpl');

        $a_tpl_task_paths = [];
        // Get the task-specific template path from metadata, if available.
        if(!empty($tpl_task_path = $this->get_meta(meta: 'tpl'))) {
            $a_tpl_task_paths = explode('/', $tpl_task_path);
        }
        // Prepend NULL to the task paths to ensure a search from the root template directory.
        array_unshift($a_tpl_task_paths, NULL);

        $a_tpl_files = []; // Stores the final ordered list of template files.
        $h_tpl_files = []; // Helps track files by name to handle replacement logic (e.g., .rap).
        $task_path = NULL; // Accumulates the current task path segment.

        // Iterate through the task path hierarchy to find relevant template files.
        while(!empty($a_tpl_task_paths)) {
            // Build the current task path segment.
            if(!empty($frag = array_shift($a_tpl_task_paths))) {
                $task_path .= "$frag/";
            }
            $file_name = NULL;
            // Iterate through different template attributes (prepend, append, replace).
            foreach([NULL, '.pp', '.ap', '.rap'] as $attribute) {

                // 1. Search for general templates (e.g., region.tpl.php, page.tpl.php).
                $file_name = "{$type}$attribute.tpl.php";
                $tpl_file = "{$h_tpl['base_path']}/$task_path$file_name";
                if(is_readable($tpl_file)) {
                    $a_tpl_files[] = $tpl_file;
                    $h_tpl_files[$file_name][] = count($a_tpl_files) - 1; // Store index for potential replacement.
                }

                // 2. Search for named templates (e.g., region-footer.tpl.php).
                if(!empty($name)) {
                    $file_name = "{$type}-{$name}$attribute.tpl.php";
                    $tpl_file = "{$h_tpl['base_path']}/$task_path$file_name";
                    if(is_readable($tpl_file)) {
                        $a_tpl_files[] = $tpl_file;
                        $h_tpl_files[$file_name][] = count($a_tpl_files) - 1;
                    }
                }

                // 3. Search for operation-specific templates (e.g., region-list.tpl.php).
                if(!empty($op)) { 
                    $file_name = "{$type}-{$op}$attribute.tpl.php";
                    $tpl_file = "{$h_tpl['base_path']}/$task_path$file_name";
                    if(is_readable($tpl_file)) {
                        $a_tpl_files[] = $tpl_file;
                        $h_tpl_files[$file_name][] = count($a_tpl_files) - 1;
                    }
                }

                // 4. Search for named and operation-specific templates (e.g., region-footer-list.tpl.php).
                if(!empty($op) and !empty($name)) { 
                    $file_name = "{$type}-{$name}-{$op}$attribute.tpl.php";
                    $file_name_ap = "{$type}-{$name}-{$op}.ap.tpl.php"; // Specific name for append attribute.
                    $tpl_file = "{$h_tpl['base_path']}/$task_path$file_name";
                    if(is_readable($tpl_file)) {
                        $a_tpl_files[] = $tpl_file;
                        $h_tpl_files[$file_name][] = count($a_tpl_files) - 1;
                        // Special handling for '.rap' (replace and append) attribute.
                        // If a '.rap' file is found, it replaces a previously found '.ap' file.
                        if($attribute == '.rap') {
                            if(!empty($h_tpl_files[$file_name_ap]) and $ap_index = end($h_tpl_files[$file_name_ap])) {
                                unset($a_tpl_files[$ap_index]); // Remove the .ap file from the list.
                            }
                        }
                    }

                }
            }
        }

        return $a_tpl_files; // Return the final ordered list of template files.
    }

    /**
     * Processes template files and generates the final content.
     *
     * This method uses output buffering to include multiple template files and
     * assemble their content based on their naming conventions (prepend, append, replace).
     * It also makes various application data available to the included templates.
     *
     * @param string $op The current operation name.
     * @param string $activity The current activity name.
     * @param array<int, string> $a_tpl_files An array of template file paths to process.
     * @param array<string, mixed> $h_tpls Template configuration settings.
     * @param array<string, mixed> $h_meta Metadata for templates.
     * @param array<string, mixed> $h_data General data to be passed to the templates.
     * @param array<string, mixed> $h_form Form data to be passed to the templates.
     * @param array<string, mixed> $h_auth Authentication data to be passed to the templates.
     * @param array<string, mixed> $h_output Output data to be passed to the templates.
     * @param array<string, mixed> $h_input Input data to be passed to the templates.
     * @param array<int, array{
     *     alert: 'danger'|'warning'|'info'|'success',
     *     level: 'error'|'warning'|'info'|'success',
     *     message: string
     * }> $ah_validations Validation messages to be passed to the templates.
     * @return string The generated HTML content from the processed templates.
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

        // Example of retrieving query strings: //$h_query_strings = $this->www_get_query_string();//(['output' => 'h_query_strings']);
        $a_included_tpl_files = []; // Tracks successfully included template files for summary.

        // Process each template file using output buffering.
        foreach($a_tpl_files as $tpl_file) {
            ob_start(); // Start output buffering to capture included file's output.
            // Include the template file, making all function parameters available as local variables.
            if(include_once($tpl_file)) {
                $a_included_tpl_files[] = $tpl_file; // Record successful inclusion.
            }
            // Determine how to combine the template's output based on its filename attribute.
            if(stristr($tpl_file, 'pp.tpl.php')) {
            // Prepend: Add the current template's output before existing content.
                $content = ob_get_clean() . $content; 
            } elseif(stristr($tpl_file, 'ap.tpl.php')) {
            // Append: Add the current template's output after existing content.
                $content .= ob_get_clean(); 
            } else {
            // Replace: The current template's output replaces all existing content.
                $content = ob_get_clean(); 
            }
        }

        // Log all included template files to the summary for debugging/profiling.
        foreach($a_included_tpl_files as $tpl_file) {
            summary::write(o_obj: $this, message: "Included TPL file: $tpl_file");
        }

        return $content; // Return the final assembled content.
    }
}
