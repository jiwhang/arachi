<?php

namespace tests\lib\arachi\system\errors;

use PHPUnit\Framework\TestCase;
use arachi\system\errors\php as PhpError;

/**
 * Test case for the php error class
 *
 * This test case covers the functionality of the php class, which represents
 * PHP errors in the Arachi framework.
 *
 * @package arachi.system.errors
 * @group   system.errors
 */
class PhpTest extends TestCase
{
    /**
     * Test that a PHP error can be instantiated with a message
     *
     * @covers \arachi\system\errors\php::__construct
     * @covers \arachi\system\errors\php::get_message
     * @return void
     */
    public function test_php_error_can_be_instantiated(): void
    {
        $message = 'Test PHP error message';
        $phpError = PhpError::create(message: $message);
        
        $this->assertInstanceOf(PhpError::class, $phpError);
        // PHP errors include a newline after the colon
        $this->assertEquals(":\n{$message}", $phpError->system_error_message);
        $this->assertEquals('PHP', $phpError->system_error_level);
        $this->assertNull($phpError->system_error_code);
        $this->assertEquals(":\n{$message}", $phpError->get_message());
    }

    /**
     * Test that a PHP error can be instantiated with a code
     *
     * @covers \arachi\system\errors\php::__construct
     * @return void
     */
    public function test_php_error_can_be_instantiated_with_code(): void
    {
        $message = 'Test PHP error message';
        $code = 'PHP_ERROR_CODE';
        $phpError = PhpError::create(message: $message, code: $code);
        
        // PHP errors include the code and a newline in the message when code is provided
        $this->assertEquals("{$code}:\n{$message}", $phpError->system_error_message);
        $this->assertEquals('PHP', $phpError->system_error_level);
        $this->assertEquals($code, $phpError->system_error_code);
    }

    /**
     * Test that the PHP error message is set correctly
     *
     * @covers \arachi\system\errors\php::get_message
     * @return void
     */
    public function test_get_message_returns_correct_message(): void
    {
        $message = 'PHP error occurred';
        $phpError = PhpError::create(message: $message);
        // PHP errors include a colon and newline in the message
        $this->assertEquals(":\n{$message}", $phpError->get_message());
    }
}