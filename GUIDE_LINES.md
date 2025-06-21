# Arachi Project Guidelines

## Naming Conventions
* Use snake_case for file names, class names, variable names, and method names
* Use UPPERCASE for constants (NULL, TRUE, FALSE)
* Prefix private and protected methods with underscore (_)
* Use descriptive and meaningful names that indicate purpose
* Keep abbreviations to a minimum unless widely understood
* Use Hungarian prefix notations
  * a_: simple array
  * h_: simple hash
  * aa_: complex array
  * hh_: complex hash
  * ah_: array of hash
  * ha_: hash of array
  * o_: object
  * b_: boolean
  * No prefix for scalar variables

## Code Style
* No space between comment slashes and text: //Like this
* Use consistent indentation (4 spaces always)
* Keep line length under 120 characters (soft limit)
* Always use type hints for parameters and return types when possible
* Document all methods with PHPDoc comments
* Use braces for all control structures
* No single line blocks
* Place opening brace on the same line for functions and control structures
* No space after control structure keywords (if(condition) { rather than if (condition) {)
* Use single quotes for strings unless double quotes are necessary
* Always use strict comparison operators (=== and !==) when possible
* Group related code blocks with a single blank line between them
* Avoid unnecessary comments that just restate what the code does
* Format SQL keywords in UPPERCASE
* In SQL, always back quote for tables, fields, referces
* In SQL, always try to use references.
* Use trailing commas in multi-line arrays
* Separate logical sections of code with comment headers

## Error Handling
* Return error objects rather than throwing exceptions
* Document all possible error returns in method documentation
* Check return values from methods that may return errors
* Provide meaningful error messages that aid debugging

## Performance Considerations
* Use early return pattern
* Avoid nested loops when possible
* Consider memory usage for large data structures
* Cache frequently accessed values when appropriate
* Use database indexes for frequently queried fields
* Optimize queries to fetch only needed columns
* Batch operations when processing large datasets

## Database Guidelines
* Use consistent naming conventions for database objects
  * Tables: Singular noun
  * Columns: singular, descriptive (user_id, created_at)
* Include created_at, created_by, updated_at, updated_by in all tables
* Use foreign keys to maintain referential integrity
* Create indexes for columns used in WHERE clauses and JOINs
* Document table structure and relationships
* Use migrations for all database changes
* Include appropriate data validation at the database level

## Testing
* Test files should be placed under /srv/www/arachi.truecoder.org/vendor/arachi/arachi/tests
* Maintain the same directory structure as src/ directory
* Use php8.4 /srv/www/arachi.truecoder.org/vendor/arachi/arachi/bin/run_tests.php to run tests
* /srv/www/arachi.truecoder.org/vendor/arachi/arachi/bin/run_tests.php is using /srv/www/arachi.truecoder.org/vendor/arachi/arachi/bin/phpunit.phar.
* No reason to install PhpUnit using composure
* Phpunit config files is at /srv/www/arachi.truecoder.org/vendor/arachi/arachi/etc/phpunit.xml
* Each test class should focus on testing a single class
* Use PHPUnit assertions appropriately
* Include tests for both normal and error conditions
* Mock external dependencies when testing individual units
* Aim for high test coverage, especially for critical components
* For test scripts use camel case for class name nas snake case for method name.

## Documentation

### General Principles
* Update documentation when changing code functionality
* Use clear, concise language
* Include examples for complex functionality
* Ensure documentation stays synchronized with code
* For inline comments, No space between // and the comments


### File/Package/Class Level Documentation
* File/Package level: Place at the beginning of each file
* Class level: Place right above the class defintion
* Only class level phpdoc is needed if it's a class file.
* Include:
  * Summary: Brief description of file purpose
  * Description: More detailed explanation of the file's role
  * @package: Main package name
  * @subpackage: Subpackage name if applicable
  * @author: Jiwhang Kim <jiwhang.kim@truecoder.org>
  * @copyright: Jiwhang Kim <jiwhang.kim@truecoder.org>
  * @see: References to related classes/files if applicable

### Method Level Documentation
* Place immediately before each method
* Include:
  * Summary: Brief one-line description of method purpose
  * Description: More detailed explanation when needed
  * @param: Include type, name, and description
    * For arrays and hashes, specify structure using array shapes
    * Example: `@param array{id: int, name: string} $user User information`
  * @return: Include type and description
    * For complex returns, document structure fully
    * Example: `@return array{status: bool, message: string}|errors`
  * @throws: Document only if exceptions are used (currently errors are returned not thrown)
  * @access: Specify access level (public, protected, private)
  * @author: Jiwhang Kim <jiwhang.kim@truecoder.org>
  * @example: Include code examples for complex methods

## Security Best Practices
* Sanitize all user inputs before processing
* Use prepared statements for database queries
* Implement proper authentication and authorization checks
* Avoid storing sensitive information in plain text
* Apply the principle of least privilege
* Validate file uploads for type, size, and content
* Set appropriate HTTP security headers
* Implement CSRF protection for forms
* Log security-relevant events

## Version Control
* Write meaningful commit messages
* Keep commits focused on single changes
* Pull latest changes before pushing your work
* Include ticket/issue numbers in commit messages when applicable
* Follow the commit message format: `[TYPE]: Brief description`
  * Types: FIX, FEAT, DOCS, REFACTOR, TEST, CHORE
