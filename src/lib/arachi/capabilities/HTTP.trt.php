<?php
namespace arachi\capabilities\HTTP;

use arachi\system\errors;
use arachi\system\errors\crit;

/**
 * HTTP capabilities trait for Arachi framework
 *
 * Provides HTTP-related functionality including content handling,
 * header management, and query string operations.
 *
 * @package Arachi
 * @subpackage Capabilities.HTTP
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
trait implementations {

    /**
     * Get HTTP content
     *
     * Retrieves the content of the current HTTP request/response.
     * Returns either the content string or an error object if retrieval fails.
     *
     * @return string|errors HTTP content or error object
     */
    public function HTTP_get_content(): errors|string {

        return $this->get_output(output: 'HTTP_content');
    }

    /**
     * Get HTTP headers
     *
     * Retrieves all HTTP headers from the current request/response.
     * Returns an array of headers or an error object if retrieval fails.
     *
     * @return array|errors Array of HTTP headers or error object
     */
    public function HTTP_get_header(): errors|array {

        return $this->get_output(output: 'a_HTTP_headers') ?? [];
    }

    /**
     * Get HTTP query string
     *
     * Retrieves the query string parameters from the current HTTP request.
     * Returns an array of query string parameters.
     *
     * @return array Query string parameters
     */
    public function HTTP_get_query_string(): array {

        return $this->get_output(output: 'h_HTTP_query_strings') ?? [];
    }

    /**
     * Get HTTP response code
     *
     * Retrieves the current HTTP response code.
     * Returns an integer representing the HTTP status code.
     *
     * @return int HTTP response code
     */
    public function HTTP_get_response_code(): int {

        return $this->get_output(output: 'HTTP_response_code');
    }

    /**
     * Get HTTP scheme
     *
     * Retrieves the scheme of the current HTTP request (http or https).
     * Automatically detects based on server configuration.
     *
     * @return string HTTP scheme ('http' or 'https')
     */
    public function HTTP_get_scheme(): string {

        if(
            (!empty($_SERVER['HTTPS']) and strtolower($_SERVER['HTTPS']) != 'off') or
            (!empty($_SERVER['SERVER_PORT']) and ($_SERVER['SERVER_PORT'] == 443))
        ) {
            return 'https';
        }

        return 'http';
    }

    /**
     * Load query string parameters
     *
     * Loads query string parameters from the current HTTP request.
     * Returns TRUE on success or an error object if loading fails.
     *
     * @return bool|errors TRUE on success or error object on failure
     */
    public function HTTP_load_query_string(): errors|bool {

        $h_HTTP_query_strings = [
            'get' => $_GET,
            'post' => $_POST,
        ];

        $this->HTTP_set_query_string(h_query_strings: $h_HTTP_query_strings);

        return TRUE;
    }

    /**
     * Merge query string parameters
     *
     * Merges additional query string parameters into the current request.
     * Returns TRUE on success, or an error object if validation fails.
     *
     * @param array<string, array<string, mixed>> $h_query_strings Query string parameters to merge
     * @return bool|errors TRUE on success or error object on failure
     */
    public function HTTP_merge_query_string(
        array $h_query_strings,
    ): errors|bool {

        $this->merge_output(
            output: 'h_HTTP_query_strings',
            value: $h_query_strings,
        );

        return TRUE;
    }

    /**
     * Check if query string parameter exists
     *
     * Checks if a specific query string parameter exists in the current HTTP request.
     * Returns the value of the query string parameter if it exists, or FALSE if it does not.
     *
     * @param string $query_string Query string parameter to check
     * @param string $method HTTP method to check (optional)
     * @return bool|string|errors Query string parameter value or FALSE if it does not exist
     */
    public function HTTP_query_string_exists(
        string $query_string,
        string $method = NULL,
    ): bool|string|errors {

        $h_HTTP_query_strings = $this->HTTP_get_query_string();
        if(empty($method)) {
            foreach($h_HTTP_query_strings as $method => $h_HTTP_query_string) {
                if(
                    isset($h_HTTP_query_string[$query_string]) and
                    $h_HTTP_query_string[$query_string] !== ''
                ) {
                    return $h_HTTP_query_string[$query_string];
                }
            }

            return FALSE;
        }

        //'' is considered as not existing.
        if(
            isset($h_HTTP_query_strings[$method][$query_string]) and
            $h_HTTP_query_strings[$method][$query_string] !== ''
        ) {
            return $h_HTTP_query_strings[$method][$query_string];
        }

        return FALSE;
    }

    /**
     * Set query string parameters
     *
     * Sets the query string parameters for the current HTTP request.
     * Returns TRUE on success or an error object if setting fails.
     *
     * @param array<string, array<string, mixed>> $h_query_strings Query string parameters to set
     * @return bool|errors TRUE on success or error object on failure
     */
    public function HTTP_set_query_string(
        array $h_query_strings,
    ): bool|errors {

        $this->set_output(
            output: 'h_HTTP_query_strings',
            value: $h_query_strings,
        );

        return TRUE;
    }

    /**
     * Append HTTP header
     *
     * Adds a new header to the HTTP response.
     * Returns TRUE on success or an error object if appending fails.
     *
     * @param string $header Header to append
     * @return bool|errors TRUE on success or error object on failure
     */
    protected function _HTTP_append_header(
        string $header,
    ): errors|bool {

        $this->append_output(output: 'a_HTTP_headers', value: $header);

        return TRUE;
    }

    /**
     * Dispatch HTTP content
     *
     * Dispatches the HTTP content to the client.
     * Returns TRUE on success or an error object if dispatching fails.
     *
     * @return bool|errors TRUE on success or error object on failure
     */
    protected function _HTTP_dispatch_content(): errors|bool {

        $HTTP_content = $this->HTTP_get_content();

        echo $HTTP_content;

        return TRUE;
    }

    /**
     * Dispatch HTTP headers
     *
     * Dispatches the HTTP headers to the client.
     * Returns TRUE on success or an error object if dispatching fails.
     *
     * @return bool|errors TRUE on success or error object on failure
     */
    protected function _HTTP_dispatch_header(): errors|bool {

        //Get response code
        if(empty($HTTP_response_code = $this->HTTP_get_response_code())) {
            return new crit(message: 'Cannot dispatch HTTP header: response code is not set.');
        }
        http_response_code($HTTP_response_code);

        //Get other headers.
        $a_HTTP_headers = $this->HTTP_get_header();

        //Set all the other headers.
        foreach($a_HTTP_headers as $http_header) {
            header($http_header);
        }

        return TRUE;
    }

    /**
     * Set HTTP content
     *
     * Sets the content for the HTTP response.
     * Returns TRUE on success or an error object if setting fails.
     *
     * @param string $content Content to set in response
     * @return bool|errors TRUE on success or error object on failure
     */
    protected function _HTTP_set_content(
        string $content,
    ): errors|bool {

        return $this->set_output(output: 'HTTP_content', value: $content);
    }

    /**
     * Set HTTP headers
     * 
     * Sets the headers for the HTTP response.
     * Returns TRUE on success or an error object if setting fails.
     *
     * @param string $a_headers Headers to set in response
     * @return errors|bool TRUE on success or error object on failure
     */
    protected function _HTTP_set_header(
        string $a_headers,
    ): errors|bool {

        $this->set_output(output: 'a_HTTP_headers', value: $a_headers);

        return TRUE;
    }

    /**
     * Set HTTP response code
     * 
     * Sets the response code for the HTTP response.
     * Returns TRUE on success or an error object if setting fails.
     *
     * @param int $code HTTP response code to set
     * @return errors|bool TRUE on success or error object on failure
     */
    protected function _HTTP_set_response_code(
        int $code,
    ): errors|bool {

        $this->set_output(output: 'HTTP_response_code', value: $code);

        return TRUE;
    }

    /**
     * Validate query string parameters
     * 
     * Validates query string parameters against specified rules.
     * Can check if parameters are required, of a specific type, and within size constraints.
     * Returns TRUE if validation passes, or an array of error messages if validation fails.
     *
     * @param array<string, mixed> $h_params Parameters to validate, including method, query_string, required, type, size_min, size_max
     * @param array<string, array<string, mixed>> $h_args Argument definitions with validation rules
     * @param array<string, array<int, string>> $h_rules Additional validation rules
     * @return bool|array<int, array<string, string>> TRUE if validation passes, or array of error messages
     */
    protected function _HTTP_validate_query_string(
        array $h_params = [],
        array $h_args = [
            'method' => [
                'required' => TRUE,
                'a_values' => ['get', 'post'],
            ],
            'query_string' => [
                'required' => TRUE,
            ],
            'required' => [],
            'type' => [
                'a_values' => ['string', 'number', 'array'],
            ],
            'size_min' => [
                'type' => 'number',
            ],
            'size_max' => [
                'type' => 'number',
            ],
        ],
        array $h_rules = [
            'at_least_one' => ['required', 'type', 'size_min', 'size_max'],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $h_HTTP_query_strings = $this->HTTP_get_query_string();
        $ah_messages = [];
        //Required?
        if(!empty($h_params['required'])) {
            //The query string does not exist.
            if(!$this->HTTP_query_string_exists(
                query_string: $h_params['query_string'],
                method: $h_params['method'],
            )) {
                $ah_messages[] = [
                    'alert' => 'danger',
                    'level' => 'error',
                    'message' => "The required query string '{$h_params['query_string']}' is missing.",
                    'query_string' => $h_params['query_string'],
                ];
            }
        }

        if(!empty($h_params['type'])) {
            if(!(TRUE === ($m_return = $this->_HTTP_validate_query_string_type(
                    [
                        'method' => $h_params['method'],
                        'query_string' => $h_params['query_string'],
                        'type' => $h_params['type'],
                    ]
                )))) {
                $ah_messages = $ah_messages + $m_return;
            }
        }

        if(isset($h_params['size_min']) or isset($h_params['size_max'])) {
            unset($h_params['required']);
            if(!(TRUE === ($m_return = $this->_HTTP_validate_query_string_size($h_params)))) {
                $ah_messages = $ah_messages + $m_return;
            }
        }

        return $ah_messages ?: TRUE;
    }

    /**
     * Validate query string parameter size
     * 
     * Validates the size of a query string parameter against minimum and maximum constraints.
     * Different validation logic is applied based on the parameter type (string, number, array).
     * Returns TRUE if validation passes, or an array of error messages if validation fails.
     *
     * @param array<string, mixed> $h_params Parameters to validate, including query_string, method, type, size_min, size_max
     * @param array<string, array<string, mixed>> $h_args Argument definitions with validation rules
     * @param array<string, array<int, string>> $h_rules Additional validation rules
     * @return bool|array<int, array<string, string>> TRUE if validation passes, or array of error messages
     */
    protected function _HTTP_validate_query_string_size(
        array $h_params = [],
        array $h_args = [
            'query_string' => [
                'required' => TRUE,
            ],
            'method' => [
                'required' => TRUE,
                'a_values' => ['get', 'post'],
            ],
            'type' => [
                'required' => TRUE,
                'a_values' => ['string', 'number', 'array'],
            ],
            'size_min' => [
                'type' => 'number',
            ],
            'size_max' => [
                'type' => 'number',
            ],
        ],
        array $h_rules = [
            'at_least_one' => ['size_min', 'size_max'],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $h_HTTP_query_strings = $this->HTTP_get_query_string();

        //The query string does not exist.
        if(!$this->HTTP_query_string_exists(
            query_string: $h_params['query_string'],
            method: $h_params['method'],
        )) {
            return TRUE;
        }

        $query_string_value = $h_HTTP_query_strings[$h_params['method']][$h_params['query_string']];

        $ah_messages = [];
        switch($h_params['type']) {
            case 'string':
                if(isset($h_params['size_max'])) {
                    if(strlen($query_string_value) > $h_params['size_max']) {
                        //return FALSE;
                        $ah_messages[] = ['alert' => 'danger', 'level' => 'error', 'message' => "The query string '{$h_params['query_string']}' = '$query_string_value' has more than {$h_params['size_max']} characters."];
                    }
                }
                if(isset($h_params['size_min'])) {
                    if(strlen($query_string_value) < $h_params['size_min']) {
                        //return FALSE;
                        $ah_messages[] = ['alert' => 'danger', 'level' => 'error', 'message' => "The query string '{$h_params['query_string']}' = '$query_string_value' has less than {$h_params['size_min']} characters."];
                    }
                }
                break;
            case 'number':
                if(isset($h_params['size_max'])) {
                    if($query_string_value > $h_params['size_max']) {
                        //return FALSE;
                        $ah_messages[] = ['alert' => 'danger', 'level' => 'error', 'message' => "The query string '{$h_params['query_string']}' = $query_string_value is bigger than {$h_params['size_max']}."];
                    }
                }
                if(isset($h_params['size_min'])) {
                    if($query_string_value < $h_params['size_min']) {
                        //return FALSE;
                        $ah_messages[] = ['alert' => 'danger', 'level' => 'error', 'message' => "The query string '{$h_params['query_string']}' = $query_string_value is smaller than {$h_params['size_min']}."];
                    }
                }
                break;
            case 'array':
                if(isset($h_params['size_max'])) {
                    if(count($query_string_value) > $h_params['size_max']) {
                        //return FALSE;
                        $ah_messages[] = ['alert' => 'danger', 'level' => 'error', 'message' => "The query string '{$h_params['query_string']}' = " . print_r($query_string_value, TRUE) . " has more than than {$h_params['size_max']} elements."];
                    }
                }
                if(isset($h_params['size_min'])) {
                    if(count($query_string_value) < $h_params['size_min']) {
                        //return FALSE;
                        $ah_messages[] = ['alert' => 'danger', 'level' => 'error', 'message' => "The query string '{$h_params['query_string']}' = " . print_r($query_string_value, TRUE) . " has less than {$h_params['size_min']} elements."];
                    }
                }
                break;
        }

        return $ah_messages ?: TRUE;
    }

    /**
     * Validate query string parameter type
     * 
     * Validates the type of a query string parameter against the specified type.
     * Supported types include string, number, array, and date.
     * Returns TRUE if validation passes, or an array of error messages if validation fails.
     *
     * @param array<string, mixed> $h_params Parameters to validate, including method, query_string, type
     * @param array<string, array<string, mixed>> $h_args Argument definitions with validation rules
     * @return bool|array<int, array<string, string>>|crit TRUE if validation passes, array of error messages, or critical error
     */
    protected function _HTTP_validate_query_string_type(
        array $h_params = [],
        array $h_args = [
            'method' => [
                'required' => TRUE,
                'a_values' => ['get', 'post'],
            ],
            'query_string' => [
                'required' => TRUE,
            ],
            'type' => [
                'required' => TRUE,
                'a_values' => ['string', 'number', 'array', 'date'],
            ],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $h_HTTP_query_strings = $this->HTTP_get_query_string();

        //The query string does not exist.
        if(!$this->HTTP_query_string_exists(
            query_string: $h_params['query_string'],
            method: $h_params['method'],
        )) {
            return TRUE;
        }

        return match($h_params['type']) {
            'string' => (is_string($h_HTTP_query_strings[$h_params['method']][$h_params['query_string']])) ? TRUE : [['alert' => 'danger', 'level' => 'error', 'message' => "Query string '{$h_params['query_string']}' must be a string.", 'query_string' => $h_params['query_string']]],
            'number' => (is_numeric($h_HTTP_query_strings[$h_params['method']][$h_params['query_string']])) ? TRUE : [['alert' => 'danger', 'level' => 'error', 'message' => "Query string '{$h_params['query_string']}' must be a number.", 'query_string' => $h_params['query_string']]],
            'array' => (is_array($h_HTTP_query_strings[$h_params['method']][$h_params['query_string']])) ? TRUE : [['alert' => 'danger', 'level' => 'error', 'message' => "Query string '{$h_params['query_string']}' must be an array.", 'query_string' => $h_params['query_string']]],
            default => new crit(message: "Cannot validate type of the query string '{$h_params['query_string']}', type '{$h_params['type']}' is unknown."),
        };

    }
    /*
    protected function _arachi_upload_HTTP_file(
        array $h_params = [],
        array $h_args = [
            'h_file' => [
                'required' => TRUE,
            ],
            'name' => [
                'required' => TRUE,
            ],
            'path' => [
                'required' => TRUE,
            ]
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);
}

        if(empty($h_params['h_file']['name']) or empty($h_params['h_file']['tmp_name'])) {
            return new \arachi\system\errors\error(['message' => "File 'name' or 'tmp_name' not set."]);
        }

        //Extract extension of the uploaded file.
        $h_pathinfo = pathinfo($h_params['h_file']['name']);
        $extension = empty($h_pathinfo['extension']) ? NULL : ".{$h_pathinfo['extension']}";

        //Create a file name.
        $file = "{$h_params['path']}/{$h_params['name']}$extension";

        //Move the uploaded file to the correct path.
        if (move_uploaded_file($h_params['h_file']['tmp_name'], $file)) {
            //$url =  __FNC_SCHEDULE_DIR_HTDOC_UPLOAD_IMG__ . "/$name";
            //return $url;
            return TRUE;
        }

        return new \arachi\system\errors\error(['message' => "Failed to upload '{$h_params['field']}'."]);
    }
     */
}
