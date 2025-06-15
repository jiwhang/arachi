<?php
namespace arachi\capabilities\WWW\templating;

/**
 * WWW Templating interface for Arachi framework
 *
 * Defines the contract for template management in web applications.
 * Implementing classes must provide methods for template validation, translation, and content retrieval.
 *
 * @package Arachi
 * @subpackage Capabilities.WWW.Templating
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
    public function WWW_validate_tpl();

    /**
     * Translate template
     *
     * Translates template content to the target format.
     *
     * @return mixed Translated template content
     */
    public function WWW_translate_tpl();

    /**
     * Get template files
     *
     * Retrieves template files based on the specified type and optional name.
     * Requires template type parameter.
     *
     * @param array<string, mixed> $h_params Additional parameters
     * @param array<string, array{
     *     required?: bool,
     *     value?: mixed,
     *     type?: string,
     *     size_min?: int,
     *     size_max?: int,
     *     on_empty?: string
     * }> $h_args Template file arguments with required parameters
     * @return array<int, string> Array of template files
     */
    public function WWW_get_tpl_files(
        array $h_params = [],
        array $h_args = [
            'type' => [
                'required' => TRUE,
            ],
            'name' => [],
            'op' => []
        ]
    );

    /**
     * Get template content
     *
     * Retrieves template content based on the specified operation, activity, and template files.
     * Requires operation, activity, template files, and template parameters.
     *
     * @param array<string, mixed> $h_params Additional parameters
     * @param array<string, array{
     *     required?: bool,
     *     value?: mixed,
     *     type?: string,
     *     size_min?: int,
     *     size_max?: int,
     *     on_empty?: string
     * }> $h_args Template content arguments with required parameters
     * @return string Template content
     */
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
            ]
        ]
    );
}