<?php

namespace tests\lib\arachi\system\errors;

use PHPUnit\Framework\TestCase;
use arachi\system\errors\warn;

/**
 * Test case for the warn class
 *
 * This test case covers the functionality of the warn class, which represents
 * warning messages in the Arachi framework.
 *
 * @package arachi.system.errors
 * @group   system.errors
 */
class WarnTest extends TestCase
{
    /**
     * Test that a warning can be instantiated with a message
     *
     * @covers \arachi\system\errors\warn::__construct
     * @covers \arachi\system\errors\warn::get_message
     * @return void
     */
    public function testWarnCanBeInstantiated(): void
    {
        $message = 'Test warning message';
        $warn = new warn($message);
        
        $this->assertInstanceOf(warn::class, $warn);
        $this->assertEquals($message, $warn->system_error_message);
        $this->assertEquals('WARN', $warn->system_error_level);
        $this->assertNull($warn->system_error_code);
        $this->assertEquals($message, $warn->get_message());
    }

    /**
     * Test that a warning can be instantiated with a code
     *
     * @covers \arachi\system\errors\warn::__construct
     * @return void
     */
    public function testWarnCanBeInstantiatedWithCode(): void
    {
        $message = 'Test warning message';
        $code = 'WARN_CODE';
        $warn = new warn($message, $code);
        
        $this->assertEquals($message, $warn->system_error_message);
        $this->assertEquals('WARN', $warn->system_error_level);
        $this->assertEquals($code, $warn->system_error_code);
    }

    /**
     * Test that the warning message is set correctly
     *
     * @covers \arachi\system\errors\warn::get_message
     * @return void
     */
    public function testGetMessageReturnsCorrectMessage(): void
    {
        $message = 'Warning message';
        $warn = new warn($message);
        $this->assertEquals($message, $warn->get_message());
    }
}
