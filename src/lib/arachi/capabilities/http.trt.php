<?php
declare(strict_types=1);
namespace arachi\capabilities\http;

use arachi\system\errors;

/**
 * HTTP Capabilities Trait Implementations
 *
 * This trait provides concrete implementations for various HTTP-related functionalities.
 * It includes methods for handling HTTP content, managing headers, processing query strings,
 * and validating request parameters. This trait is designed to be used by classes that
 * need to interact with the HTTP request/response cycle.
 *
 * @package Arachi
 * @subpackage capabilities.http
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
trait implementations {

    /**
     * Retrieves the content of the current HTTP request/response.
     *
     * This method acts as a getter for the HTTP content, typically stored in the output buffer.
     * It ensures that the content is consistently retrieved from the application's output mechanism.
     *
     * @return string|errors The HTTP content string or an error object if retrieval fails.
     */
    public function http_get_content(): errors|string {

        // Retrieve the 'http_content' from the internal output storage.
        return $this->get_output(output: 'http_content');
    }

    /**
     * Retrieves all HTTP headers from the current request/response.
     *
     * This method provides access to the HTTP headers that have been set for the current
     * request or are intended for the response. It returns an array of header strings.
     *
     * @return array<int, string>|errors An array of HTTP header strings or an error object if retrieval fails.
     */
    public function http_get_header(): errors|array {

        // Retrieve the 'a_http_headers' from the internal output storage, defaulting to an empty array if not set.
        return $this->get_output(output: 'a_http_headers') ?? [];
    }

    /**
     * Retrieves the query string parameters from the current HTTP request.
     *
     * This method aggregates GET and POST parameters into a structured array,
     * providing a unified way to access request input.
     *
     * @return array{
     *     get: array<string, mixed>,
     *     post: array<string, mixed>
     * } An associative array containing 'get' and 'post' query string parameters.
     */
    public function http_get_query_string(): array {

        // Retrieve the 'h_http_query_strings' from the internal output storage, defaulting to an empty array if not set.
        return $this->get_output(output: 'h_http_query_strings') ?? [];
    }

    /**
     * Retrieves the current HTTP response code.
     *
     * This method provides access to the HTTP status code that has been set for the response.
     *
     * @return int The HTTP response status code (e.g., 200, 404, 500).
     */
    public function http_get_response_code(): int {

        // Retrieve the 'http_response_code' from the internal output storage.
        return $this->get_output(output: 'http_response_code');
    }

    /**
     * Retrieves the scheme of the current HTTP request (http or https).
     *
     * This method intelligently detects whether the current request is secure (HTTPS)
     * based on server variables, providing a reliable way to determine the protocol.
     *
     * @return string The HTTP scheme ('http' or 'https').
     */
    public function http_get_scheme(): string {

        // Check if HTTPS is enabled via $_SERVER['HTTPS'] or if the server port is 443.
        if(
            (!empty($_SERVER['HTTPS']) and strtolower($_SERVER['HTTPS']) != 'off') or
            (!empty($_SERVER['SERVER_PORT']) and ($_SERVER['SERVER_PORT'] == 443))
        ) {
            return 'https'; // If either condition is true, the scheme is HTTPS.
        }

        return 'http'; // Otherwise, default to HTTP.
    }

    /**
     * Loads query string parameters from the current HTTP request.
     *
     * This method populates the internal storage with GET and POST parameters
     * directly from the superglobals `$_GET` and `$_POST`.
     *
     * @return bool|errors TRUE on success or an error object if loading fails.
     */
    public function http_load_query_string(): errors|bool {

        // Aggregate GET and POST superglobals into a single associative array.
        $h_http_query_strings = [
            'get' => $_GET,
            'post' => $_POST,
        ];

        // Store the aggregated query strings internally.
        $this->http_set_query_string(h_query_strings: $h_http_query_strings);

        return TRUE;
    }

    /**
     * Merges additional query string parameters into the current request's stored parameters.
     *
     * This allows for dynamic addition or overriding of GET/POST parameters after initial loading.
     *
     * @param array{
     *     get?: array<string, mixed>,
     *     post?: array<string, mixed>
     * } $h_query_strings An associative array of query string parameters to merge.
     * @return bool|errors TRUE on success or an error object if validation fails during the merge.
     */
    public function http_merge_query_string(
        array $h_query_strings,
    ): errors|bool {

        // Merge the provided query strings with the existing ones in the output storage.
        $this->merge_output(
            output: 'h_http_query_strings',
            value: $h_query_strings,
        );

        return TRUE;
    }

    /**
     * Checks if a specific query string parameter exists in the current HTTP request.
     *
     * This method can check for a parameter across both GET and POST methods, or
     * within a specified HTTP method. It also considers empty strings as non-existent.
     *
     * @param string $query_string The name of the query string parameter to check.
     * @param string|null $method The HTTP method ('get' or 'post') to check within. If NULL, checks both.
     * @return bool|string|errors The value of the query string parameter if it exists and is not empty,
     *                            FALSE if it does not exist or is empty, or an error object.
     */
    public function http_query_string_exists(
        string $query_string,
        ?string $method = NULL,
    ): bool|string|errors {

        $h_http_query_strings = $this->http_get_query_string();

        // If no specific method is provided, check both GET and POST.
        if(empty($method)) {
            foreach($h_http_query_strings as $current_method => $h_http_query_string) {
                // Check if the parameter is set and not an empty string.
                if(
                    isset($h_http_query_string[$query_string]) and
                    $h_http_query_string[$query_string] !== ''
                ) {
                    return $h_http_query_string[$query_string]; // Return the value if found.
                }
            }

            return FALSE; // Return FALSE if not found in any method.
        }

        // If a specific method is provided, check only within that method.
        // An empty string value is considered as not existing.
        if(
            isset($h_http_query_strings[$method][$query_string]) and
            $h_http_query_strings[$method][$query_string] !== ''
        ) {
            return $h_http_query_strings[$method][$query_string]; // Return the value if found.
        }

        return FALSE; // Return FALSE if not found in the specified method or is empty.
    }

    /**
     * Sets the query string parameters for the current HTTP request.
     *
     * This method allows explicit setting of GET and POST parameters, overriding
     * any previously loaded values. Useful for internal manipulation of request data.
     *
     * @param array{
     *     get: array<string, mixed>,
     *     post: array<string, mixed>
     * } $h_query_strings An associative array of query string parameters to set.
     * @return bool|errors TRUE on success or an error object if setting fails.
     */
    public function http_set_query_string(
        array $h_query_strings,
    ): bool|errors {

        // Store the provided query strings internally, replacing any existing ones.
        $this->set_output(
            output: 'h_http_query_strings',
            value: $h_query_strings,
        );

        return TRUE;
    }

    /**
     * Appends a new header to the HTTP response.
     *
     * This method adds a single HTTP header to the collection of headers
     * that will be sent with the response.
     *
     * @param string $header The header string to append (e.g., 'Content-Type: application/json').
     * @return bool|errors TRUE on success or an error object if appending fails.
     */
    protected function _http_append_header(
        string $header,
    ): errors|bool {

        // Append the new header to the 'a_http_headers' array in the output storage.
        $this->append_output(output: 'a_http_headers', value: $header);

        return TRUE;
    }

    /**
     * Dispatches (sends) the HTTP content to the client.
     *
     * This method outputs the accumulated HTTP content, typically the body of the response,
     * directly to the browser.
     *
     * @return bool|errors TRUE on success or an error object if dispatching fails.
     */
    protected function _http_dispatch_content(): errors|bool {

        // Retrieve the HTTP content that has been set.
        $http_content = $this->http_get_content();

        // Output the content directly to the client.
        echo $http_content;

        return TRUE;
    }

    /**
     * Dispatches (sends) the HTTP headers to the client.
     *
     * This method first sets the HTTP response code and then sends all
     * accumulated HTTP headers to the browser before any content is outputted.
     *
     * @return bool|errors TRUE on success or an error object if dispatching fails.
     */
    protected function _http_dispatch_header(): errors|bool {

        // Retrieve the HTTP response code. If not set, return a critical error.
        if(empty($http_response_code = $this->http_get_response_code())) {
            return errors\crit::create(message: 'Cannot dispatch http header: response code is not set.');
        }
        // Set the HTTP response code using PHP's built-in function.
        http_response_code($http_response_code);

        // Retrieve all other HTTP headers that have been set.
        $a_http_headers = $this->http_get_header();

        // Iterate through and send each header to the client.
        foreach($a_http_headers as $http_header) {
            header($http_header);
        }

        return TRUE;
    }

    /**
     * Sets the content for the HTTP response.
     *
     * This method stores the provided content internally, making it available
     * to be dispatched later as the HTTP response body.
     *
     * @param string $content The content string to set in the response.
     * @return bool|errors TRUE on success or an error object if setting fails.
     */
    protected function _http_set_content(
        string $content,
    ): errors|bool {

        // Store the content in the internal output storage under 'http_content'.
        return $this->set_output(output: 'http_content', value: $content);
    }

    /**
     * Sets multiple HTTP headers for the response.
     *
     * This method replaces any existing HTTP headers with the provided array of headers.
     *
     * @param array<int, string> $a_headers An array of HTTP header strings to set.
     * @return bool|errors TRUE on success or an error object if setting fails.
     */
    protected function _http_set_header(
        string $a_headers,
    ): errors|bool {

        // Store the array of headers in the internal output storage under 'a_http_headers'.
        $this->set_output(output: 'a_http_headers', value: $a_headers);

        return TRUE;
    }

    /**
     * Sets the HTTP response code.
     *
     * This method stores the provided HTTP status code internally, making it available
     * to be dispatched later as part of the HTTP response.
     *
     * @param int $code The HTTP response code to set (e.g., 200, 404, 500).
     * @return errors|bool TRUE on success or an error object if setting fails.
     */
    protected function _http_set_response_code(
        int $code,
    ): errors|bool {

        // Store the response code in the internal output storage under 'http_response_code'.
        $this->set_output(output: 'http_response_code', value: $code);

        return TRUE;
    }

    /**
     * Validates a query string parameter based on type, size, and required status.
     *
     * This comprehensive validation method checks various constraints on a given
     * query string parameter, aggregating any validation errors found.
     *
     * @param string $method The HTTP method ('get' or 'post') from which to retrieve the parameter.
     * @param string $query_string The name of the query string parameter to validate.
     * @param bool $required Whether the parameter is mandatory. Defaults to FALSE.
     * @param string|null $type The expected data type of the parameter (e.g., 'string', 'number', 'array').
     * @param int|null $size_min The minimum size or length allowed for the parameter.
     * @param int|null $size_max The maximum size or length allowed for the parameter.
     * @return mixed|errors The validated value if successful, an array of error messages if validation fails,
     *                      or an error object if a critical issue occurs during validation.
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

        // Check if the parameter is required and if it exists.
        if($required) {
            // If the query string is required but does not exist or is empty.
            if(!$this->http_query_string_exists(
                query_string: $query_string,
                method: $method,
            )) {
                // Add an error message if the required parameter is missing.
                $ah_messages[] = [
                    'alert' => 'danger',
                    'level' => 'error',
                    'message' => "The required query string '{$query_string}' is missing.",
                    'query_string' => $query_string,
                ];
            }
        }

        // If a type is specified, validate the parameter's type.
        if($type !== NULL) {
            // If type validation returns an error, merge the error messages.
            if(!(TRUE === ($m_return = $this->_http_validate_query_string_type(
                    method: $method,
                    query_string: $query_string,
                    type: $type
                )))) {
                $ah_messages = $ah_messages + $m_return;
            }
        }

        // If size constraints are specified, validate the parameter's size/length.
        if($size_min !== NULL || $size_max !== NULL) {
            // If size validation returns an error, merge the error messages.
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

        // Return accumulated error messages or TRUE if no errors were found.
        return $ah_messages ?: TRUE;
    }

    /**
     * Validates the size/length of a query string parameter.
     *
     * This method checks if a parameter's value (for strings, numbers, or arrays)
     * falls within specified minimum and maximum size constraints.
     *
     * @param string $query_string The name of the query string parameter to validate.
     * @param string $method The HTTP method ('get' or 'post') from which to retrieve the parameter.
     * @param string $type The expected data type of the parameter (e.g., 'string', 'number', 'array').
     * @param int|null $size_min The minimum size or length allowed. If NULL, no minimum is enforced.
     * @param int|null $size_max The maximum size or length allowed. If NULL, no maximum is enforced.
     * @return bool|array TRUE if validation passes, or an array of error messages if it fails.
     */
    protected function _http_validate_query_string_size(
        string $query_string,
        string $method,
        string $type,
        ?int $size_min = NULL,
        ?int $size_max = NULL
    ) {
        // If no size constraints are provided, validation is considered successful.
        if($size_min === NULL && $size_max === NULL) {
            return TRUE;
        }

        $h_http_query_strings = $this->http_get_query_string();

        // If the query string does not exist, it cannot be validated for size, so return TRUE.
        if(!$this->http_query_string_exists(
            query_string: $query_string,
            method: $method,
        )) {
            return TRUE;
        }

        $query_string_value = $h_http_query_strings[$method][$query_string];

        $ah_messages = [];
        // Perform size validation based on the parameter's type.
        switch($type) {
            case 'string':
                // Validate string length.
                if($size_max !== NULL) {
                    if(strlen($query_string_value) > $size_max) {
                        $ah_messages[] = ['alert' => 'danger', 'level' => 'error', 'message' => "The query string '{$query_string}' = '$query_string_value' has more than {$size_max} characters."];
                    }
                }
                if($size_min !== NULL) {
                    if(strlen($query_string_value) < $size_min) {
                        $ah_messages[] = ['alert' => 'danger', 'level' => 'error', 'message' => "The query string '{$query_string}' = '$query_string_value' has less than {$size_min} characters."];
                    }
                }
                break;
            case 'number':
                // Validate numeric range.
                if($size_max !== NULL) {
                    if($query_string_value > $size_max) {
                        $ah_messages[] = ['alert' => 'danger', 'level' => 'error', 'message' => "The query string '{$query_string}' = $query_string_value is bigger than {$size_max}."];
                    }
                }
                if($size_min !== NULL) {
                    if($query_string_value < $size_min) {
                        $ah_messages[] = ['alert' => 'danger', 'level' => 'error', 'message' => "The query string '{$query_string}' = $query_string_value is smaller than {$size_min}."];
                    }
                }
                break;
            case 'array':
                // Validate array count.
                if($size_max !== NULL) {
                    if(count($query_string_value) > $size_max) {
                        $ah_messages[] = ['alert' => 'danger', 'level' => 'error', 'message' => "The query string '{$query_string}' = " . print_r($query_string_value, TRUE) . " has more than than {$size_max} elements."];
                    }
                }
                if($size_min !== NULL) {
                    if(count($query_string_value) < $size_min) {
                        $ah_messages[] = ['alert' => 'danger', 'level' => 'error', 'message' => "The query string '{$query_string}' = " . print_r($query_string_value, TRUE) . " has less than {$size_min} elements."];
                    }
                }
                break;
        }

        // Return accumulated error messages or TRUE if no errors were found.
        return $ah_messages ?: TRUE;
    }

    /**
     * Validates the data type of a query string parameter.
     *
     * This method checks if the value of a query string parameter matches the
     * expected data type (string, number, or array).
     *
     * @param string $method The HTTP method ('get' or 'post') from which to retrieve the parameter.
     * @param string $query_string The name of the query string parameter to validate.
     * @param string $type The expected data type of the parameter.
     * @return bool|array TRUE if validation passes, or an array of error messages if it fails.
     */
    protected function _http_validate_query_string_type(
        string $method,
        string $query_string,
        string $type
    ) {
        $h_http_query_strings = $this->http_get_query_string();

        // If the query string does not exist, it cannot be validated for type, so return TRUE.
        if(!$this->http_query_string_exists(
            query_string: $query_string,
            method: $method,
        )) {
            return TRUE;
        }

        // Use a match expression to validate the type based on the expected type.
        return match($type) {
            'string' => (is_string($h_http_query_strings[$method][$query_string])) ? TRUE : [['alert' => 'danger', 'level' => 'error', 'message' => "Query string '{$query_string}' must be a string.", 'query_string' => $query_string]],
            'number' => (is_numeric($h_http_query_strings[$method][$query_string])) ? TRUE : [['alert' => 'danger', 'level' => 'error', 'message' => "Query string '{$query_string}' must be a number.", 'query_string' => $query_string]],
            'array' => (is_array($h_http_query_strings[$method][$query_string])) ? TRUE : [['alert' => 'danger', 'level' => 'error', 'message' => "Query string '{$query_string}' must be an array.", 'query_string' => $query_string]],
            default => errors\crit::create(message: "Cannot validate type of the query string '{$query_string}', type '{$type}' is unknown."),
        };

    }
    /*
    // This commented-out method provides functionality for uploading HTTP files.
    // It includes validation for required file parameters and handles the movement
    // of the uploaded file to a specified path. Error handling is included for
    // missing file data or failed file moves.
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

        // Extract the extension of the uploaded file.
        $h_pathinfo = pathinfo($h_params['h_file']['name']);
        $extension = empty($h_pathinfo['extension']) ? NULL : ".{$h_pathinfo['extension']}";

        // Create a unique file name for the uploaded file.
        $file = "{$h_params['path']}/{$h_params['name']}$extension";

        // Attempt to move the uploaded file from its temporary location to the target path.
        if (move_uploaded_file($h_params['h_file']['tmp_name'], $file)) {
            //$url =  __FNC_SCHEDULE_DIR_HTDOC_UPLOAD_IMG__ . "/$name"; // Example of returning a URL.
            return TRUE;
        }

        return new \arachi\system\errors\error(['message' => "Failed to upload '{$h_params['field']}'."]);
    }
     */
}