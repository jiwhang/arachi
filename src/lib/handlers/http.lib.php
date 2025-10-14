<?php

namespace arachi\handlers\http;

function code_503() {

    // Clear all previously set headers
    header_remove();
    // Set HTTP 503 status code with the server's protocol
    header("{$_SERVER['SERVER_PROTOCOL']} 503 Service Temporarily Unavailable", TRUE, 503);
    // Suggest retry after 1 hour (3600 seconds)
    header('Retry-After: 3600');
    // Display the error page template
    include_once(ARACHI_DIR . '/src/tpl/page-503.tpl.php');
}

function code_404() {

    // Clear all previously set headers
    header_remove();
    // Set HTTP 503 status code with the server's protocol
    header("{$_SERVER['SERVER_PROTOCOL']} 404 Service Temporarily Unavailable", TRUE, 404);
    // Display the error page template
    include_once(ARACHI_DIR . '/src/tpl/page-404.tpl.php');
}