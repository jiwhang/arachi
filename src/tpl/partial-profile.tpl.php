<?php
use arachi\system;
use function arachi\lib\autoload;

$o_system = new system;
$ah_summaries = $o_system->get_summary();
$ah_errors = $o_system->get_error();
$ah_exceptions = $o_system->get_exception();
?>

<!-- Profile Activator Icon -->
<div id="arachi-profile-activator" style="position: fixed; bottom: 20px; right: 20px; z-index: 9999; background-color: #333; color: #fff; border-radius: 50%; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 2px 10px rgba(0,0,0,0.3); border: 1px solid #444;">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="28px" height="28px">
        <path d="M19.43 12.98c.04-.32.07-.64.07-.98s-.03-.66-.07-.98l2.11-1.65c.19-.15.24-.42.12-.64l-2-3.46c-.12-.22-.39-.3-.61-.22l-2.49 1c-.52-.4-1.08-.73-1.69-.98l-.38-2.65C14.46 2.18 14.25 2 14 2h-4c-.25 0-.46.18-.49.42l-.38 2.65c-.61-.25-1.17-.59-1.69-.98l-2.49-1c-.23-.09-.49 0-.61.22l-2 3.46c-.13.22-.07.49.12.64l2.11 1.65c-.04.32-.07.65-.07.98s.03.66.07.98l-2.11 1.65c-.19.15-.24.42-.12-.64l2 3.46c.12.22.39.3.61.22l2.49-1c.52.4 1.08.73 1.69-.98l.38 2.65c.03.24.24.42.49.42h4c.25 0 .46-.18.49-.42l.38-2.65c.61-.25 1.17-.59 1.69-.98l2.49 1c.23.09.49 0 .61.22l2-3.46c.12-.22-.07-.49-.12-.64l-2.11-1.65zM12 15.5c-1.93 0-3.5-1.57-3.5-3.5s1.57-3.5 3.5-3.5 3.5 1.57 3.5 3.5-1.57 3.5-3.5 3.5z"/>
    </svg>
</div>

<!-- Profile Overlay -->
<div id="arachi-profile-overlay">
    <span id="arachi-profile-closer" style="position: absolute; top: 10px; right: 15px; font-size: 24px; cursor: pointer; color: #fff;">&times;</span>

    <style>
        #arachi-profile-overlay {
            position: fixed;
            top: 20px;
            left: 20px;
            right: 20px;
            bottom: 20px;
            background: #1e1e1e;
            color: #d4d4d4;
            z-index: 10000;
            overflow: auto;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 20px rgba(0,0,0,0.5);
            border: 1px solid #3c3c3c;
            transition: transform 0.4s ease-in-out, opacity 0.4s ease-in-out;
            transform: translateY(105%);
            opacity: 0;
            visibility: hidden;
        }
        #arachi-profile-overlay.active {
            transform: translateY(0);
            opacity: 1;
            visibility: visible;
        }

        /* Styles for the overlay content */
        #arachi-profile-overlay h1, 
        #arachi-profile-overlay h3 {
            color: #d4d4d4;
            border-bottom: 1px solid #333;
            padding-bottom: 0.5rem;
        }
        #arachi-profile-overlay details { 
            border: 1px solid #3c3c3c;
            border-radius: 4px;
            margin-bottom: 1rem;
            background-color: #252526;
        }
        #arachi-profile-overlay summary { 
            font-weight: bold;
            padding: 1rem;
            cursor: pointer;
            background-color: #333333;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        #arachi-profile-overlay summary svg {
            width: 20px;
            height: 20px;
            fill: #d4d4d4;
        }
        #arachi-profile-overlay details[open] > summary {
            border-bottom: 1px solid #3c3c3c;
        }
        #arachi-profile-overlay .content {
            padding: 1rem;
        }
        #arachi-profile-overlay ul {
            padding-left: 20px;
            list-style: none;
        }
        #arachi-profile-overlay li {
            margin-bottom: 8px;
        }
        #arachi-profile-overlay .stack-trace {
            font-family: monospace;
            background-color: #333;
            padding: 1rem;
            border-radius: 4px;
            margin-top: 0.5rem;
            overflow-x: auto;
            font-size: 0.9em;
            border: 1px solid #444;
        }
        #arachi-profile-overlay .level-CRIT { color: #f97583; font-weight: bold; }
        #arachi-profile-overlay .level-ERROR { color: #f97583; }
        #arachi-profile-overlay .level-WARN { color: #dbab09; }
        #arachi-profile-overlay .level-NOTICE, .level-INFO { color: #a6d5ff; }
        #arachi-profile-overlay .level-DEBUG { color: #999; }
        #arachi-profile-overlay .code-block {
            display: inline-block;
            background-color: #333;
            padding: 2px 5px;
            border-radius: 3px;
            font-family: monospace;
        }
        #arachi-profile-overlay .empty-message {
            color: #888;
            font-style: italic;
        }
        #arachi-profile-overlay .page-footer {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1rem;
            color: #888;
            font-size: 0.9em;
            border-top: 1px solid #3c3c3c;
        }
        #arachi-profile-overlay .profile-container {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 1rem;
            align-items: start;
        }
        @media (max-width: 1024px) {
            #arachi-profile-overlay .profile-container {
                grid-template-columns: 1fr;
            }
        }
        #arachi-profile-overlay table.grid {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        #arachi-profile-overlay table.grid th, #arachi-profile-overlay table.grid td {
            text-align: left;
            padding: 0.5rem;
            border-bottom: 1px solid #3c3c3c;
        }
        #arachi-profile-overlay table.grid th {
            background-color: #3a3a3a;
        }
        #arachi-profile-overlay table.grid tr:nth-child(even) {
            background-color: #2a2a2a;
        }
        #arachi-profile-overlay .status-SUCCESS { color: #85d185; }
        #arachi-profile-overlay .status-FAILED { color: #f97583; }
        #arachi-profile-overlay .status-JUMPING { color: #dbab09; }

    </style>

    <h1>Arachi Debug Profile</h1>

    <div class="profile-container">
        <div class="side-pane">
            <details open>
                <summary><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L8 12v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1h-2v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg> HTTP Information</summary>
                <div class="content">
                    <h3>Request</h3>
                    <ul>
                        <li><strong>Method:</strong> <span class="code-block"><?= htmlspecialchars($_SERVER['REQUEST_METHOD'] ?? 'N/A') ?></span></li>
                        <li><strong>URL:</strong> <span class="code-block"><?= htmlspecialchars($_SERVER['REQUEST_URI'] ?? 'N/A') ?></span></li>
                        <li><strong>Protocol:</strong> <span class="code-block"><?= htmlspecialchars($_SERVER['SERVER_PROTOCOL'] ?? 'N/A') ?></span></li>
                        <li><strong>Remote Address:</strong> <span class="code-block"><?= htmlspecialchars($_SERVER['REMOTE_ADDR'] ?? 'N/A') ?></span></li>
                        <li><strong>User Agent:</strong> <span class="code-block"><?= htmlspecialchars($_SERVER['HTTP_USER_AGENT'] ?? 'N/A') ?></span></li>
                    </ul>

                    <?php 
                    $headers = [];
                    foreach($_SERVER as $key => $value) {
                        if(strpos($key, 'HTTP_') === 0) {
                            $header = str_replace(' ', '-', ucwords(str_replace('_', ' ', strtolower(substr($key, 5)))));
                            $headers[$header] = $value;
                        }
                    }
                    ksort($headers);
                    if (!empty($headers)) : 
                    ?>
                    <h3>Request Headers</h3>
                    <ul>
                        <?php foreach($headers as $header => $value): ?>
                            <li><strong><?= htmlspecialchars($header) ?>:</strong> <?= htmlspecialchars($value) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif; ?>

                    <?php $response_headers = headers_list(); if(!empty($response_headers)): ?>
                    <h3>Response Headers</h3>
                    <ul>
                        <?php foreach($response_headers as $header): ?>
                            <li><?= htmlspecialchars($header) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif; ?>

                    <?php if(!empty($_GET)): ?>
                    <h3>GET Parameters</h3>
                    <div class="stack-trace"><pre><?= htmlspecialchars(print_r($_GET, true)) ?></pre></div>
                    <?php endif; ?>

                    <?php if(!empty($_POST)): ?>
                    <h3>POST Parameters</h3>
                    <div class="stack-trace"><pre><?= htmlspecialchars(print_r($_POST, true)) ?></pre></div>
                    <?php endif; ?>

                    <?php if(!empty($_COOKIE)): ?>
                    <h3>Cookies</h3>
                    <div class="stack-trace"><pre><?= htmlspecialchars(print_r($_COOKIE, true)) ?></pre></div>
                    <?php endif; ?>
                    
                    <?php if(!empty($_FILES)): ?>
                    <h3>Uploaded Files</h3>
                    <div class="stack-trace"><pre><?= htmlspecialchars(print_r($_FILES, true)) ?></pre></div>
                    <?php endif; ?>
                </div>
            </details>

            <details>
                <summary><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M19.43 12.98c.04-.32.07-.64.07-.98s-.03-.66-.07-.98l2.11-1.65c.19-.15.24-.42.12-.64l-2-3.46c-.12-.22-.39-.3-.61-.22l-2.49 1c-.52-.4-1.08-.73-1.69-.98l-.38-2.65C14.46 2.18 14.25 2 14 2h-4c-.25 0-.46.18-.49.42l-.38 2.65c-.61.25-1.17-.59-1.69-.98l-2.49-1c-.23-.09-.49 0-.61.22l-2 3.46c-.13.22-.07.49.12.64l2.11 1.65c-.04.32-.07.65-.07.98s.03.66.07.98l-2.11 1.65c-.19.15-.24.42-.12-.64l2 3.46c.12.22.39.3.61.22l2.49-1c.52.4 1.08.73 1.69-.98l.38 2.65c.03.24.24.42.49.42h4c.25 0 .46-.18.49-.42l.38-2.65c.61-.25 1.17-.59 1.69-.98l2.49 1c.23.09.49 0 .61.22l2-3.46c.12-.22-.07-.49-.12-.64l-2.11-1.65zM12 15.5c-1.93 0-3.5-1.57-3.5-3.5s1.57-3.5 3.5-3.5 3.5 1.57 3.5 3.5-1.57 3.5-3.5 3.5z"/></svg> Environment</summary>
                <div class="content">
                    <h3>PHP Information</h3>
                    <ul>
                        <li><strong>PHP Version:</strong> <span class="code-block"><?= phpversion() ?></span></li>
                        <li><strong>Memory Limit:</strong> <span class="code-block"><?= ini_get('memory_limit') ?></span></li>
                        <li><strong>Max Execution Time:</strong> <span class="code-block"><?= ini_get('max_execution_time') ?>s</span></li>
                    </ul>

                    <h3>Server Information</h3>
                    <ul>
                        <li><strong>Server Software:</strong> <span class="code-block"><?= htmlspecialchars($_SERVER['SERVER_SOFTWARE'] ?? 'N/A') ?></span></li>
                        <li><strong>Server Name:</strong> <span class="code-block"><?= htmlspecialchars($_SERVER['SERVER_NAME'] ?? 'N/A') ?></span></li>
                        <li><strong>Document Root:</strong> <span class="code-block"><?= htmlspecialchars($_SERVER['DOCUMENT_ROOT'] ?? 'N/A') ?></span></li>
                    </ul>

                    <h3>PHP Extensions</h3>
                    <div class="stack-trace">
                        <?= implode(', ', get_loaded_extensions()) ?>
                    </div>
                </div>
            </details>
        </div>

        <div class="main-content">
            <details open>
                <summary><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M12 5.99L19.53 19H4.47L12 5.99M12 2L1 21h22L12 2zm-1 14h2v2h-2v-2zm0-6h2v4h-2v-4z"/></svg> Errors</summary>
                <div class="content">
                    <?php 
                    $has_errors = false;
                    foreach(['PHP', 'CRIT', 'ERROR', 'WARN', 'NOTICE', 'INFO', 'DEBUG'] as $level) : 
                        if(!empty($ah_errors[$level])) : 
                            $has_errors = true;
                    ?>
                            <h3 class="level-<?= $level ?>"><?= $level ?></h3>
                            <ul>
                                <?php foreach($ah_errors[$level] as $h_error): ?>
                                    <li>
                                        <div><?= nl2br(htmlspecialchars($h_error['message'])) ?></div>
                                        <?php if(!empty($h_error['ah_stack'])) : ?>
                                            <div class="stack-trace">
                                                <strong>Stack Trace:</strong>
                                                <ul>
                                                    <?php foreach($h_error['ah_stack'] as $h_trace) : ?>
                                                        <li>
                                                            <?= htmlspecialchars($h_trace['file'] ?? '[internal function]') ?>:<?= htmlspecialchars($h_trace['line'] ?? 'N/A') ?>
                                                            <br>
                                                            <em><?= htmlspecialchars($h_trace['class'] ?? '' ) ?><?= htmlspecialchars($h_trace['type'] ?? '' ) ?><?= htmlspecialchars($h_trace['function'] ?? '' ) ?>()</em>
                                                        </li>
                                                    <?php endforeach; ?>
                                                </ul>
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
                        <p class="empty-message">No errors to display.</p>
                    <?php endif; ?>
                </div>
            </details>

            <details open>
                <summary><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M7 2v11h3v9l7-12h-4l4-8z"/></svg> Exceptions</summary>
                <div class="content">
                    <?php 
                    $has_exceptions = false;
                    foreach(['CRIT', 'ERROR', 'WARN', 'NOTICE', 'INFO', 'DEBUG'] as $level) : 
                        if(!empty($ah_exceptions[$level])) : 
                            $has_exceptions = true;
                    ?>
                            <h3 class="level-<?= $level ?>"><?= $level ?></h3>
                            <ul>
                                <?php foreach($ah_exceptions[$level] as $h_exception): ?>
                                    <li>
                                        <div><?= nl2br(htmlspecialchars($h_exception['message'])) ?></div>
                                        <?php if(!empty($h_exception['code'])): ?>
                                            <div><span class="code-block">Code: <?= $h_exception['code'] ?></span></div>
                                        <?php endif; ?>
                                        <?php if(!empty($h_exception['ah_stack'])) : ?>
                                            <div class="stack-trace">
                                                <strong>Stack Trace:</strong>
                                                <ul>
                                                    <?php foreach($h_exception['ah_stack'] as $h_trace) : ?>
                                                        <li>
                                                            <?= htmlspecialchars($h_trace['file'] ?? '[internal function]') ?>:<?= htmlspecialchars($h_trace['line'] ?? 'N/A') ?>
                                                            <br>
                                                            <em><?= htmlspecialchars($h_trace['class'] ?? '' ) ?><?= htmlspecialchars($h_trace['type'] ?? '' ) ?><?= htmlspecialchars($h_trace['function'] ?? '' ) ?>()</em>
                                                        </li>
                                                    <?php endforeach; ?>
                                                </ul>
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
                        <p class="empty-message">No exceptions to display.</p>
                    <?php endif; ?>
                </div>
            </details>

            <details>
                <summary><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/></svg> Summaries (<?= count($ah_summaries ?? []) ?>)</summary>
                <div class="content">
                    <?php if(!empty($ah_summaries)) : ?>
                        <ul>
                            <?php foreach($ah_summaries as $h_summary): ?>
                                <li>
                                    <strong><?= htmlspecialchars($h_summary['name']) ?></strong>
                                    <?php 
                                    if(!empty($h_summary['a_messages'])) {
                                        $phase_messages = [];
                                        $high_level_summaries = [];
                                        foreach($h_summary['a_messages'] as $message) {
                                            if (strpos($message, 'Phase') !== false) {
                                                $phase_messages[] = $message;
                                            } else {
                                                $high_level_summaries[] = $message;
                                            }
                                        }

                                        if (!empty($high_level_summaries)) {
                                            echo '<ul style="margin-top: 0.5rem;">';
                                            foreach($high_level_summaries as $message) {
                                                echo '<li>' . htmlspecialchars($message) . '</li>';
                                            }
                                            echo '</ul>';
                                        }

                                        if (!empty($phase_messages)) {
                                            $phases_data = [];
                                            $current_phase = '';
                                            foreach ($phase_messages as $message) {
                                                if (preg_match("/Phase started: '([^']*)'/", $message, $matches)) {
                                                    $current_phase = $matches[1];
                                                    $phases_data[$current_phase]['started'] = '✓';
                                                } elseif (preg_match("/Phase ended: '([^']*)'/", $message, $matches)) {
                                                    $phases_data[$matches[1]]['ended'] = '✓';
                                                } elseif (preg_match("/Phase status: '([^']*)'/", $message, $matches)) {
                                                    if(!empty($current_phase)) {
                                                        $phases_data[$current_phase]['status'] = $matches[1];
                                                    }
                                                }
                                            }

                                            echo '<details style="margin-top: 1rem; border-color: #4a4a4a;">';
                                            echo '<summary style="background-color: #3a3a3a; font-style: italic;">Phase Execution Log (' . count($phases_data) . ' phases)</summary>';
                                            echo '<div class="content" style="padding: 0;"><table class="grid">';
                                            echo '<thead><tr><th>Phase</th><th>Started</th><th>Ended</th><th>Status</th></tr></thead><tbody>';
                                            foreach($phases_data as $phase_name => $data):
                                                $status = $data['status'] ?? 'N/A';
                                                echo '<tr>';
                                                echo '<td>' . htmlspecialchars($phase_name) . '</td>';
                                                echo '<td>' . ($data['started'] ?? '✗') . '</td>';
                                                echo '<td>' . ($data['ended'] ?? '✗') . '</td>';
                                                echo '<td class="status-' . htmlspecialchars($status) . '">' . htmlspecialchars($status) . '</td>';
                                                echo '</tr>';
                                            endforeach;
                                            echo '</tbody></table></div>';
                                            echo '</details>';
                                        }
                                    }
                                    ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="empty-message">No summaries to display.</p>
                    <?php endif; ?>
                </div>
            </details>

            <details>
                <summary><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-2 12H6v-2h12v2zm0-3H6V9h12v2zm0-3H6V6h12v2z"/></svg> Messages (<?= count($GLOBALS['arachi']['messages'] ?? []) ?>)</summary>
                <div class="content">
                    <?php if(!empty($GLOBALS['arachi']['messages'])) : ?>
                        <ul>
                            <?php foreach($GLOBALS['arachi']['messages'] as $message): ?>
                                <li><?= htmlspecialchars($message) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="empty-message">No messages to display.</p>
                    <?php endif; ?>
                </div>
            </details>

            <details>
                <summary><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M20.54 5.23l-1.39-1.68C18.88 3.21 18.47 3 18 3H6c-.47 0-.88.21-1.16.55L3.46 5.23C3.17 5.57 3 6.02 3 6.5V19c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V6.5c0-.48-.17-.93-.46-1.27zM12 17.5L6.5 12H10v-2h4v2h3.5L12 17.5zM5.12 5l.81-1h12l.94 1H5.12z"/></svg> Included Files (<?= count(get_included_files()) ?>)</summary>
                <div class="content">
                    <?php
                    $a_included_files = get_included_files();
                    if(!empty($a_included_files)) {
                        echo '<ul style="list-style-type: none; padding-left: 0;">';
                        foreach ($a_included_files as $index => $path) {
                            echo '<li style="font-family: monospace; margin-bottom: 5px;">';
                            echo '<span style="display: inline-block; width: 40px; color: #888;">[' . ($index + 1) . ']</span>';
                            echo htmlspecialchars($path);
                            echo '</li>';
                        }
                        echo '</ul>';
                    } else {
                        echo '<p class="empty-message">No files have been included.</p>';
                    }
                    ?>
                </div>
            </details>
        </div>
    </div>

    <div class="page-footer">
        <p>Generated by Arachi Framework • <?= date('Y-m-d H:i:s') ?></p>
    </div>

</div>

<script>
    const overlay = document.getElementById('arachi-profile-overlay');
    const activator = document.getElementById('arachi-profile-activator');
    const closer = document.getElementById('arachi-profile-closer');

    activator.addEventListener('click', function() {
        overlay.classList.add('active');
    });

    closer.addEventListener('click', function() {
        overlay.classList.remove('active');
    });
</script>