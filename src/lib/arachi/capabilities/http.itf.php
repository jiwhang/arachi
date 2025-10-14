<?php
namespace arachi\capabilities\http;

/**
 * HTTP Interface for Arachi Framework
 *
 * This file defines the `contracts` interface for HTTP capabilities within
 * the Arachi framework. It specifies the methods that any class implementing
 * HTTP functionality must provide, ensuring a consistent API for handling
 * HTTP responses, managing headers, and processing query string operations.
 *
 * @package Arachi
 * @subpackage capabilities.http
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors;

/**
 * HTTP Contracts Interface
 *
 * This interface defines the contract for classes that interact with the HTTP
 * request and response cycle. Implementations must provide methods for getting
 * and setting HTTP response codes, headers, content, scheme, and managing
 * query string parameters.
 */
interface contracts {

    /**
     * Retrieves the current HTTP response code.
     *
     * @return int The HTTP response code (e.g., 200, 404, 500).
     */
    public function http_get_response_code(): int;

    /**
     * Retrieves all HTTP headers from the current request/response.
     *
     * @return array<int, string>|errors An array of HTTP header strings, or an error object if retrieval fails.
     */
    public function http_get_header(): errors|array;

    /**
     * Retrieves the content of the current HTTP request/response.
     *
     * @return string|errors The HTTP content string, or an error object if retrieval fails.
     */
    public function http_get_content(): errors|string;

    /**
     * Retrieves the scheme of the current HTTP request (http or https).
     *
     * @return string The HTTP scheme ('http' or 'https').
     */
    public function http_get_scheme(): string;

    /**
     * Checks if a specific query string parameter exists in the current HTTP request.
     *
     * @param string $query_string The name of the query string parameter to check.
     * @param string|null $method The HTTP method ('get' or 'post') to check within. If NULL, checks both.
     * @return bool|string|errors The value of the query string parameter if it exists, FALSE if it does not, or an error object.
     */
    public function http_query_string_exists(
        string $query_string,
        ?string $method = NULL,
    ): bool|string|errors;

    /**
     * Retrieves all query string parameters from the current HTTP request.
     *
     * @return array{
     *     get: array<string, mixed>,
     *     post: array<string, mixed>
     * } An associative array containing GET and POST query string parameters.
     */
    public function http_get_query_string(): array;

    /**
     * Loads query string parameters from the current HTTP request.
     *
     * @return bool|errors TRUE on success, or an error object if loading fails.
     */
    public function http_load_query_string(): errors|bool;

    /**
     * Merges additional query string parameters into the current request.
     *
     * @param array{
     *     get?: array<string, mixed>,
     *     post?: array<string, mixed>
     * } $h_query_strings An associative array of query string parameters to merge.
     * @return errors|bool TRUE on success, or an error object if validation fails.
     */
    public function http_merge_query_string(
        array $h_query_strings,
    ): errors|bool;
}