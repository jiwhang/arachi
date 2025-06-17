<?php

namespace tests\lib\arachi\system;

use PHPUnit\Framework\TestCase;
use arachi\system\errors;
use arachi\system;

/**
 * Test case for the errors class
 *
 * This test case covers the functionality of the errors class, specifically
 * the _system_handle_error method which handles errors through a multi-step process.
 *
 * @package tests\lib\arachi\system
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Jiwhang Kim <jiwhang.kim@truecoder.org>
 */
class ErrorsTest extends TestCase
{
    /**
     * Set up the test environment
     *
     * Resets the static properties of the system class before each test
     */
    protected function setUp(): void
    {
        parent::setUp();

        // Reset static properties using reflection
        $this->resetSystemStaticProperties();
    }

    /**
     * Reset static properties of the system class
     *
     * Uses reflection to reset the static properties of the system class
     * to ensure tests don't affect each other
     */
    private function resetSystemStaticProperties(): void
    {
        $reflectionClass = new \ReflectionClass(system::class);

        $properties = [
            'h_handlers' => [],
            'ho_processes' => []
        ];

        foreach ($properties as $property => $value) {
            $prop = $reflectionClass->getProperty($property);
            $prop->setAccessible(true);
            $prop->setValue(null, $value);
        }
    }

    /**
     * Test that _system_handle_error calls controller method if available
     *
     * This test verifies that the _system_handle_error method calls the
     * appropriate controller method if one is available for the error level.
     */
    public function test_system_handle_error_calls_controller_method(): void
    {
        // Create a proper controller class with the required method
        $o_controller = new class {
            public function arachi_handle_test() {
                return 'controller_handled';
            }
        };

        // Set the controller as a process in the system
        $reflectionClass = new \ReflectionClass(system::class);
        $prop = $reflectionClass->getProperty('ho_processes');
        $prop->setAccessible(true);
        $prop->setValue(null, ['controller' => $o_controller]);

        // Create a test error object
        $o_error = new class('Test error', 'TEST') extends errors {
            public function __construct(string $message, string $level)
            {
                parent::__construct($message, $level);
            }

            // Make the protected method public for testing
            public function test_system_handle_error(): mixed
            {
                return $this->_system_handle_error();
            }
        };

        // Call the method and check the result
        $result = $o_error->test_system_handle_error();

        // Assert that the controller method was called and returned the expected result
        $this->assertEquals('controller_handled', $result);
    }

    /**
     * Test that _system_handle_error calls registered handler if available
     *
     * This test verifies that the _system_handle_error method calls the
     * registered handler for the error level and code if one is available.
     */
    public function test_system_handle_error_calls_registered_handler(): void
    {
        // Create a handler function
        $handler = function() {
            return 'handler_called';
        };

        // Register the handler for the test error level and code
        $reflectionClass = new \ReflectionClass(system::class);
        $prop = $reflectionClass->getProperty('h_handlers');
        $prop->setAccessible(true);
        $prop->setValue(null, ['test' => ['TEST_CODE' => $handler]]);

        // Create a test error object
        $o_error = new class('Test error', 'TEST', 'TEST_CODE') extends errors {
            public function __construct(string $message, string $level, ?string $code = null)
            {
                parent::__construct($message, $level, $code);
            }

            // Make the protected method public for testing
            public function test_system_handle_error(): mixed
            {
                return $this->_system_handle_error();
            }
        };

        // Call the method and check the result
        $result = $o_error->test_system_handle_error();

        // Assert that the handler was called and returned the expected result
        $this->assertEquals('handler_called', $result);
    }

    /**
     * Test that _system_handle_error returns __ERROR_HANDLER_NOT_FOUND__ when no handler is found
     *
     * This test verifies that the _system_handle_error method returns
     * __ERROR_HANDLER_NOT_FOUND__ when no controller method or registered handler
     * is available for the error level and code.
     */
    public function test_system_handle_error_returns_not_found_when_no_handler_exists(): void
    {
        // Create a test error object with lowercase level
        $o_error = new class('Test error', 'error') extends errors {
            public function __construct(string $message, string $level)
            {
                parent::__construct($message, $level);
            }

            // Make the protected method public for testing
            public function test_system_handle_error(): mixed
            {
                return $this->_system_handle_error();
            }
        };

        // Call the method and check the result
        $result = $o_error->test_system_handle_error();

        // The error message should have the level in uppercase
        $this->assertEquals('__ERROR_ERROR_HANDLER_NOT_FOUND__', $result);
    }

    /**
     * Test that the constructor initializes properties correctly
     *
     * This test verifies that the constructor correctly initializes the error message,
     * level, and code properties.
     */
    public function test_constructor_initializes_properties_correctly(): void
    {
        // Create a test error object with lowercase level
        $o_error = new class('Test error', 'error', 'TEST_CODE') extends errors {
            public function __construct(string $message, string $level, ?string $code = null)
            {
                parent::__construct($message, $level, $code);
            }
        };

        // Assert that the properties are set correctly
        $this->assertEquals('Test error', $o_error->system_error_message);
        // The level should be stored in lowercase
        $this->assertEquals('error', $o_error->system_error_level);
        $this->assertEquals('TEST_CODE', $o_error->system_error_code);
    }

    /**
     * Test that the get_message method returns the error message
     *
     * This test verifies that the get_message method returns the correct error message.
     */
    public function test_get_message_returns_error_message(): void
    {
        // Create a test error object
        $o_error = new class('Test error', 'TEST') extends errors {
            public function __construct(string $message, string $level)
            {
                parent::__construct($message, $level);
            }
        };

        // Assert that get_message returns the correct message
        $this->assertEquals('Test error', $o_error->get_message());
    }

    /**
     * Test that the _system_get_stack method returns stack trace information
     *
     * This test verifies that the _system_get_stack method returns an array of stack trace
     * information with the expected structure.
     */
    public function test_system_get_stack_returns_stack_trace_information(): void
    {
        // Create a test error object with a public method to access _system_get_stack
        $o_error = new class('Test error', 'TEST') extends errors {
            public function __construct(string $message, string $level)
            {
                parent::__construct($message, $level);
            }

            // Make the protected method public for testing
            public function test_system_get_stack(): array
            {
                return $this->_system_get_stack();
            }
        };

        // Get the stack trace
        $ah_stack = $o_error->test_system_get_stack();

        // Assert that the stack trace is an array and has the expected structure
        $this->assertIsArray($ah_stack);
        $this->assertNotEmpty($ah_stack);

        // Check the structure of the first stack frame
        $h_frame = $ah_stack[0];
        $this->assertArrayHasKey('file', $h_frame);
        $this->assertArrayHasKey('class', $h_frame);
        $this->assertArrayHasKey('line', $h_frame);
        $this->assertArrayHasKey('function', $h_frame);
    }
}
