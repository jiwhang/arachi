<?php
/**
 * Arachi Framework 503 Service Unavailable Template
 * =================================================
 *
 * This file serves as the HTML template for the 503 Service Unavailable error page
 * within the Arachi framework. It is displayed when the server is temporarily
 * unable to handle a request, typically due to maintenance or overload.
 * This template provides a user-friendly message and ensures the correct HTTP
 * status code is sent to the client.
 *
 * @package Arachi
 * @subpackage TPL
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

// Set the HTTP response code to 503 (Service Unavailable) to inform the client and search engines.
http_response_code(503); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>503 Service Unavailable</title>
    <!-- Inline CSS for styling the 503 error page. -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #121212; /* Dark background */
            color: #e0e0e0; /* Light text */
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
        }
        header {
            width: 100%;
            background-color: #1e1e1e; /* Darker header */
            color: white;
            padding: 15px 0;
            text-align: center;
        }
        header h1 {
            margin: 0;
            font-size: 24px;
        }
        main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 2rem;
        }
        .container {
            background-color: #1e1e1e; /* Dark container */
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 500px; /* Increased width for longer text */
        }
        h1 {
            font-size: 3rem;
            margin-top: 0;
            margin-bottom: 0.5rem;
            color: #e0e0e0;
        }
        p {
            font-size: 1.25rem;
            color: #b0b0b0;
        }
        footer {
            padding: 20px;
            text-align: center;
            color: #666;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <!-- Page Header section. -->
    <header>
        <h1>Arachi Framework</h1>
    </header>
    <!-- Main content area for the 503 error message. -->
    <main>
        <div class="container">
            <h1>503</h1>
            <p>Service Unavailable</p>
            <p>The server is currently unable to handle the request. Please try again later.</p>
        </div>
    </main>
    <!-- Page Footer section. -->
    <footer>
        <p>&copy; <?php echo date("Y"); ?> Arachi Framework</p>
    </footer>
</body>
</html>
