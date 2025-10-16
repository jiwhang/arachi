<?php
declare(strict_types=1);

/**
 * Arachi Default HTTP Error Handlers
 * ==================================
 *
 * This library provides default functions to handle common HTTP error codes
 * (e.g., 503 Service Unavailable, 404 Not Found). These handlers are designed
 * to be used as fallbacks when the main application logic cannot process a
 * request or encounters a critical error.
 *
 * Each function is responsible for:
 * - Setting the appropriate HTTP response code.
 * - Clearing any previous headers to ensure a clean response.
 * - Including a user-friendly template for the error page.
 *
 * @package arachi\handlers\http
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
namespace arachi\handlers\http;

/**
 * Handles HTTP 503 Service Unavailable errors.
 *
 * This function is invoked when the server is temporarily unable to handle a
 * request, typically due to maintenance or overload. It sets the 503 status
 * code, suggests a retry time, and displays a generic service unavailable page.
 *
 * @return void
 */
function code_503() {

    // Clear all previously set headers to prevent conflicts with the error page.
    header_remove();
    // Set HTTP 503 status code with the server's protocol.
    header("{$_SERVER['SERVER_PROTOCOL']} 503 Service Temporarily Unavailable", TRUE, 503);
    // Suggest that the client retry the request after 1 hour (3600 seconds).
    header('Retry-After: 3600');
    // Display the user-friendly 503 error page template.
    include_once(ARACHI_DIR . '/src/tpl/page-503.tpl.php');
}

/**
 * Handles HTTP 404 Not Found errors.
 *
 * This function is invoked when the requested resource could not be found on
 * the server. It sets the 404 status code and displays a generic not found page.
 *
 * @return void
 */
function code_404() {

    // Clear all previously set headers to prevent conflicts with the error page.
    header_remove();
    // Set HTTP 404 status code with the server's protocol.
    header("{$_SERVER['SERVER_PROTOCOL']} 404 Not Found", TRUE, 404);
    // Display the user-friendly 404 error page template.
    include_once(ARACHI_DIR . '/src/tpl/page-404.tpl.php');
}