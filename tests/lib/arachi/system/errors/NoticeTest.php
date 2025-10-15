<?php

namespace tests\lib\arachi\system\errors;

use PHPUnit\Framework\TestCase;
use arachi\system\errors\notice;

/**
 * Test case for the notice class
 *
 * This test case covers the functionality of the notice class, which represents
 * notice messages in the Arachi framework. Note that notice uses 'INFO' as its
 * error level internally despite being called 'notice'.
 *
 * @package arachi.system.errors
 * @group   system.errors
 */
class NoticeTest extends TestCase
{
    /**
     * Test that a notice can be instantiated with a message
     *
     * @covers \arachi\system\errors\notice::__construct
     * @covers \arachi\system\errors\notice::get_message
     * @return void
     */
    public function test_notice_can_be_instantiated(): void
    {
        $message = 'Test notice message';
        $notice = notice::create(message: $message);
        
        $this->assertInstanceOf(notice::class, $notice);
        $this->assertEquals($message, $notice->system_error_message);
        $this->assertEquals('INFO', $notice->system_error_level);
        $this->assertNull($notice->system_error_code);
        $this->assertEquals($message, $notice->get_message());
    }

    /**
     * Test that a notice can be instantiated with a code
     *
     * @covers \arachi\system\errors\notice::__construct
     * @return void
     */
    public function test_notice_can_be_instantiated_with_code(): void
    {
        $message = 'Test notice message';
        $code = 'NOTICE_CODE';
        $notice = notice::create(message: $message, code: $code);
        
        $this->assertEquals($message, $notice->system_error_message);
        $this->assertEquals('INFO', $notice->system_error_level);
        $this->assertEquals($code, $notice->system_error_code);
    }

    /**
     * Test that the notice message is set correctly
     *
     * @covers \arachi\system\errors\notice::get_message
     * @return void
     */
    public function test_get_message_returns_correct_message(): void
    {
        $message = 'Notice message';
        $notice = notice::create(message: $message);
        $this->assertEquals($message, $notice->get_message());
    }
}