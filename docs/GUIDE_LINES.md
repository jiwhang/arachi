# Arachi Project Guidelines

## Naming Conventions

*   Use `snake_case` for all file names, class names, variable names, and method names.
*   Use `UPPERCASE` for constants (e.g., `NULL`, `TRUE`, `FALSE`).
*   Prefix `private` and `protected` methods with an underscore (`_`).
*   Use descriptive and meaningful names that clearly indicate the element's purpose.
*   Minimize abbreviations unless they are widely understood.
*   Employ Hungarian notation prefixes for variables:
    *   `a_`: Simple array
    *   `h_`: Simple hash (associative array)
    *   `aa_`: Array of arrays
    *   `hh_`: Hash of hashes
    *   `ah_`: Array of hashes
    *   `ha_`: Hash of arrays
    *   `o_`: Object
    *   `b_`: Boolean
    *   No prefix is required for scalar variables (e.g., integers, strings).

## Code Style

*   Write inline comments without a space after the slashes (e.g., `//Like this`).
*   Use a consistent indentation of 4 spaces.
*   Keep line length under a soft limit of 120 characters.
*   Always use type hints for method parameters and return types where possible.
*   Document all methods with PHPDoc comments.
*   Use braces for all control structures (e.g., `if`, `for`, `while`).
*   Avoid single-line blocks; always use multi-line blocks.
*   Place the opening brace on the same line as the function or control structure declaration.
*   Do not add a space after control structure keywords (e.g., `if(condition)` instead of `if (condition)`).
*   Use single quotes for strings unless double quotes are necessary for variable interpolation.
*   Always use strict comparison operators (`===` and `!==`) where possible.
*   Group related code blocks with a single blank line.
*   Avoid comments that merely restate what the code does.
*   Format SQL keywords in `UPPERCASE`.
*   In SQL, always use backticks for table and field names.
*   In SQL, use references (foreign keys) whenever possible.
*   Use trailing commas in multi-line arrays.
*   Separate logical sections of code with comment headers.

## Error Handling

*   Return error objects instead of throwing exceptions.
*   Document all possible error return types in the method's PHPDoc.
*   Always check the return values from methods that may return errors.
*   Provide meaningful and descriptive error messages to aid in debugging.

## Performance Considerations

*   Use the early return pattern to avoid unnecessary code execution.
*   Avoid nested loops when possible; consider alternative data structures or algorithms.
*   Be mindful of memory usage, especially with large data structures.
*   Cache frequently accessed values when appropriate.
*   Use database indexes for frequently queried columns.
*   Optimize database queries to fetch only the necessary columns.
*   Use batch operations for processing large datasets.

## Database Guidelines

*   Use consistent naming conventions for database objects:
    *   Tables: Singular noun (e.g., `user`, `product`).
    *   Columns: Singular, descriptive names (e.g., `user_id`, `created_at`).
*   Include `created_at`, `created_by`, `updated_at`, and `updated_by` columns in all tables.
*   Use foreign keys to maintain referential integrity.
*   Create indexes for columns used in `WHERE` clauses and `JOIN` operations.
*   Document the database schema and table relationships.
*   Use a migration system for all database schema changes.
*   Implement appropriate data validation at the database level.

## Testing

*   Place all test files under the `/srv/www/arachi.truecoder.org/vendor/arachi/arachi/tests` directory.
*   Mirror the `src/` directory structure within the `tests/` directory.
*   Run tests using the command: `php8.4 /srv/www/arachi.truecoder.org/vendor/arachi/arachi/bin/run_tests.php`.
*   The test runner script uses a local `phpunit.phar` located at `/srv/www/arachi.truecoder.org/vendor/arachi/arachi/bin/phpunit.phar`, so there is no need to install PHPUnit via Composer.
*   The PHPUnit configuration file is located at `/srv/www/arachi.truecoder.org/vendor/arachi/arachi/etc/phpunit.xml`.
*   Each test class should focus on testing a single class.
*   Use PHPUnit assertions correctly and effectively.
*   Include tests for both expected behavior and error conditions.
*   Mock external dependencies when writing unit tests.
*   Aim for high test coverage, especially for critical components.
*   For test scripts, use `camelCase` for class names and `snake_case` for method names.

## Documentation

### General Principles

*   Update documentation whenever code functionality is changed.
*   Use clear and concise language.
*   Include code examples for complex functionality.
*   Ensure documentation remains synchronized with the code.
*   For inline comments, do not include a space between `//` and the comment text.

### File/Package/Class Level Documentation

*   **File/Package level:** Place at the beginning of each file.
*   **Class level:** Place directly above the class definition.
*   If a file contains a class, only a class-level PHPDoc is needed.
*   The class-level PHPDoc should include the following tags:
    *   `@package`: The main package name.
    *   `@subpackage`: The subpackage name, if applicable.
    *   `@author`: Jiwhang Kim <jiwhang.kim@truecoder.org>
    *   `@copyright`: Jiwhang Kim <jiwhang.kim@truecoder.org>
    *   `@see`: References to related classes or files, if applicable.

### Method Level Documentation

*   Place a PHPDoc block immediately before each method.
*   Include the following tags:
    *   `@summary`: A brief, one-line description of the method's purpose.
    *   `@description`: A more detailed explanation, if necessary.
    *   `@param`: Include the type, name, and a description for each parameter.
        *   For arrays and hashes, specify the structure using array shapes (e.g., `@param array{id: int, name: string} $user User information`).
    *   `@return`: Include the type and a description of the return value.
        *   For complex return types, document the structure fully (e.g., `@return array{status: bool, message: string}|errors`).
    *   `@throws`: Document only if exceptions are used (currently, errors are returned, not thrown).
    *   `@access`: Specify the access level (`public`, `protected`, or `private`).
    *   `@author`: Jiwhang Kim <jiwhang.kim@truecoder.org>
    *   `@example`: Include code examples for complex methods.

## Security Best Practices

*   Sanitize all user inputs before processing.
*   Use prepared statements for all database queries to prevent SQL injection.
*   Implement proper authentication and authorization checks.
*   Avoid storing sensitive information in plain text; use strong hashing algorithms.
*   Apply the principle of least privilege.
*   Validate file uploads for type, size, and content.
*   Set appropriate HTTP security headers.
*   Implement CSRF (Cross-Site Request Forgery) protection for forms.
*   Log all security-relevant events.

## Version Control

*   Write meaningful and descriptive commit messages.
*   Keep commits focused on a single logical change.
*   Pull the latest changes from the remote repository before pushing your work.
*   Include ticket or issue numbers in commit messages when applicable.
*   Follow this commit message format: `[TYPE]: Brief description`
    *   **Types:** `FIX`, `FEAT`, `DOCS`, `REFACTOR`, `TEST`, `CHORE`.