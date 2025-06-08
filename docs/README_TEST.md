# Arachi Test Suite

This directory contains tests for the Arachi framework. The tests are organized to mirror the structure of the source code.

## Running Tests

### Prerequisites

- PHP 8.4 or higher
- PHPUnit 10.3 or higher
- Xdebug extension (for code coverage)

### Running All Tests

To run all tests without code coverage:

> **Note for Unix/Linux/macOS users**: You may need to make the PHPUnit PHAR file executable:
> ```bash
> chmod 755 vendor/arachi/arachi/bin/phpunit.phar
> ```

```bash
# Navigate to your project root directory (where composer.json is located)
php vendor/arachi/arachi/bin/phpunit.phar
```

### Running Tests with Code Coverage

To generate code coverage reports, use the provided PHP script:

```bash
cd /path/to/arachi
php vendor/arachi/arachi/bin/run_tests.php
```

This will run all tests and generate coverage reports in the following formats:

- HTML: `vendor/arachi/arachi/docs/phpunit_coverage.html`
- XML: `vendor/arachi/arachi/docs/phpunit_coverage_clover.xml`
- Text: `vendor/arachi/arachi/docs/phpunit_coverage.txt`

After running the tests, you can view the coverage reports at the locations listed above.

## Understanding Code Coverage Reports

Code coverage reports show which parts of your code are executed during tests and which parts are not. This helps identify areas of code that need more testing.

### HTML Report

The HTML report provides a visual representation of code coverage:

- **Green lines**: Executed during tests
- **Red lines**: Not executed during tests
- **Yellow lines**: Partially executed (e.g., only one branch of an if statement was executed)

The report includes:

- Overall coverage percentage
- Coverage by file
- Coverage by class and method
- Line-by-line coverage highlighting

### Interpreting Coverage Metrics

The report includes several metrics:

- **Lines**: Percentage of code lines executed
- **Functions and Methods**: Percentage of functions/methods called
- **Classes and Traits**: Percentage of classes instantiated
- **Branches**: Percentage of code branches executed (if statements, etc.)
- **Paths**: Percentage of execution paths taken

A high coverage percentage indicates that most of your code is being tested, but it doesn't guarantee that your tests are effective. Always focus on writing meaningful tests rather than just aiming for high coverage numbers.

## Writing Tests

When writing tests for Arachi:

1. Follow the naming convention: `[class_name].tst.php`
2. Place tests in the same directory structure as the source code
3. Focus on testing a single class per test file
4. Use PHPUnit assertions appropriately
5. Test both normal and error conditions
6. Mock external dependencies when testing individual units

## Continuous Integration

Code coverage reports are automatically generated during CI builds and can be accessed from the CI dashboard. This helps track coverage trends over time.
