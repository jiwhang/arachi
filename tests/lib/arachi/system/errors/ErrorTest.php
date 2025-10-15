<?php

namespace tests\lib\arachi\system\errors;

use PHPUnit\Framework\TestCase;
use arachi\system\errors\error;

/**
 * Test case for the error class
 *
 * This test case covers the functionality of the error class, which represents
 * standard errors in the Arachi framework.
 *
 * @package arachi.system.errors
 * @group   system.errors
 */
class ErrorTest extends TestCase
{
    /**
     * Test that an error can be instantiated with a message
     *
     * @covers \arachi\system\errors\error::__construct
     * @covers \arachi\system\errors\error::get_message
     * @return void
     */
    public function test_error_can_be_instantiated(): void
    {
        $message = 'Test error message';
        $error = error::create(message: $message);
        
        $this->assertInstanceOf(error::class, $error);
        $this->assertEquals($message, $error->system_error_message);
        $this->assertEquals('ERROR', $error->system_error_level);
        $this->assertNull($error->system_error_code);
        $this->assertEquals($message, $error->get_message());
    }

    /**
     * Test that an error can be instantiated with a code
     *
     * @covers \arachi\system\errors\error::__construct
     * @return void
     */
    public function test_error_can_be_instantiated_with_code(): void
    {
        $message = 'Test error message';
        $code = 'TEST_CODE';
        $error = error::create(message: $message, code: $code);
        
        $this->assertEquals($message, $error->system_error_message);
        $this->assertEquals('ERROR', $error->system_error_level);
        $this->assertEquals($code, $error->system_error_code);
    }

    /**
     * Test that the error message is set correctly
     *
     * @covers \arachi\system\errors\error::get_message
     * @return void
     */
    public function test_get_message_returns_correct_message(): void
    {
        $message = 'Test message';
        $error = error::create(message: $message);
        $this->assertEquals($message, $error->get_message());
    }
}