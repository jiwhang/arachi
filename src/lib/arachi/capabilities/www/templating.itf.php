<?php
namespace arachi\capabilities\www\templating;

/**
 * WWW Templating Interface for Arachi Framework
 *
 * This file defines the `contracts` interface for template management within
 * web applications in the Arachi framework. It specifies the methods that any
 * class implementing templating capabilities must provide, ensuring a consistent
 * API for template validation, translation, file location, and content generation.
 *
 * @package Arachi
 * @subpackage capabilities.www.templating
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

/**
 * WWW Templating Contracts Interface
 *
 * This interface defines the contract for classes that manage web application
 * templates. Implementations must provide methods for validating template
 * configurations, translating template data, locating template files based on
 * various criteria, and generating final content from these templates.
 */
interface contracts {

    
    /**
     * Validates the template configuration.
     *
     * This method is responsible for checking if the necessary parameters and
     * settings for the templating system are correctly defined.
     *
     * @return mixed The validation result, typically TRUE on success or an error object on failure.
     */
    public function www_validate_tpl();

    /**
     * Translates template configuration or content to a target format.
     *
     * This method is used to convert template-related data from one representation
     * to another, preparing it for further processing or rendering.
     *
     * @return mixed The translated template content or configuration.
     */
    public function www_translate_tpl();

    /**
     * Locates template files based on specified criteria.
     *
     * This method implements a hierarchical lookup strategy to find template files
     * based on their type, an optional name, and an optional operation. It returns
     * an ordered list of file paths that match the criteria.
     *
     * @param string $type The base type of the template (e.g., 'page', 'region').
     * @param string|null $name An optional name for the template (e.g., 'footer', 'header').
     * @param string|null $op An optional operation name, used for more specific template variants.
     * @return array<int, string> An array of found template file paths.
     */
    public function www_get_tpl_files(
        string $type,
        ?string $name = NULL,
        ?string $op = NULL
    );

    /**
     * Processes template files and generates the final content.
     *
     * This method is responsible for including template files, capturing their output,
     * and assembling them into a single content string. It handles different inclusion
     * behaviors (prepend, append, replace) based on template file naming conventions
     * and makes various application data available to the templates.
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
    );
}