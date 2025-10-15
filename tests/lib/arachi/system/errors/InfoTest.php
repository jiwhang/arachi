<?php

namespace tests\lib\arachi\system\errors;

use PHPUnit\Framework\TestCase;
use arachi\system\errors\info;

/**
 * Test case for the info class
 *
 * This test case covers the functionality of the info class, which represents
 * informational messages in the Arachi framework.
 *
 * @package arachi.system.errors
 * @group   system.errors
 */
class InfoTest extends TestCase
{
    /**
     * Test that an info message can be instantiated with a message
     *
     * @covers \arachi\system\errors\info::__construct
     * @covers \arachi\system\errors\info::get_message
     * @return void
     */
    public function test_info_can_be_instantiated(): void
    {
        $message = 'Test info message';
        $info = info::create(message: $message);
        
        $this->assertInstanceOf(info::class, $info);
        $this->assertEquals($message, $info->system_error_message);
        $this->assertEquals('INFO', $info->system_error_level);
        $this->assertNull($info->system_error_code);
        $this->assertEquals($message, $info->get_message());
    }

    /**
     * Test that an info message can be instantiated with a code
     *
     * @covers \arachi\system\errors\info::__construct
     * @return void
     */
    public function test_info_can_be_instantiated_with_code(): void
    {
        $message = 'Test info message';
        $code = 'INFO_CODE';
        $info = info::create(message: $message, code: $code);
        
        $this->assertEquals($message, $info->system_error_message);
        $this->assertEquals('INFO', $info->system_error_level);
        $this->assertEquals($code, $info->system_error_code);
    }

    /**
     * Test that the info message is set correctly
     *
     * @covers \arachi\system\errors\info::get_message
     * @return void
     */
    public function test_get_message_returns_correct_message(): void
    {
        $message = 'Information message';
        $info = info::create(message: $message);
        $this->assertEquals($message, $info->get_message());
    }
}