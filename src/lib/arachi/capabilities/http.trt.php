<?php
declare(strict_types=1);
namespace arachi\capabilities\http;

use arachi\system\errors;

/**
 * http capabilities trait for Arachi framework
 *
 * Provides http-related functionality including content handling,
 * header management, and query string operations.
 *
 * @package Arachi
 * @subpackage capabilities.http
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
trait implementations {

    /**
     * Get http content
     *
     * Retrieves the content of the current http request/response.
     * Returns either the content string or an error object if retrieval fails.
     *
     * @return string|errors http content or error object
     */
    public function http_get_content(): errors|string {

        return $this->get_output(output: 'http_content');
    }

    /**
     * Get http headers
     *
     * Retrieves all http headers from the current request/response.
     * Returns an array of headers or an error object if retrieval fails.
     *
     * @return array<int, string>|errors Array of http headers or error object
     */
    public function http_get_header(): errors|array {

        return $this->get_output(output: 'a_http_headers') ?? [];
    }

    /**
     * Get http query string
     *
     * Retrieves the query string parameters from the current http request.
     * Returns an array of query string parameters.
     *
     * @return array{
     *     get: array<string, mixed>,
     *     post: array<string, mixed>
     * } Query string parameters
     */
    public function http_get_query_string(): array {

        return $this->get_output(output: 'h_http_query_strings') ?? [];
    }

    /**
     * Get http response code
     *
     * Retrieves the current http response code.
     * Returns an integer representing the http status code.
     *
     * @return int http response code
     */
    public function http_get_response_code(): int {

        return $this->get_output(output: 'http_response_code');
    }

    /**
     * Get http scheme
     *
     * Retrieves the scheme of the current http request (http or https).
     * Automatically detects based on server configuration.
     *
     * @return string http scheme ('http' or 'https')
     */
    public function http_get_scheme(): string {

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
     * Loads query string parameters from the current http request.
     * Returns TRUE on success or an error object if loading fails.
     *
     * @return bool|errors TRUE on success or error object on failure
     */
    public function http_load_query_string(): errors|bool {

        $h_http_query_strings = [
            'get' => $_GET,
            'post' => $_POST,
        ];

        $this->http_set_query_string(h_query_strings: $h_http_query_strings);

        return TRUE;
    }

    /**
     * Merge query string parameters
     *
     * Merges additional query string parameters into the current request.
     * Returns TRUE on success, or an error object if validation fails.
     *
     * @param array{
     *     get?: array<string, mixed>,
     *     post?: array<string, mixed>
     * } $h_query_strings Query string parameters to merge
     * @return bool|errors TRUE on success or error object on failure
     */
    public function http_merge_query_string(
        array $h_query_strings,
    ): errors|bool {

        $this->merge_output(
            output: 'h_http_query_strings',
            value: $h_query_strings,
        );

        return TRUE;
    }

    /**
     * Check if query string parameter exists
     *
     * Checks if a specific query string parameter exists in the current http request.
     * Returns the value of the query string parameter if it exists, or FALSE if it does not.
     *
     * @param string $query_string Query string parameter to check
     * @param string $method http method to check (optional)
     * @return bool|string|errors Query string parameter value or FALSE if it does not exist
     */
    public function http_query_string_exists(
        string $query_string,
        ?string $method = NULL,
    ): bool|string|errors {

        $h_http_query_strings = $this->http_get_query_string();
        if(empty($method)) {
            foreach($h_http_query_strings as $method => $h_http_query_string) {
                if(
                    isset($h_http_query_string[$query_string]) and
                    $h_http_query_string[$query_string] !== ''
                ) {
                    return $h_http_query_string[$query_string];
                }
            }

            return FALSE;
        }

        //'' is considered as not existing.
        if(
            isset($h_http_query_strings[$method][$query_string]) and
            $h_http_query_strings[$method][$query_string] !== ''
        ) {
            return $h_http_query_strings[$method][$query_string];
        }

        return FALSE;
    }

    /**
     * Set query string parameters
     *
     * Sets the query string parameters for the current http request.
     * Returns TRUE on success or an error object if setting fails.
     *
     * @param array{
     *     get: array<string, mixed>,
     *     post: array<string, mixed>
     * } $h_query_strings Query string parameters to set
     * @return bool|errors TRUE on success or error object on failure
     */
    public function http_set_query_string(
        array $h_query_strings,
    ): bool|errors {

        $this->set_output(
            output: 'h_http_query_strings',
            value: $h_query_strings,
        );

        return TRUE;
    }

    /**
     * Append http header
     *
     * Adds a new header to the http response.
     * Returns TRUE on success or an error object if appending fails.
     *
     * @param string $header Header to append
     * @return bool|errors TRUE on success or error object on failure
     */
    protected function _http_append_header(
        string $header,
    ): errors|bool {

        $this->append_output(output: 'a_http_headers', value: $header);

        return TRUE;
    }

    /**
     * Dispatch http content
     *
     * Dispatches the http content to the client.
     * Returns TRUE on success or an error object if dispatching fails.
     *
     * @return bool|errors TRUE on success or error object on failure
     */
    protected function _http_dispatch_content(): errors|bool {

        $http_content = $this->http_get_content();

        echo $http_content;

        return TRUE;
    }

    /**
     * Dispatch http headers
     *
     * Dispatches the http headers to the client.
     * Returns TRUE on success or an error object if dispatching fails.
     *
     * @return bool|errors TRUE on success or error object on failure
     */
    protected function _http_dispatch_header(): errors|bool {

        //Get response code
        if(empty($http_response_code = $this->http_get_response_code())) {
            return errors\crit::create(message: 'Cannot dispatch http header: response code is not set.');
        }
        http_response_code($http_response_code);

        //Get other headers.
        $a_http_headers = $this->http_get_header();

        //Set all the other headers.
        foreach($a_http_headers as $http_header) {
            header($http_header);
        }

        return TRUE;
    }

    /**
     * Set http content
     *
     * Sets the content for the http response.
     * Returns TRUE on success or an error object if setting fails.
     *
     * @param string $content Content to set in response
     * @return bool|errors TRUE on success or error object on failure
     */
    protected function _http_set_content(
        string $content,
    ): errors|bool {

        return $this->set_output(output: 'http_content', value: $content);
    }

    /**
     * Set http headers
     *
     * Sets multiple http headers for the response.
     * Returns TRUE on success or an error object if setting fails.
     *
     * @param array<int, string> $a_headers Array of http headers to set
     * @return bool|errors TRUE on success or error object on failure
     */
    protected function _http_set_header(
        string $a_headers,
    ): errors|bool {

        $this->set_output(output: 'a_http_headers', value: $a_headers);

        return TRUE;
    }

    /**
     * Set http response code
     * 
     * Sets the response code for the http response.
     * Returns TRUE on success or an error object if setting fails.
     *
     * @param int $code http response code to set
     * @return errors|bool TRUE on success or error object on failure
     */
    protected function _http_set_response_code(
        int $code,
    ): errors|bool {

        $this->set_output(output: 'http_response_code', value: $code);

        return TRUE;
    }

    /**
     * Validate query string parameter
     *
     * Validates a query string parameter based on type, size, and required status.
     * Returns the validated value or an error object if validation fails.
     *
     * @param string $method http method ('get' or 'post')
     * @param string $query_string Query string parameter to validate
     * @param bool $required Whether the parameter is required
     * @param string|null $type Expected type of the parameter
     * @param int|null $size_min Minimum size/length of the parameter
     * @param int|null $size_max Maximum size/length of the parameter
     * @return mixed|errors Validated value or error object
     */
    protected function _http_validate_query_string(
        string $method,
        string $query_string,
        bool $required = FALSE,
        ?string $type = NULL,
        ?int $size_min = NULL,
        ?int $size_max = NULL
    ) {
        $h_http_query_strings = $this->http_get_query_string();
        $ah_messages = [];

        //Required?
        if($required) {
            //The query string does not exist.
            if(!$this->http_query_string_exists(
                query_string: $query_string,
                method: $method,
            )) {
                $ah_messages[] = [
                    'alert' => 'danger',
                    'level' => 'error',
                    'message' => "The required query string '{$query_string}' is missing.",
                    'query_string' => $query_string,
                ];
            }
        }

        if($type !== NULL) {
            if(!(TRUE === ($m_return = $this->_http_validate_query_string_type(
                    method: $method,
                    query_string: $query_string,
                    type: $type
                )))) {
                $ah_messages = $ah_messages + $m_return;
            }
        }

        if($size_min !== NULL || $size_max !== NULL) {
            if(!(TRUE === ($m_return = $this->_http_validate_query_string_size(
                    method: $method,
                    query_string: $query_string,
                    type: $type ?? 'string',
                    size_min: $size_min,
                    size_max: $size_max
                )))) {
                $ah_messages = $ah_messages + $m_return;
            }
        }

        return $ah_messages ?: TRUE;
    }

    /**
     * Validate query string parameter size
     *
     * Validates the size/length of a query string parameter.
     * Returns TRUE if validation passes, or an error object if it fails.
     *
     * @param string $query_string Query string parameter to validate
     * @param string $method http method ('get' or 'post')
     * @param string $type Type of the parameter
     * @param int|null $size_min Minimum size/length
     * @param int|null $size_max Maximum size/length
     * @return bool|errors TRUE if validation passes, error object if it fails
     */
    protected function _http_validate_query_string_size(
        string $query_string,
        string $method,
        string $type,
        ?int $size_min = NULL,
        ?int $size_max = NULL
    ) {
        // At least one size constraint must be provided
        if($size_min === NULL && $size_max === NULL) {
            return TRUE;
        }

        $h_http_query_strings = $this->http_get_query_string();

        //The query string does not exist.
        if(!$this->http_query_string_exists(
            query_string: $query_string,
            method: $method,
        )) {
            return TRUE;
        }

        $query_string_value = $h_http_query_strings[$method][$query_string];

        $ah_messages = [];
        switch($type) {
            case 'string':
                if($size_max !== NULL) {
                    if(strlen($query_string_value) > $size_max) {
                        //return FALSE;
                        $ah_messages[] = ['alert' => 'danger', 'level' => 'error', 'message' => "The query string '{$query_string}' = '$query_string_value' has more than {$size_max} characters."];
                    }
                }
                if($size_min !== NULL) {
                    if(strlen($query_string_value) < $size_min) {
                        //return FALSE;
                        $ah_messages[] = ['alert' => 'danger', 'level' => 'error', 'message' => "The query string '{$query_string}' = '$query_string_value' has less than {$size_min} characters."];
                    }
                }
                break;
            case 'number':
                if($size_max !== NULL) {
                    if($query_string_value > $size_max) {
                        //return FALSE;
                        $ah_messages[] = ['alert' => 'danger', 'level' => 'error', 'message' => "The query string '{$query_string}' = $query_string_value is bigger than {$size_max}."];
                    }
                }
                if($size_min !== NULL) {
                    if($query_string_value < $size_min) {
                        //return FALSE;
                        $ah_messages[] = ['alert' => 'danger', 'level' => 'error', 'message' => "The query string '{$query_string}' = $query_string_value is smaller than {$size_min}."];
                    }
                }
                break;
            case 'array':
                if($size_max !== NULL) {
                    if(count($query_string_value) > $size_max) {
                        //return FALSE;
                        $ah_messages[] = ['alert' => 'danger', 'level' => 'error', 'message' => "The query string '{$query_string}' = " . print_r($query_string_value, TRUE) . " has more than than {$size_max} elements."];
                    }
                }
                if($size_min !== NULL) {
                    if(count($query_string_value) < $size_min) {
                        //return FALSE;
                        $ah_messages[] = ['alert' => 'danger', 'level' => 'error', 'message' => "The query string '{$query_string}' = " . print_r($query_string_value, TRUE) . " has less than {$size_min} elements."];
                    }
                }
                break;
        }

        return $ah_messages ?: TRUE;
    }

    /**
     * Validate query string parameter type
     *
     * Validates the type of a query string parameter.
     * Returns TRUE if validation passes, or an error object if it fails.
     *
     * @param string $method http method ('get' or 'post')
     * @param string $query_string Query string parameter to validate
     * @param string $type Expected type of the parameter
     * @return bool|errors TRUE if validation passes, error object if it fails
     */
    protected function _http_validate_query_string_type(
        string $method,
        string $query_string,
        string $type
    ) {
        $h_http_query_strings = $this->http_get_query_string();

        //The query string does not exist.
        if(!$this->http_query_string_exists(
            query_string: $query_string,
            method: $method,
        )) {
            return TRUE;
        }

        return match($type) {
            'string' => (is_string($h_http_query_strings[$method][$query_string])) ? TRUE : [['alert' => 'danger', 'level' => 'error', 'message' => "Query string '{$query_string}' must be a string.", 'query_string' => $query_string]],
            'number' => (is_numeric($h_http_query_strings[$method][$query_string])) ? TRUE : [['alert' => 'danger', 'level' => 'error', 'message' => "Query string '{$query_string}' must be a number.", 'query_string' => $query_string]],
            'array' => (is_array($h_http_query_strings[$method][$query_string])) ? TRUE : [['alert' => 'danger', 'level' => 'error', 'message' => "Query string '{$query_string}' must be an array.", 'query_string' => $query_string]],
            default => errors\crit::create(message: "Cannot validate type of the query string '{$query_string}', type '{$type}' is unknown."),
        };

    }
    /*
    protected function _arachi_upload_http_file(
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
