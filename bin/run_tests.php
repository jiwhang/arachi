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

// Include the paths configuration file to access the DIR_TEST constant
// This allows us to use the same test directory path that's defined in the framework
require_once dirname(__DIR__, 1) . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR . 'etc' . DIRECTORY_SEPARATOR . 'paths.cfg.php';

// Use the constants from paths.cfg.php
use const arachi\config\path\DIR_TEST;
use const arachi\config\path\DIR_DOCS;
use const arachi\config\path\DIR_BIN;
use const arachi\config\path\DIR_HTDOCS;
use const arachi\config\path\DIR_ETC;

putenv('XDEBUG_MODE=coverage');

// Create docs directory if it doesn't exist
echo "Creating coverage directory...\n";
if (!is_dir(DIR_DOCS)) {
    mkdir(DIR_DOCS, 0775, true);
}

// Check if we should run with coverage (default: yes)
$with_coverage = true;

// Parse command line arguments
if (isset($argv) && count($argv) > 1) {
    foreach (array_slice($argv, 1) as $arg) {
        if ($arg === '--no-coverage') {
            $with_coverage = false;
        }
    }
}

$htdocs_dir =  DIR_HTDOCS . DIRECTORY_SEPARATOR . 'phpunit_coverage';
// Build the command
$command = 'php ' . DIR_BIN . DIRECTORY_SEPARATOR . 'phpunit.phar';
$command .= ' --configuration ' . DIR_ETC . DIRECTORY_SEPARATOR . 'phpunit.xml';
//$command .= ' --test-directory ' . DIR_TEST;

// Add coverage options if needed
if ($with_coverage) {
    echo "Running tests with code coverage...\n";
    $command .= ' --coverage-html ' . $htdocs_dir;
    $command .= ' --coverage-clover ' . DIR_DOCS . DIRECTORY_SEPARATOR . 'phpunit_coverage_clover.xml';
    $command .= ' --coverage-text=' . DIR_DOCS . DIRECTORY_SEPARATOR . 'phpunit_coverage.txt';
} else {
    echo "Running tests without code coverage...\n";
}

// Change to the directory containing the tests
// This is necessary because the phpunit.xml file uses a relative path to the tests directory
// By changing to the parent directory of the tests, we ensure that the relative path in phpunit.xml
// resolves to the correct directory as defined by DIR_TEST in paths.cfg.php
$current_dir = getcwd();
chdir(dirname(DIR_TEST));

// Execute the command and capture output
$output = [];
$return_var = 0;
exec($command, $output, $return_var);

// Change back to the original directory
chdir($current_dir);


// Output the PHPUnit results
foreach ($output as $line) {
    echo $line . "\n";
}

// Check if tests were successful
if ($return_var === 0) {
    echo "Tests completed successfully.\n";

    // Handle coverage reports if they were generated
    if ($with_coverage) {
        /*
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
    echo "Tests failed with error code $return_var.\n";
}
