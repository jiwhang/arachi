<?php
namespace arachi\capabilities\http;

/**
 * http interface for Arachi framework
 *
 * Defines the contract for http capabilities in the Arachi framework.
 * Implementing classes must provide methods for http response handling,
 * header management, and query string operations.
 *
 * @package Arachi
 * @subpackage capabilities.http
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
use arachi\system\errors;

interface contracts {

    /**
     * Get http response code
     *
     * Retrieves the current http response code.
     *
     * @return int http response code
     */
    public function http_get_response_code(): int;

    /**
     * Get http headers
     *
     * Retrieves all http headers from the current request/response.
     * Returns an array of headers or an error object if retrieval fails.
     *
     * @return array<int, string>|errors Array of http headers or error object
     */
    public function http_get_header(): errors|array;

    /**
     * Get http content
     *
     * Retrieves the content of the current http request/response.
     * Returns either the content string or an error object if retrieval fails.
     *
     * @return string|errors http content or error object
     */
    public function http_get_content(): errors|string;

    /**
     * Get http scheme
     *
     * Retrieves the scheme of the current http request (http or https).
     * Automatically detects based on server configuration.
     *
     * @return string http scheme ('http' or 'https')
     */
    public function http_get_scheme(): string;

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
    ): bool|string|errors;

    /**
     * Get http query string parameters
     *
     * Retrieves all query string parameters from the current http request.
     *
     * @return array{
     *     get: array<string, mixed>,
     *     post: array<string, mixed>
     * } Query string parameters
     */
    public function http_get_query_string(): array;

    /**
     * Load query string parameters
     *
     * Loads query string parameters from the current http request.
     * Returns TRUE on success or an error object if loading fails.
     *
     * @return bool|errors TRUE on success or error object on failure
     */
    public function http_load_query_string(): errors|bool;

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
     * @return errors|bool TRUE on success or error object on failure
     */
    public function http_merge_query_string(
        array $h_query_strings,
    ): errors|bool;
}
