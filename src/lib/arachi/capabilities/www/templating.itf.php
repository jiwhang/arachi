<?php
namespace arachi\capabilities\www\templating;

/**
 * www Templating interface for Arachi framework
 *
 * Defines the contract for template management in web applications.
 * Implementing classes must provide methods for template validation, translation, and content retrieval.
 *
 * @package Arachi
 * @subpackage capabilities.www.templating
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
interface contracts {

    
    /**
     * Validate template
     *
     * Validates the template structure and content.
     *
     * @return mixed Validation result
     */
    public function www_validate_tpl();

    /**
     * Translate template
     *
     * Translates template content to the target format.
     *
     * @return mixed Translated template content
     */
    public function www_translate_tpl();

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
    );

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
    );
}