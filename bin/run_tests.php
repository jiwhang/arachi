#!/usr/bin/env php
<?php
/**
 * Script to run PHPUnit tests with code coverage
 *
 * This script replaces the shell script version and works across different operating systems.
 * It creates coverage directories, runs PHPUnit with coverage enabled, and displays the
 * location of the generated coverage reports.
 *
 * @package Arachi
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Jiwhang Kim <jiwhang.kim@truecoder.org>
 */
namespace arachi\bin\tests;

// Include the paths configuration file to access framework-defined constants.
// This ensures that paths like DIR_TEST and DIR_DOCS are correctly resolved.
require_once dirname(__DIR__, 1) . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR . 'etc' . DIRECTORY_SEPARATOR . 'paths.cfg.php';

// Import necessary constants from the framework's path configuration.
use const arachi\config\path\DIR_TEST;    // Path to the test directory.
use const arachi\config\path\DIR_DOCS;    // Path to the documentation/coverage reports directory.
use const arachi\config\path\DIR_BIN;     // Path to the binary scripts (e.g., phpunit.phar).
use const arachi\config\path\DIR_HTDOCS;  // Path to the web root directory.
use const arachi\config\path\DIR_ETC;     // Path to the configuration directory.

// Set the XDEBUG_MODE environment variable to 'coverage'.
// This is essential for Xdebug to collect code coverage data during test execution.
putenv('XDEBUG_MODE=coverage');

// Create the documentation/coverage directory if it does not already exist.
echo "Creating coverage directory...\n";
if (!is_dir(DIR_DOCS)) {
    // Attempt to create the directory with read/write/execute permissions for owner/group.
    mkdir(DIR_DOCS, 0775, true);
}

// Initialize a flag to determine if tests should be run with code coverage.
$with_coverage = true;

// Parse command-line arguments to allow disabling code coverage.
if (isset($argv) && count($argv) > 1) {
    foreach (array_slice($argv, 1) as $arg) {
        if ($arg === '--no-coverage') {
            $with_coverage = false; // Disable coverage if the --no-coverage flag is present.
        }
    }
}

// Define the directory where HTML coverage reports will be stored within the web root.
$htdocs_dir =  DIR_HTDOCS . DIRECTORY_SEPARATOR . 'phpunit_coverage';

// Build the PHPUnit command string.
$command = 'php ' . DIR_BIN . DIRECTORY_SEPARATOR . 'phpunit.phar';
$command .= ' --configuration ' . DIR_ETC . DIRECTORY_SEPARATOR . 'phpunit.xml';
// The commented-out line below shows how a specific test directory could be specified.
//$command .= ' --test-directory ' . DIR_TEST;

// Add code coverage options to the command if `$with_coverage` is TRUE.
if ($with_coverage) {
    echo "Running tests with code coverage...\n";
    $command .= ' --coverage-html ' . $htdocs_dir; // Generate HTML coverage report.
    $command .= ' --coverage-clover ' . DIR_DOCS . DIRECTORY_SEPARATOR . 'phpunit_coverage_clover.xml'; // Generate Clover XML coverage report.
    $command .= ' --coverage-text=' . DIR_DOCS . DIRECTORY_SEPARATOR . 'phpunit_coverage.txt'; // Generate text coverage report.
} else {
    echo "Running tests without code coverage...\n";
}

// Change the current working directory to the parent directory of the tests.
// This is crucial because `phpunit.xml` often uses relative paths to locate test files.
// By changing the directory, we ensure that PHPUnit resolves these paths correctly.
$current_dir = getcwd(); // Store the original working directory.
chdir(dirname(DIR_TEST)); // Change to the directory containing the tests.

// Execute the PHPUnit command and capture its output and return status.
$output = []; // Array to store lines of output from the command.
$return_var = 0; // Variable to store the exit status of the command.
exec($command, $output, $return_var);

// Change back to the original working directory to restore the environment.
chdir($current_dir);


// Output the results captured from the PHPUnit execution.
foreach ($output as $line) {
    echo $line . "\n";
}

// Check the return status of the PHPUnit command to determine if tests were successful.
if ($return_var === 0) {
    echo "Tests completed successfully.\n";

    // If code coverage was enabled, provide information about the generated reports.
    if ($with_coverage) {
        /*
        // This commented-out block shows how an `index.html` file might be renamed
        // to a more specific `phpunit_coverage.html` after generation.
        // Rename index.html to phpunit_coverage.html
        $index_file = "$htdocs_dir/index.html";
        $coverage_file = "$htdocs_dir/phpunit_coverage.html";
        if (file_exists($index_file)) {
            rename($index_file, $coverage_file);
        }
        */
        echo "Coverage report is available at:\n";
        echo "- HTML: $htdocs_dir/phpunit_coverage.html\n";
        echo "- XML: " . DIR_DOCS . DIRECTORY_SEPARATOR . 'phpunit_coverage_clover.xml' . "\n";
        echo "- Text: " . DIR_DOCS . DIRECTORY_SEPARATOR . 'phpunit_coverage.txt' . "\n";
    }
} else {
    // If tests failed, report the error code.
    echo "Tests failed with error code $return_var.\n";
}