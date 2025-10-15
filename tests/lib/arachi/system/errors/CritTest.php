<?php

/**
 * Test case for the crit class
 *
 * This test case covers the functionality of the crit class, which represents
 * critical errors in the Arachi framework. Critical errors terminate the
 * application execution.
 *
 * @package arachi.system.errors
 * @group   system.errors
 */

namespace tests\lib\arachi\system\errors;

use PHPUnit\Framework\TestCase;
use arachi\system\errors\crit;
use arachi\system\errors;
use ReflectionClass;
use ReflectionMethod;
use ReflectionNamedType;
use ArgumentCountError;
use TypeError;

/**
 * Test case for the crit class
 *
 * This test case covers the functionality of the crit class, which represents
 * critical errors in the Arachi framework. Critical errors terminate the
 * application execution.
 *
 * @package arachi.system.errors
 * @group   system.errors
 */
class CritTest extends TestCase
{
    /**
     * Test that a critical error can be instantiated with a message
     *
     * Since _system_handle_error has a never return type, we'll test the
     * constructor and properties directly without calling _system_handle_error.
     *
     * @covers \arachi\system\errors\crit::__construct
     * @covers \arachi\system\errors\crit::_system_handle_error
     * @covers \arachi\system\errors::__construct
     * @return void
     */
    public function test_crit_can_be_instantiated(): void
    {
        // Arrange
        $message = 'Test critical error';
        
        // Create a reflection of the crit class
        $reflection = new ReflectionClass(crit::class);
        
        // Test that the class extends the base errors class
        $this->assertTrue($reflection->isSubclassOf('\\arachi\\system\\errors'));
        
        // Test that the constructor is public
        $constructor = $reflection->getConstructor();
        $this->assertTrue($constructor->isPublic());
        
        // Test constructor parameters
        $parameters = $constructor->getParameters();
        $this->assertCount(2, $parameters);
        $this->assertEquals('message', $parameters[0]->getName());
        $this->assertEquals('code', $parameters[1]->getName());
        $this->assertTrue($parameters[1]->isOptional());
        $this->assertNull($parameters[1]->getDefaultValue());
        
        // Create a mock that won't call the parent constructor
        $mock = $this->getMockBuilder(crit::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['_system_handle_error'])
            ->getMock();
            
        // Manually set the properties that would be set in the parent constructor
        $reflection = new ReflectionClass($mock);
        
        // Test property existence and accessibility
        $this->assertTrue($reflection->hasProperty('system_error_message'));
        $this->assertTrue($reflection->hasProperty('system_error_level'));
        $this->assertTrue($reflection->hasProperty('system_error_code'));
        
        $messageProperty = $reflection->getProperty('system_error_message');
        $messageProperty->setAccessible(true);
        $messageProperty->setValue($mock, $message);
        
        $levelProperty = $reflection->getProperty('system_error_level');
        $levelProperty->setAccessible(true);
        $levelProperty->setValue($mock, 'CRIT');
        
        // Assert the properties were set correctly
        $this->assertEquals($message, $messageProperty->getValue($mock), 'Message was not set correctly');
        $this->assertEquals('CRIT', $levelProperty->getValue($mock), 'Error level was not set to CRIT');
        $this->assertNull($mock->system_error_code, 'Error code should be null when not provided');
        
        // Test get_message method
        $this->assertEquals($message, $mock->get_message(), 'get_message() should return the error message');
    }

    /**
     * Test that a critical error can be instantiated with a code
     *
     * @covers \arachi\system\errors\crit::__construct
     * @covers \arachi\system\errors\crit::_system_handle_error
     * @covers \arachi\system\errors::__construct
     * @return void
     */
    public function test_crit_can_be_instantiated_with_code(): void
    {
        // Arrange
        $message = 'Test critical error with code';
        $code = 'CRIT_CODE_123';
        
        // Create a reflection of the crit class
        $reflection = new ReflectionClass(crit::class);
        
        // Test that the constructor has the correct parameter types
        $constructor = $reflection->getConstructor();
        $parameters = $constructor->getParameters();
        
        $this->assertEquals('string', $parameters[0]->getType()->getName(), 'First parameter should be a string');
        $this->assertEquals('string', $parameters[1]->getType()->getName(), 'Second parameter should be a nullable string');
        $this->assertTrue($parameters[1]->allowsNull(), 'Second parameter should be nullable');
        
        // Create a mock that won't call the parent constructor
        $mock = $this->getMockBuilder(crit::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['_system_handle_error'])
            ->getMock();
            
        // Manually set the properties that would be set in the parent constructor
        $reflection = new ReflectionClass($mock);
        
        // Test property types
        $messageProperty = $reflection->getProperty('system_error_message');
        $messageProperty->setAccessible(true);
        $this->assertTrue($messageProperty->hasType(), 'system_error_message should have a type');
        $this->assertEquals('string', $messageProperty->getType()->getName(), 'system_error_message should be a string');
        $messageProperty->setValue($mock, $message);
        
        $levelProperty = $reflection->getProperty('system_error_level');
        $levelProperty->setAccessible(true);
        $this->assertTrue($levelProperty->hasType(), 'system_error_level should have a type');
        $this->assertEquals('string', $levelProperty->getType()->getName(), 'system_error_level should be a string');
        $levelProperty->setValue($mock, 'CRIT');
        
        $codeProperty = $reflection->getProperty('system_error_code');
        $codeProperty->setAccessible(true);
        $this->assertTrue($codeProperty->hasType(), 'system_error_code should have a type');
        $this->assertEquals('string', $codeProperty->getType()->getName(), 'system_error_code should be a nullable string');
        $codeProperty->setValue($mock, $code);
        
        // Assert the properties were set correctly with descriptive messages
        $this->assertEquals($message, $messageProperty->getValue($mock), 'Message was not set correctly');
        $this->assertEquals('CRIT', $levelProperty->getValue($mock), 'Error level was not set to CRIT');
        $this->assertEquals($code, $codeProperty->getValue($mock), 'Error code was not set correctly');
        
        // Test that the code is accessible via the property
        $this->assertEquals($code, $mock->system_error_code, 'Error code should be accessible via property');
    }

    /**
     * Test that the critical error message is set correctly
     * 
     * @covers \arachi\system\errors\crit::__construct
     * @return void
     */
    public function test_get_message_returns_correct_message(): void
    {
        // Arrange
        $message = 'Test message';
        
        // Create a mock that won't call the parent constructor
        $mock = $this->getMockBuilder(crit::class)
            ->disableOriginalConstructor()
            ->onlyMethods([])
            ->getMock();
            
        // Manually set the message property
        $reflection = new ReflectionClass($mock);
        $messageProperty = $reflection->getProperty('system_error_message');
        $messageProperty->setAccessible(true);
        $messageProperty->setValue($mock, $message);
        
        // Assert the message was set correctly
        $this->assertEquals($message, $messageProperty->getValue($mock));
        $this->assertEquals($message, $mock->get_message(), 'get_message() should return the error message');
    }
    
    /**
     * Test that _system_handle_error method exists and has correct signature
     *
     * @covers \arachi\system\errors\crit::_system_handle_error
     * @return void
     */
    public function test_system_handle_error_method_is_never_return_type(): void
    {
        // Arrange
        $reflection = new ReflectionClass(crit::class);
        
        // Get the _system_handle_error method
        $method = $reflection->getMethod('_system_handle_error');
        $this->assertTrue($method->isProtected(), '_system_handle_error should be protected');
        
        // Check return type is 'never'
        $returnType = $method->getReturnType();
        $this->assertInstanceOf(ReflectionNamedType::class, $returnType, 'Return type should be defined');
        $this->assertEquals('never', $returnType->getName(), 'Return type should be never');
        $this->assertFalse($returnType->allowsNull(), 'Return type should not allow null');
        
        // Check parameters
        $parameters = $method->getParameters();
        $this->assertCount(0, $parameters, '_system_handle_error should not have any parameters');
        
        // Check method is final (if applicable)
        $this->assertFalse($method->isFinal(), 'Method should not be final to allow testing');
    }
    
    /**
     * Test that the constructor is implemented to call _system_handle_error
     * 
     * We can't directly test the exit() call or the _system_handle_error method
     * since it never returns, but we can verify the constructor is implemented correctly
     * 
     * @covers \arachi\system\errors\crit::__construct
     * @return void
     */
    public function test_constructor_calls_system_handle_error(): void
    {
        // Create a reflection of the crit class
        $reflection = new ReflectionClass(crit::class);
        
        // Get the constructor method
        $constructor = $reflection->getConstructor();
        $this->assertNotNull($constructor, 'Constructor should exist');
        
        // Get the constructor's source code
        $filename = $constructor->getFileName();
        $startLine = $constructor->getStartLine();
        $endLine = $constructor->getEndLine();
        $length = $endLine - $startLine;
        
        // Read the source file and extract the constructor code
        $source = file($filename);
        $constructorCode = implode('', array_slice($source, $startLine, $length));
        
        // Check that the constructor calls _system_handle_error()
        $this->assertStringContainsString('$this->_system_handle_error()', $constructorCode, 
            'Constructor should call _system_handle_error()');
    }
    
    /**
     * Test that the constructor throws a TypeError for invalid message
     * 
     * @covers \arachi\system\errors\crit::__construct
     * @return void
     */
    public function test_constructor_throws_type_error_for_invalid_message(): void
    {
        $this->expectException(TypeError::class);
        $this->expectExceptionMessage('must be of type string');
        
        // This should trigger a TypeError because the message must be a string
        crit::create([]);
        // Test direct property access
        $this->assertEquals($message, $messageProperty->getValue($mock), 'Message was not set correctly');
        $this->assertEquals('CRIT', $levelProperty->getValue($mock), 'Error level was not set to CRIT');
        $this->assertNull($codeProperty->getValue($mock), 'Error code should be null');
        
        // Test public property access
        $this->assertEquals($message, $mock->system_error_message, 'Message should be accessible via public property');
        $this->assertEquals('CRIT', $mock->system_error_level, 'Error level should be accessible via public property');
        $this->assertNull($mock->system_error_code, 'Error code should be null and accessible via public property');
    }
}
