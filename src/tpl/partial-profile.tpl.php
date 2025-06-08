<?php

use arachi\system;
use function arachi\lib\autoload;

$o_system = new system;
$ah_summaries = $o_system->get_summary();
$ah_errors = $o_system->get_error();
$ah_exceptions = $o_system->get_exception();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arachi Debug Profile</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        :root {
            /* Dark theme colors */
            --primary-color: #60A5FA;       /* Softer blue */
            --secondary-color: #9CA3AF;     /* Lighter gray */
            --success-color: #34D399;       /* Brighter green */
            --danger-color: #F87171;        /* Softer red */
            --warning-color: #FBBF24;       /* Warmer yellow */
            --info-color: #60A5FA;          /* Matching blue */
            --bg-color: #111827;            /* Darker background */
            --text-color: #F3F4F6;          /* Lighter text */
            --container-bg: #1F2937;        /* Dark container */
            --container-shadow: rgba(0, 0, 0, 0.4); /* Deeper shadow */
            --border-color: #374151;        /* Softer border */
            --code-bg: #1F2937;             /* Darker code bg */
            --code-text-color: #E5E7EB;     /* Lighter code text */
            --hover-bg: #374151;            /* Hover state */
            --active-bg: #4B5563;           /* Active state */
            --header-bg: #111827;           /* Header background */
            --accent-color: #60A5FA;        /* Accent color */
            --muted-text: #9CA3AF;          /* Muted text */
            --card-bg: #1F2937;             /* Card background */

            --sidebar-width: 250px;
        }

        * {
            box-sizing: border-box;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            scroll-behavior: smooth;
            margin: 0;
            padding: 0;
        }

        /* Hide scrollbar for Chrome, Safari and Opera */
        *::-webkit-scrollbar {
            display: none;
        }
        
        /* Hide scrollbar for IE, Edge and Firefox */
        * {
            -ms-overflow-style: none;  /* IE and Edge */
            scrollbar-width: none;  /* Firefox */
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 0;
            background-color: var(--bg-color);
            color: var(--text-color);
            display: grid;
            grid-template-columns: minmax(250px, var(--sidebar-width)) 1fr minmax(300px, 30%);
            height: 100vh;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            overflow: hidden;
        }

        @supports (font-variation-settings: normal) {
            body {
                font-family: 'Inter var', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', sans-serif;
            }
        }

        .container {
            background-color: var(--container-bg);
            border-radius: 12px;
            padding: 1.75rem;
            margin: 0 1rem 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1), 0 1px 2px rgba(0, 0, 0, 0.06);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(8px);
            border: 1px solid var(--border-color);
        }

        .container:has(> h1:not(.collapsed)) {
            border-color: var(--primary-color);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .container:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1), 0 6px 6px rgba(0, 0, 0, 0.05);
            border-color: var(--primary-color);
        }

        h1, h2, h3, h4, h5, h6 {
            margin: 0 0 1.25rem;
            color: var(--text-color);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            cursor: pointer;
            padding: 0.75rem 1rem 0.75rem 0.75rem;
            transition: all 0.2s ease;
            position: relative;
            border-left: 3px solid transparent;
            margin-left: -0.75rem;
        }

        h1:hover, h2:hover, h3:hover, h4:hover, h5:hover, h6:hover {
            background-color: rgba(255, 255, 255, 0.05);
            border-radius: 4px;
        }

        h1:not(.collapsed),
        h2:not(.collapsed),
        h3:not(.collapsed),
        h4:not(.collapsed),
        h5:not(.collapsed),
        h6:not(.collapsed) {
            font-weight: 700;
            color: var(--primary-color);
            border-left-color: var(--primary-color);
            background-color: rgba(96, 165, 250, 0.1);
        }

        h1 {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -0.02em;
        }



        .level-CRIT { 
            color: #ff3860; 
            background-color: rgba(255, 56, 96, 0.1);
        }
        .level-ERROR { 
            color: #ff6b6b; 
            background-color: rgba(255, 107, 107, 0.1);
        }
        .level-WARN { 
            color: #ffd93d; 
            background-color: rgba(255, 217, 61, 0.1);
        }
        .level-NOTICE, .level-INFO { 
            background-color: rgba(25, 118, 210, 0.08); /* Softer blue background */
            color: #64b5f6; /* Softer blue text */
            opacity: 0.9;
        }
        .level-DEBUG { 
            background-color: rgba(58, 63, 71, 0.08); /* Softer dark background */
            color: #90a4ae; /* Softer dark text */
            opacity: 0.9;
        }

        ul {
            padding-left: 20px;
            list-style-type: none;
        }

        li {
            margin-bottom: 10px;
            padding: 5px 0;
            border-bottom: 1px solid var(--border-color);
        }

        li:last-child {
            border-bottom: none;
        }

        .stack-trace {
            font-family: 'Fira Code', 'Consolas', 'Monaco', monospace;
            background-color: var(--code-bg);
            color: var(--code-text-color);
            padding: 1.25rem;
            border-radius: 8px;
            margin: 1rem 0;
            border-left: 4px solid var(--primary-color);
            overflow-x: auto;
            font-size: 0.875rem;
            line-height: 1.6;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
            counter-reset: line;
        }

        .stack-trace-line {
            display: block;
            position: relative;
            padding-left: 2.5em;
            white-space: pre;
            font-feature-settings: "tnum";
        }

        .stack-trace-line::before {
            counter-increment: line;
            content: counter(line);
            position: absolute;
            left: 0;
            color: var(--code-text-color);
            opacity: 0.5;
            width: 2em;
            text-align: right;
            padding-right: 0.5em;
            user-select: none;
        }

        .stack-trace-header {
            cursor: pointer;
            user-select: none;
            display: flex;
            align-items: center;
            margin-bottom: 5px;
        }

        .stack-trace-header i.toggle-icon {
            margin-right: 5px;
            transition: transform 0.3s ease;
        }

        .stack-trace-header.collapsed i.toggle-icon {
            transform: rotate(-90deg);
        }

        .stack-trace-content {
            transition: max-height 0.3s ease, opacity 0.3s ease;
            max-height: 1000px;
            opacity: 1;
            overflow: hidden;
        }

        .stack-trace-content.collapsed {
            max-height: 0;
            opacity: 0;
            padding-top: 0;
            padding-bottom: 0;
        }

        /* Section collapsible styles */
        .section-content {
            transition: max-height 0.3s ease, opacity 0.3s ease;
            max-height: 2000px;
            opacity: 1;
            overflow: hidden;
        }

        .section-content.collapsed {
            max-height: 0;
            opacity: 0;
            padding-top: 0;
            padding-bottom: 0;
        }

        .file {
            color: #5fb0d1; /* Softer blue */
            font-weight: 500;
            opacity: 0.9;
        }

        .line {
            color: var(--success-color);
            font-weight: 500;
            opacity: 0.9;
        }

        .function {
            color: var(--danger-color);
            font-weight: 500;
            opacity: 0.9;
        }

        .message {
            font-weight: 500; /* Reduced from 600 to 500 */
            padding: 5px 0;
            display: block;
            color: #c0c0c0; /* Softer text color for dark theme */
            opacity: 0.95; /* Slightly reduce opacity */
        }

        .empty-message {
            color: #999; /* Lighter gray */
            font-style: italic;
            padding: 10px;
            background-color: #2a2a2a; /* Darker but not too dark for dark theme */
            color: #b0b0b0; /* Softer text color */
            border-radius: 4px;
            text-align: center;
            opacity: 0.9; /* Slightly reduce opacity */
        }

        .code-block {
            display: inline-block;
            background-color: #2a2a2a; /* Darker but not too dark for dark theme */
            color: #c5c5c5; /* Softer text color */
            padding: 2px 5px;
            border-radius: 3px;
            font-family: monospace;
            opacity: 0.95; /* Slightly reduce opacity */
        }

        .page-footer {
            text-align: center;
            margin-top: 30px;
            padding: 15px;
            color: #777;
            font-size: 14px;
            border-top: 1px solid #eee;
        }

        .page-footer p {
            margin: 0;
        }

        /* Fix for PHP icon since Font Awesome doesn't have one */
        .fa-php:before {
            content: "PHP";
            font-family: monospace;
            font-weight: bold;
            font-size: 0.8em;
            background: #8892BF;
            color: white;
            padding: 0 3px;
            border-radius: 3px;
        }

        /* Hover effects for list items */
        li:hover {
            background-color: rgba(25, 118, 210, 0.04); /* Reduced intensity hover effect */
            transition: background-color 0.3s ease; /* Smooth transition */
        }

        /* Improve spacing between sections */
        .stack-trace li {
            margin-bottom: 5px;
            padding: 3px 0;
        }

        /* Make file paths more readable */
        .file {
            word-break: break-all;
        }

        /* HTTP and Environment section styles */
        .http-section, .env-section, #http .section-content > div:not(.empty-message),
        #summaries .http-section, #summaries .http-section .stack-trace {
            margin-bottom: 20px;
            padding-left: 15px;
            border-left: 3px solid var(--primary-color);
            margin-left: -15px;
            padding-bottom: 5px;
        }

        .http-section h2, .env-section h2 {
            margin-bottom: 10px;
        }

        .http-section ul, .env-section ul {
            margin-top: 10px;
        }

        /* Sidebar styles */
        .sidebar {
            grid-column: 1;
            height: 100vh;
            background-color: #111827; /* Dark background color */
            color: #e0e0e0; /* Slightly dimmer than pure white */
            padding: 20px 0;
            overflow-y: auto;
            z-index: 1000;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.2);
            border-right: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-header {
            padding: 0 20px 15px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 15px;
        }

        .sidebar-header h2 {
            color: white;
            margin: 0;
            font-size: 18px;
            background: none;
            padding: 0;
            display: flex;
            align-items: center;
        }

        .sidebar-header h2 i {
            margin-right: 10px;
        }

        .nav-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .nav-item {
            margin: 0;
            padding: 0;
            border-bottom: none;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: rgba(224,224,224,0.7); /* Dimmer text color */
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        .nav-link:hover, .nav-link.active {
            background-color: rgba(255,255,255,0.07); /* Reduced contrast */
            color: #e0e0e0; /* Slightly dimmer than pure white */
            border-left-color: var(--primary-color);
        }

        .nav-link i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        /* Toggle all buttons */
        .toggle-all-container {
            padding: 15px 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
            margin-top: 15px;
        }

        .toggle-all-btn {
            display: flex;
            align-items: center;
            padding: 8px 12px;
            margin-bottom: 8px;
            background-color: rgba(255,255,255,0.07); /* Reduced contrast */
            color: #e0e0e0; /* Slightly dimmer than pure white */
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            text-align: left;
            transition: all 0.3s ease;
        }

        .toggle-all-btn:hover {
            background-color: rgba(255,255,255,0.12); /* Reduced contrast on hover */
        }

        .toggle-all-btn i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        /* Removed theme toggle button */

        /* Main content styles */
        .main-content {
            grid-column: 2;
            padding: 20px;
            overflow-y: auto;
        }

        /* Info pane styles */
        .info-pane {
            grid-column: 3;
            padding: 20px;
            background-color: var(--bg-color);
            border-left: 1px solid var(--secondary-color);
            overflow-y: auto;
        }

        .info-pane {
            background-color: var(--container-bg);
            padding: 1.5rem 1rem;
            border-left: 1px solid var(--border-color);
            height: 100vh;
            overflow-y: auto;
            scroll-behavior: smooth;
            scroll-padding-top: 1.5rem;
        }

        .info-pane > .container:first-child {
            margin-top: 1.5rem;
        }


        /* Responsive styles */
        @media (max-width: 1200px) {
            body {
                grid-template-columns: var(--sidebar-width) 1fr;
            }

            .main-content {
                grid-column: 2;
            }

            .info-pane {
                grid-column: 2;
                grid-row: 2;
                border-left: none;
                border-top: 1px solid #e9ecef;
            }
        }

        @media (max-width: 768px) {
            body {
                grid-template-columns: 1fr;
            }

            .sidebar {
                grid-column: 1;
                grid-row: 1;
                transform: translateX(-100%);
                transition: transform 0.3s ease;
                position: fixed;
                width: var(--sidebar-width);
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                grid-column: 1;
                grid-row: 1;
                padding: 10px;
                margin-top: 40px; /* Space for the toggle button */
            }

            .info-pane {
                grid-column: 1;
                grid-row: 2;
            }

            .sidebar-toggle {
                display: block;
            }

            .container {
                padding: 15px;
                margin-bottom: 15px;
            }

            .info-pane .container {
                margin-bottom: 15px;
            }

            h1 {
                font-size: 20px;
            }

            h2 {
                font-size: 16px;
            }

        }
    </style>
</head>
<body>
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h2><i class="fas fa-bug"></i> Debug Profile</h2>
        </div>
        <div class="toggle-all-container">
            <button id="toggleAllBtn" class="toggle-all-btn">
                <i class="fas fa-expand-arrows-alt"></i> Expand All
            </button>
        </div>
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="#messages" class="nav-link">
                    <i class="fas fa-comment-alt"></i> Messages
                </a>
            </li>
            <li class="nav-item">
                <a href="#summaries" class="nav-link">
                    <i class="fas fa-clipboard-list"></i> Summaries
                </a>
            </li>
            <li class="nav-item">
                <a href="#exceptions" class="nav-link">
                    <i class="fas fa-exclamation-triangle"></i> Exceptions
                </a>
            </li>
            <li class="nav-item">
                <a href="#errors" class="nav-link">
                    <i class="fas fa-exclamation-circle"></i> Errors
                </a>
            </li>
            <li class="nav-item">
                <a href="#files" class="nav-link">
                    <i class="fas fa-file-code"></i> Included Files
                </a>
            </li>
            <li class="nav-item">
                <a href="#http" class="nav-link">
                    <i class="fas fa-globe"></i> HTTP Information
                </a>
            </li>
            <li class="nav-item">
                <a href="#environment" class="nav-link">
                    <i class="fas fa-server"></i> Environment
                </a>
            </li>
        </ul>
    </div>

    <div class="main-content">

<div id="messages" class="container container-messages">
    <h1 class="collapsed"><i class="fas fa-caret-down toggle-icon"></i><i class="fas fa-comment-alt"></i> Messages</h1>
    <div class="section-content collapsed">
        <?php if(!empty($GLOBALS['\arachi\a_messages'])) : ?>
        <ul>
            <?php foreach($GLOBALS['\arachi\a_messages'] as $message): ?>
            <li>
                <span class="message"><i class="fas fa-info-circle"></i> <?= $message ?></span>
            </li>
            <?php endforeach; ?>
        </ul>
        <?php else: ?>
        <div class="empty-message">
            <i class="fas fa-info-circle"></i> No messages to display.
        </div>
        <?php endif; ?>
    </div>
</div>

<div id="summaries" class="container container-summaries">
    <h1 class="collapsed"><i class="fas fa-caret-down toggle-icon"></i><i class="fas fa-clipboard-list"></i> Summaries</h1>
    <div class="section-content collapsed">
        <?php if(!empty($ah_summaries)) : ?>
        <ul>
            <?php foreach($ah_summaries as $h_summary): ?>
            <li<?= strpos($h_summary['name'], 'apps/hello') !== false ? ' class="http-section"' : '' ?>>
                <h2><i class="fas fa-clipboard-check"></i> <?= $h_summary['name'] ?></h2>
                <?php if(strpos($h_summary['name'], 'apps/hello') !== false): ?>
                <div class="stack-trace">
                <?php endif; ?>
                <?php if(!empty($h_summary['a_messages'])) : ?>
                <ul>
                    <?php foreach($h_summary['a_messages'] as $message) : ?>
                    <li><i class="fas fa-angle-right"></i> <?= $message ?></li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
                <?php if(strpos($h_summary['name'], 'apps/hello') !== false): ?>
                </div>
                <?php endif; ?>
            </li>
            <?php endforeach; ?>
        </ul>
        <?php else: ?>
        <div class="empty-message">
            <i class="fas fa-clipboard"></i> No summaries to display.
        </div>
        <?php endif; ?>
    </div>
</div>

<div id="exceptions" class="container container-exceptions">
    <h1 class="collapsed"><i class="fas fa-caret-down toggle-icon"></i><i class="fas fa-exclamation-triangle"></i> Exceptions</h1>
    <div class="section-content collapsed">
        <?php 
        $has_exceptions = false;
        foreach(['CRIT', 'ERROR', 'WARN', 'NOTICE', 'INFO', 'DEBUG'] as $exception_level) : 
            if(!empty($ah_exceptions[$exception_level])) : 
                $has_exceptions = true;
                $icon_class = 'fa-bug';
                if ($exception_level == 'CRIT') {
                    $icon_class = 'fa-skull';
                } elseif ($exception_level == 'ERROR') {
                    $icon_class = 'fa-times-circle';
                } elseif ($exception_level == 'WARN') {
                    $icon_class = 'fa-exclamation-triangle';
                } elseif ($exception_level == 'NOTICE') {
                    $icon_class = 'fa-exclamation';
                } elseif ($exception_level == 'INFO') {
                    $icon_class = 'fa-info-circle';
                } elseif ($exception_level == 'DEBUG') {
                    $icon_class = 'fa-bug';
                }
        ?>
        <h2 class="level-<?= $exception_level ?>"><i class="fas <?= $icon_class ?>"></i> <?= $exception_level ?></h2>
        <ul>
            <?php foreach($ah_exceptions[$exception_level] as $h_exception): ?>
            <li>
                <div class="message"><?= nl2br($h_exception['message']) ?></div>
                <?php if(!empty($h_exception['code'])): ?>
                <div><span class="code-block"><i class="fas fa-code"></i> Code: <?= $h_exception['code'] ?></span></div>
                <?php endif; ?>
                <?php if(!empty($h_exception['ah_stack'])) : ?>
                <div class="stack-trace">
                    <div class="stack-trace-header collapsed">
                        <i class="fas fa-caret-down toggle-icon"></i>
                        <i class="fas fa-layer-group"></i> <strong>Stack Trace:</strong>
                    </div>
                    <div class="stack-trace-content collapsed">
                        <ul>
                            <?php foreach($h_exception['ah_stack'] as $h_trace) : ?>
                            <li>
                                <span class="file"><i class="fas fa-file-code"></i> <?= $h_trace['file'] ?></span>
                                <span class="line"><i class="fas fa-hashtag"></i><?= $h_trace['line'] ?></span>
                                <span class="function"><i class="fas fa-code-branch"></i> <?= $h_trace['class'] ? "{$h_trace['class']}->{$h_trace['function']}()" : "{$h_trace['function']}()"; ?></span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
                <?php endif; ?>
            </li>
            <?php endforeach; ?>
        </ul>
        <?php 
            endif; 
        endforeach; 

        if (!$has_exceptions) : 
        ?>
        <div class="empty-message">
            <i class="fas fa-check-circle"></i> No exceptions to display.
        </div>
        <?php endif; ?>
    </div>
</div>

<div id="errors" class="container container-errors">
    <h1 class="collapsed"><i class="fas fa-caret-down toggle-icon"></i><i class="fas fa-exclamation-circle"></i> Errors</h1>
    <div class="section-content collapsed">
        <?php 
        $has_errors = false;
        foreach(['PHP', 'CRIT', 'ERROR', 'WARN', 'NOTICE', 'INFO', 'DEBUG'] as $error_level) : 
            if(!empty($ah_errors[$error_level])) : 
                $has_errors = true;
                $icon_class = 'fa-bug';
                if ($error_level == 'PHP') {
                    $icon_class = 'fa-php';
                } elseif ($error_level == 'CRIT') {
                    $icon_class = 'fa-skull';
                } elseif ($error_level == 'ERROR') {
                    $icon_class = 'fa-times-circle';
                } elseif ($error_level == 'WARN') {
                    $icon_class = 'fa-exclamation-triangle';
                } elseif ($error_level == 'NOTICE') {
                    $icon_class = 'fa-exclamation';
                } elseif ($error_level == 'INFO') {
                    $icon_class = 'fa-info-circle';
                } elseif ($error_level == 'DEBUG') {
                    $icon_class = 'fa-bug';
                }
        ?>
        <h2 class="level-<?= $error_level ?>"><i class="fas <?= $icon_class ?>"></i> <?= $error_level ?></h2>
        <ul>
            <?php foreach($ah_errors[$error_level] as $h_error): ?>
            <li>
                <div class="message"><?= nl2br($h_error['message']) ?></div>
                <?php if(!empty($h_error['ah_stack'])) : ?>
                <div class="stack-trace">
                    <div class="stack-trace-header collapsed">
                        <i class="fas fa-caret-down toggle-icon"></i>
                        <i class="fas fa-layer-group"></i> <strong>Stack Trace:</strong>
                    </div>
                    <div class="stack-trace-content collapsed">
                        <ul>
                            <?php foreach($h_error['ah_stack'] as $h_trace) : ?>
                            <li>
                                <span class="file"><i class="fas fa-file-code"></i> <?= $h_trace['file'] ?></span>
                                <span class="line"><i class="fas fa-hashtag"></i><?= $h_trace['line'] ?></span>
                                <span class="function"><i class="fas fa-code-branch"></i> <?= $h_trace['class'] ? "{$h_trace['class']}->{$h_trace['function']}()" : "{$h_trace['function']}()"; ?></span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
                <?php endif; ?>
            </li>
            <?php endforeach; ?>
        </ul>
        <?php 
            endif; 
        endforeach; 

        if (!$has_errors) : 
        ?>
        <div class="empty-message">
            <i class="fas fa-check-circle"></i> No errors to display.
        </div>
        <?php endif; ?>
    </div>
</div>

<div id="files" class="container container-files">
    <h1 class="collapsed"><i class="fas fa-caret-down toggle-icon"></i><i class="fas fa-file-code"></i> Included Files</h1>
    <div class="section-content collapsed">
        <?php
        $ah_autoloaded_files = autoload();
        $h_autoloaded_files_good = [];
        $h_autoloaded_files_bad = [];
        foreach($ah_autoloaded_files as $h_autoloaded_file) {
            if(empty($h_autoloaded_file['result'])) {
                $h_autoloaded_files_bad[$h_autoloaded_file['file']] = TRUE;
            } else {
                $h_autoloaded_files_good[$h_autoloaded_file['file']] = TRUE;
            }
        }
        $a_included_files = get_included_files();
        ?>
        <?php if(!empty($a_included_files)) : ?>
            <div style="margin-bottom: 10px;">
                <span class="code-block"><i class="fas fa-info-circle"></i> Total files: <?= count($a_included_files) ?></span>
            </div>
            <ul>
            <?php 
            $counter = 1;
            foreach($a_included_files as $included_file) : 
                $file_extension = pathinfo($included_file, PATHINFO_EXTENSION);
                $file_icon = 'fa-file';
                if ($file_extension == 'php') {
                    $file_icon = 'fa-php';
                } elseif (in_array($file_extension, ['js', 'css', 'html', 'json', 'xml'])) {
                    $file_icon = 'fa-file-code';
                }
            ?>
                <li>
                    <strong><?= "[$counter] " ?></strong>
                    <?php if(!empty($h_autoloaded_files_bad[$included_file])) : ?>
                        <i class="fas fa-times-circle" style="color: var(--danger-color);"></i>
                        <span style="color: var(--danger-color);"><?= "Failed to autoload " ?></span>
                        <span class="file"><?= $included_file ?></span>
                    <?php elseif(!empty($h_autoloaded_files_good[$included_file])) : ?>
                        <i class="fas fa-check-circle" style="color: var(--success-color);"></i>
                        <span style="color: var(--success-color);"><?= "Successfully autoloaded " ?></span>
                        <span class="file"><?= $included_file ?></span>
                    <?php else : ?>
                        <i class="fas fa-file-import" style="color: var(--info-color);"></i>
                        <span style="color: var(--info-color);"><?= "Successfully included " ?></span>
                        <span class="file"><?= $included_file ?></span>
                    <?php endif; ?>
                </li>
                <?php $counter++; ?>
            <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <div class="empty-message">
                <i class="fas fa-folder-open"></i> No files have been included.
            </div>
        <?php endif; ?>
    </div>
</div>

    <div class="page-footer">
        <p>Generated by Arachi Framework • <?= date('Y-m-d H:i:s') ?></p>
    </div>
</div><!-- End of main-content -->

<div class="info-pane">
    <div id="http" class="container container-http">
        <h1><i class="fas fa-caret-down toggle-icon"></i><i class="fas fa-globe"></i> HTTP Information</h1>
        <div class="section-content">
            <?php if(!empty($_SERVER)): ?>
                <div class="http-section">
                    <h2><i class="fas fa-exchange-alt"></i> Request</h2>
                    <div class="stack-trace">
                    <ul>
                        <li>
                            <strong>Method:</strong> 
                            <span class="code-block"><?= htmlspecialchars($_SERVER['REQUEST_METHOD'] ?? 'N/A') ?></span>
                        </li>
                        <li>
                            <strong>URL:</strong> 
                            <span class="code-block"><?= htmlspecialchars($_SERVER['REQUEST_URI'] ?? 'N/A') ?></span>
                        </li>
                        <li>
                            <strong>Protocol:</strong> 
                            <span class="code-block"><?= htmlspecialchars($_SERVER['SERVER_PROTOCOL'] ?? 'N/A') ?></span>
                        </li>
                        <li>
                            <strong>Remote Address:</strong> 
                            <span class="code-block"><?= htmlspecialchars($_SERVER['REMOTE_ADDR'] ?? 'N/A') ?></span>
                        </li>
                        <li>
                            <strong>User Agent:</strong> 
                            <span class="code-block"><?= htmlspecialchars($_SERVER['HTTP_USER_AGENT'] ?? 'N/A') ?></span>
                        </li>
                    </ul>
                    </div>
                </div>

                <div class="http-section">
                    <h2><i class="fas fa-arrow-right"></i> Request Headers</h2>
                    <div class="stack-trace">
                        <ul>
                            <?php 
                            $headers = [];
                            foreach($_SERVER as $key => $value) {
                                if(strpos($key, 'HTTP_') === 0) {
                                    $header = str_replace(' ', '-', ucwords(str_replace('_', ' ', strtolower(substr($key, 5)))));
                                    $headers[$header] = $value;
                                }
                            }
                            ksort($headers);
                            foreach($headers as $header => $value): 
                            ?>
                            <li>
                                <strong><?= htmlspecialchars($header) ?>:</strong> 
                                <span><?= htmlspecialchars($value) ?></span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <div class="http-section">
                    <h2><i class="fas fa-arrow-left"></i> Response Headers</h2>
                    <div class="stack-trace">
                        <ul>
                            <?php 
                            $response_headers = headers_list();
                            foreach($response_headers as $header): 
                                list($header_name, $header_value) = array_pad(explode(':', $header, 2), 2, '');
                            ?>
                            <li>
                                <strong><?= htmlspecialchars(trim($header_name)) ?>:</strong> 
                                <span><?= htmlspecialchars(trim($header_value)) ?></span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <?php if(!empty($_GET)): ?>
                <div class="http-section">
                    <h2><i class="fas fa-question-circle"></i> GET Parameters</h2>
                    <div class="stack-trace">
                        <ul>
                            <?php foreach($_GET as $key => $value): ?>
                            <li>
                                <strong><?= htmlspecialchars($key) ?>:</strong> 
                                <span><?= is_array($value) ? print_r($value, true) : htmlspecialchars($value) ?></span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
                <?php endif; ?>

                <?php if(!empty($_POST)): ?>
                <div class="http-section">
                    <h2><i class="fas fa-paper-plane"></i> POST Parameters</h2>
                    <div class="stack-trace">
                        <ul>
                            <?php foreach($_POST as $key => $value): ?>
                            <li>
                                <strong><?= htmlspecialchars($key) ?>:</strong> 
                                <span><?= is_array($value) ? print_r($value, true) : htmlspecialchars($value) ?></span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
                <?php endif; ?>

                <?php if(!empty($_COOKIE)): ?>
                <div class="http-section">
                    <h2><i class="fas fa-cookie-bite"></i> Cookies</h2>
                    <div class="stack-trace">
                        <ul>
                            <?php foreach($_COOKIE as $key => $value): ?>
                            <li>
                                <strong><?= htmlspecialchars($key) ?>:</strong> 
                                <span><?= htmlspecialchars($value) ?></span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
                <?php endif; ?>

                <?php if(!empty($_FILES)): ?>
                <div class="http-section">
                    <h2><i class="fas fa-file-upload"></i> Uploaded Files</h2>
                    <div class="stack-trace">
                        <ul>
                            <?php foreach($_FILES as $key => $file): ?>
                            <li>
                                <strong><?= htmlspecialchars($key) ?>:</strong> 
                                <ul>
                                    <li>Name: <?= htmlspecialchars($file['name']) ?></li>
                                    <li>Type: <?= htmlspecialchars($file['type']) ?></li>
                                    <li>Size: <?= number_format($file['size']) ?> bytes</li>
                                    <li>Temp Name: <?= htmlspecialchars($file['tmp_name']) ?></li>
                                    <li>Error: <?= $file['error'] ?></li>
                                </ul>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="empty-message">
                    <i class="fas fa-info-circle"></i> No HTTP information available.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div id="environment" class="container container-environment">
        <h1 class="collapsed"><i class="fas fa-caret-down toggle-icon"></i><i class="fas fa-server"></i> Environment</h1>
        <div class="section-content collapsed">
            <div class="env-section">
                <h2><i class="fas fa-info-circle"></i> PHP Information</h2>
                <div class="stack-trace">
                <ul>
                    <li>
                        <strong>PHP Version:</strong> 
                        <span class="code-block"><?= phpversion() ?></span>
                    </li>
                    <li>
                        <strong>Zend Version:</strong> 
                        <span class="code-block"><?= zend_version() ?></span>
                    </li>
                    <li>
                        <strong>SAPI:</strong> 
                        <span class="code-block"><?= php_sapi_name() ?></span>
                    </li>
                    <li>
                        <strong>Memory Limit:</strong> 
                        <span class="code-block"><?= ini_get('memory_limit') ?></span>
                    </li>
                    <li>
                        <strong>Max Execution Time:</strong> 
                        <span class="code-block"><?= ini_get('max_execution_time') ?> seconds</span>
                    </li>
                    <li>
                        <strong>Upload Max Filesize:</strong> 
                        <span class="code-block"><?= ini_get('upload_max_filesize') ?></span>
                    </li>
                    <li>
                        <strong>Post Max Size:</strong> 
                        <span class="code-block"><?= ini_get('post_max_size') ?></span>
                    </li>
                    <li>
                        <strong>Display Errors:</strong> 
                        <span class="code-block"><?= ini_get('display_errors') ? 'On' : 'Off' ?></span>
                    </li>
                </ul>
                </div>
            </div>

            <div class="env-section">
                <h2><i class="fas fa-server"></i> Server Information</h2>
                <div class="stack-trace">
                <ul>
                    <li>
                        <strong>Server Software:</strong> 
                        <span class="code-block"><?= htmlspecialchars($_SERVER['SERVER_SOFTWARE'] ?? 'N/A') ?></span>
                    </li>
                    <li>
                        <strong>Server Name:</strong> 
                        <span class="code-block"><?= htmlspecialchars($_SERVER['SERVER_NAME'] ?? 'N/A') ?></span>
                    </li>
                    <li>
                        <strong>Server Address:</strong> 
                        <span class="code-block"><?= htmlspecialchars($_SERVER['SERVER_ADDR'] ?? 'N/A') ?></span>
                    </li>
                    <li>
                        <strong>Server Port:</strong> 
                        <span class="code-block"><?= htmlspecialchars($_SERVER['SERVER_PORT'] ?? 'N/A') ?></span>
                    </li>
                    <li>
                        <strong>Document Root:</strong> 
                        <span class="code-block"><?= htmlspecialchars($_SERVER['DOCUMENT_ROOT'] ?? 'N/A') ?></span>
                    </li>
                </ul>
                </div>
            </div>

            <div class="env-section">
                <h2><i class="fas fa-cogs"></i> PHP Extensions</h2>
                <div class="stack-trace">
                    <ul>
                        <?php 
                        $extensions = get_loaded_extensions();
                        sort($extensions);
                        foreach($extensions as $extension): 
                        ?>
                        <li><?= htmlspecialchars($extension) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <div class="env-section">
                <h2><i class="fas fa-sliders-h"></i> PHP Configuration</h2>
                <div class="stack-trace">
                    <ul>
                        <?php 
                        $ini = ini_get_all();
                        ksort($ini);
                        foreach($ini as $key => $value): 
                        ?>
                        <li>
                            <strong><?= htmlspecialchars($key) ?>:</strong> 
                            <span><?= htmlspecialchars($value['local_value']) ?></span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div><!-- End of info-pane -->

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize HTTP section clicked flag
        window.httpSectionClicked = false;
        // Stack trace collapsible functionality
        const stackTraceHeaders = document.querySelectorAll('.stack-trace-header');
        stackTraceHeaders.forEach(header => {
            header.addEventListener('click', function() {
                this.classList.toggle('collapsed');
                const content = this.nextElementSibling;
                content.classList.toggle('collapsed');
            });
        });

        // Function to collapse all sections except the one being opened
        function collapseAllSections(exceptHeader = null) {
            document.querySelectorAll('.container h1').forEach(header => {
                if (header !== exceptHeader) {
                    header.classList.add('collapsed');
                    const content = header.nextElementSibling;
                    if (content && content.classList) {
                        content.classList.add('collapsed');
                    }
                }
            });
        }

        // Section collapsible functionality
        const sectionHeaders = document.querySelectorAll('.container h1');
        sectionHeaders.forEach(header => {
            header.addEventListener('click', function() {
                const wasCollapsed = this.classList.contains('collapsed');
                
                // If we're opening this section, collapse all others first
                if (wasCollapsed) {
                    collapseAllSections(this);
                }
                
                // Toggle the clicked section
                this.classList.toggle('collapsed');
                const content = this.nextElementSibling;
                if (content && content.classList) {
                    content.classList.toggle('collapsed');
                }
            });
        });
        
        // Initialize with all sections collapsed except HTTP Information
        sectionHeaders.forEach(header => {
            const isHttpSection = header.closest('#http') !== null;
            if (isHttpSection) {
                header.classList.remove('collapsed');
                const content = header.nextElementSibling;
                if (content && content.classList) {
                    content.classList.remove('collapsed');
                }
            } else {
                header.classList.add('collapsed');
                const content = header.nextElementSibling;
                if (content && content.classList) {
                    content.classList.add('collapsed');
                }
            }
        });

        // Apply dark theme colors
        const root = document.documentElement;
        
        // Base colors
        root.style.setProperty('--primary-color', '#60A5FA');
        root.style.setProperty('--secondary-color', '#9CA3AF');
        root.style.setProperty('--success-color', '#34D399');
        root.style.setProperty('--danger-color', '#F87171');
        root.style.setProperty('--warning-color', '#FBBF24');
        root.style.setProperty('--info-color', '#60A5FA');
        
        // UI colors
        root.style.setProperty('--bg-color', '#111827');
        root.style.setProperty('--text-color', '#F3F4F6');
        root.style.setProperty('--container-bg', '#1F2937');
        root.style.setProperty('--border-color', '#374151');
        root.style.setProperty('--container-shadow', 'rgba(0, 0, 0, 0.4)');
        
        // Code and syntax
        root.style.setProperty('--code-bg', '#1F2937');
        root.style.setProperty('--code-text-color', '#E5E7EB');
        
        // Interactive states
        root.style.setProperty('--hover-bg', '#374151');
        root.style.setProperty('--active-bg', '#4B5563');
        root.style.setProperty('--header-bg', '#111827');
        root.style.setProperty('--accent-color', '#60A5FA');
        root.style.setProperty('--muted-text', '#9CA3AF');
        root.style.setProperty('--card-bg', '#1F2937');

        // Toggle All functionality
        const toggleAllBtn = document.getElementById('toggleAllBtn');
        const sectionContents = document.querySelectorAll('.section-content');
        let allExpanded = false;

        toggleAllBtn.addEventListener('click', function() {
            if (allExpanded) {
                // Collapse all sections except Messages
                sectionContents.forEach(content => {
                    if (!content.closest('#messages')) { // Keep Messages expanded
                        content.classList.add('collapsed');
                    }
                });
                sectionHeaders.forEach(header => {
                    if (!header.closest('#messages')) { // Keep Messages expanded
                        header.classList.add('collapsed');
                    }
                });

                // Update button text and icon
                this.innerHTML = '<i class="fas fa-expand-arrows-alt"></i> Expand All';
                allExpanded = false;
            } else {
                // Expand all sections
                sectionContents.forEach(content => {
                    content.classList.remove('collapsed');
                });
                sectionHeaders.forEach(header => {
                    header.classList.remove('collapsed');
                });

                // Update button text and icon
                this.innerHTML = '<i class="fas fa-compress-arrows-alt"></i> Collapse All';
                allExpanded = true;
            }
        });

// Navigation active state and smooth scrolling
        const navLinks = document.querySelectorAll('.nav-link');
        const sections = document.querySelectorAll('.container');

        // Function to set active nav link based on scroll position
        function setActiveNavLink() {
            let currentSection = '';
            let closestSection = null;
            let minDistance = Infinity;

            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.offsetHeight;
                const sectionBottom = sectionTop + sectionHeight;
                const scrollPosition = window.scrollY + window.innerHeight / 3; // Look at 1/3 from top of viewport

                // Check if section is in view
                if (scrollPosition >= sectionTop && scrollPosition <= sectionBottom) {
                    currentSection = section.getAttribute('id');
                    return; // Found the current section, exit early
                }

                // Calculate distance to section for cases where no section is in view
                const distance = Math.abs(sectionTop - scrollPosition);
                if (distance < minDistance) {
                    minDistance = distance;
                    closestSection = section.getAttribute('id');
                }
            });

            // If no section is in view, use the closest one
            if (!currentSection && closestSection) {
                currentSection = closestSection;
            }

            // Update active state for nav links
            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === `#${currentSection}`) {
                    link.classList.add('active');
                }
            });
        }

        // Set active nav link on scroll
        window.addEventListener('scroll', setActiveNavLink);

        // Set active nav link on page load
        setActiveNavLink();

        // Function to collapse all sections in a container
        function collapseAllSections(container) {
            const sections = container.querySelectorAll('.section-content, h1');
            sections.forEach(section => {
                if (!section.closest('#messages') || container.id === 'messages') { // Don't collapse messages section unless we're in it
                    section.classList.add('collapsed');
                }
            });
        }

        // Function to expand a specific section
        function expandSection(targetElement, targetId) {
            const sectionContent = targetElement.querySelector('.section-content');
            const sectionHeader = targetElement.querySelector('h1');

            if (sectionContent) {
                // Special case for HTTP section on first load
                if (targetId === 'http' && !window.httpSectionClicked) {
                    window.httpSectionClicked = true;
                } else {
                    sectionContent.classList.remove('collapsed');
                    if (sectionHeader) {
                        sectionHeader.classList.remove('collapsed');
                    }
                }
            }
        }

        // Smooth scrolling for nav links and section toggling
        navLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();

                const targetId = this.getAttribute('href').substring(1);
                const targetElement = document.getElementById(targetId);

                if (targetElement) {
                    // Close sidebar on mobile when a link is clicked
                    if (window.innerWidth <= 768) {
                        sidebar.classList.remove('active');
                    }

                    // Check if the target is in the info-pane
                    const isInInfoPane = targetElement.closest('.info-pane') !== null;
                    const container = isInInfoPane ? document.querySelector('.info-pane') : document.querySelector('.main-content');

                    // Collapse all sections in the same container first
                    if (container) {
                        collapseAllSections(container);
                    }

                    // Expand the target section
                    expandSection(targetElement, targetId);


                    // Handle scrolling after a short delay to allow DOM updates
                    setTimeout(() => {
                        if (isInInfoPane) {
                            // For info-pane (right column), scroll to the very top of the section
                            const infoPane = document.querySelector('.info-pane');
                            if (infoPane) {
                                infoPane.scrollTo({
                                    top: targetElement.offsetTop,
                                    behavior: 'smooth'
                                });
                            }
                        } else {
                            // For main content (center column)
                            const mainContent = document.querySelector('.main-content');
                            if (mainContent) {
                                // Simple scroll to the element's position relative to its container
                                mainContent.scrollTo({
                                    top: targetElement.offsetTop - 10, // Small offset from top
                                    behavior: 'smooth'
                                });
                            }
                        }
                    }, 50); // Reduced delay for better UX
                }
            });
        });
    });
</script>

</body>
</html>
