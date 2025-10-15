<?php

namespace tests\lib\arachi\system\errors;

use PHPUnit\Framework\TestCase;
use arachi\system\errors\debug;

/**
 * Test case for the debug class
 *
 * This test case covers the functionality of the debug class, which represents
 * debug messages in the Arachi framework.
 *
 * @package arachi.system.errors
 * @group   system.errors
 */
class DebugTest extends TestCase
{
    /**
     * Test that a debug message can be instantiated with a message
     *
     * @covers \arachi\system\errors\debug::__construct
     * @covers \arachi\system\errors\debug::get_message
     * @return void
     */
    public function test_debug_can_be_instantiated(): void
    {
        $message = 'Test debug message';
        $debug = debug::create(message: $message);
        
        $this->assertInstanceOf(debug::class, $debug);
        $this->assertEquals($message, $debug->system_error_message);
        $this->assertEquals('DEBUG', $debug->system_error_level);
        $this->assertNull($debug->system_error_code);
        $this->assertEquals($message, $debug->get_message());
    }

    /**
     * Test that a debug message can be instantiated with a code
     *
     * @covers \arachi\system\errors\debug::__construct
     * @return void
     */
    public function test_debug_can_be_instantiated_with_code(): void
    {
        $message = 'Test debug message';
        $code = 'DEBUG_CODE';
        $debug = debug::create(message: $message, code: $code);
        
        $this->assertEquals($message, $debug->system_error_message);
        $this->assertEquals('DEBUG', $debug->system_error_level);
        $this->assertEquals($code, $debug->system_error_code);
    }

    /**
     * Test that the debug message is set correctly
     *
     * @covers \arachi\system\errors\debug::get_message
     * @return void
     */
    public function test_get_message_returns_correct_message(): void
    {
        $message = 'Debug message';
        $debug = debug::create(message: $message);
        $this->assertEquals($message, $debug->get_message());
    }
}