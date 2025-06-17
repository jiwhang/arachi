<?php

namespace tests\lib\arachi\helpers\routers;

use PHPUnit\Framework\TestCase;
use arachi\helpers\routers\router;
use arachi\system\errors\error;
use arachi\apps;
use arachi\tasks;

/**
 * Test case for the router class
 *
 * This test case covers the functionality of the router class, which handles HTTP request routing
 * by matching incoming requests against defined route patterns and dispatching them to appropriate handlers.
 *
 * @package tests\lib\arachi\helpers\routers
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Jiwhang Kim <jiwhang.kim@truecoder.org>
 */
class RouterTest extends TestCase
{
    /**
     * @var router The router instance being tested
     */
    private router $o_router;

    /**
     * Set up the test environment
     *
     * Creates a new router instance for each test
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->o_router = $this->getMockBuilder(router::class)
            ->onlyMethods(['_get_source_path', 'get_object'])
            ->getMock();
    }

    /**
     * Clean up the test environment
     *
     * Unsets the router instance after each test
     */
    protected function tearDown(): void
    {
        unset($this->o_router);
        parent::tearDown();
    }

    /**
     * Test that the router can be instantiated
     */
    public function test_router_can_be_instantiated(): void
    {
        $this->assertInstanceOf(router::class, $this->o_router);
    }

    /**
     * Test the _get_source_path method with various source types
     *
     * @dataProvider sourcePathProvider
     */
    public function test_get_source_path(string $source, ?string $expected_path): void
    {
        // Create a new router instance without mocking _get_source_path
        $o_router = $this->getMockBuilder(router::class)
            ->onlyMethods(['get_object'])
            ->getMock();

        // Use reflection to access the protected method
        $o_reflection = new \ReflectionClass($o_router);
        $o_method = $o_reflection->getMethod('_get_source_path');
        $o_method->setAccessible(true);

        // Set up $_SERVER globals for testing
        $_SERVER['HTTP_HOST'] = 'example.com';
        $_SERVER['REQUEST_URI'] = '/users/profile?id=123';
        $_SERVER['QUERY_STRING'] = 'id=123';

        $result = $o_method->invoke($o_router, $source);
        $this->assertEquals($expected_path, $result);
    }

    /**
     * Data provider for testGetSourcePath
     */
    public static function sourcePathProvider(): array
    {
        return [
            ['HTTP_host', 'example.com'],
            ['HTTP_path', '/users/profile'],
            ['HTTP_query', 'id=123'],
            ['HTTP_url', 'example.com//users/profile?id=123'],
            ['INVALID_SOURCE', null],
        ];
    }

    /**
     * Test the _is_target_match_path method with matching and non-matching paths
     */
    public function test_is_target_match_path(): void
    {
        // Use reflection to access the protected method
        $o_reflection = new \ReflectionClass($this->o_router);
        $o_method = $o_reflection->getMethod('_is_target_match_path');
        $o_method->setAccessible(true);

        // Test with matching path
        $b_result = $o_method->invoke($this->o_router, 'target', '/^\/users\/profile/', '/users/profile');
        $this->assertTrue($b_result);

        // Test with non-matching path
        $b_result = $o_method->invoke($this->o_router, 'target', '/^\/admin\/dashboard/', '/users/profile');
        $this->assertFalse($b_result);
    }

    /**
     * Test the route method with a matching route
     */
    public function test_route_with_matching_route(): void
    {
        // Mock the _get_source_path method to return a specific path
        $this->o_router->expects($this->once())
            ->method('_get_source_path')
            ->with('HTTP_path')
            ->willReturn('/users/profile');

        // Mock the get_object method to return a mock object
        $o_mock_app = $this->createMock(apps::class);
        $this->o_router->expects($this->once())
            ->method('get_object')
            ->with('app\users\profile')
            ->willReturn($o_mock_app);

        // Create test routes
        $hh_routes = [
            'users_profile' => [
                'source' => 'HTTP_path',
                'target' => 'app\users\profile',
                'rule' => '/^\/users\/profile/',
            ],
        ];

        // Call the route method
        $result = $this->o_router->route($hh_routes);

        // Assert that the result is the mock app
        $this->assertSame($o_mock_app, $result);
    }

    /**
     * Test the route method with a non-object target
     */
    public function test_route_with_non_object_target(): void
    {
        // Mock the _get_source_path method to return a specific path
        $this->o_router->expects($this->once())
            ->method('_get_source_path')
            ->with('HTTP_path')
            ->willReturn('/static/page');

        // Create test routes
        $hh_routes = [
            'static_page' => [
                'source' => 'HTTP_path',
                'target' => 'static_content',
                'rule' => '/^\/static\/page/',
                'target_type' => 'string',
            ],
        ];

        // Call the route method
        $result = $this->o_router->route($hh_routes);

        // Assert that the result is the target string
        $this->assertEquals('static_content', $result);
    }

    /**
     * Test the route method with no matching route
     */
    public function test_route_with_no_matching_route(): void
    {
        // Mock the _get_source_path method to return a specific path
        $this->o_router->expects($this->exactly(2))
            ->method('_get_source_path')
            ->willReturnMap([
                ['HTTP_path', '/unknown/path'],
                ['HTTP_host', 'example.com'],
            ]);

        // Create test routes
        $hh_routes = [
            'users_profile' => [
                'source' => 'HTTP_path',
                'target' => 'app\users\profile',
                'rule' => '/^\/users\/profile/',
            ],
            'admin_dashboard' => [
                'source' => 'HTTP_host',
                'target' => 'app\admin\dashboard',
                'rule' => '/^admin\.example\.com/',
            ],
        ];

        // Call the route method
        $result = $this->o_router->route($hh_routes);

        // Assert that the result is an error
        $this->assertInstanceOf(error::class, $result);
        $this->assertStringContainsString('Failed to route', $result->get_message());
    }

    /**
     * Test the route method with invalid route configurations
     */
    public function test_route_with_invalid_route_configuration(): void
    {
        // Create test routes with missing required parameters
        $hh_routes = [
            'missing_source' => [
                'target' => 'app\users\profile',
                'rule' => '/^\/users\/profile/',
            ],
            'missing_target' => [
                'source' => 'HTTP_path',
                'rule' => '/^\/users\/profile/',
            ],
            'missing_rule' => [
                'source' => 'HTTP_path',
                'target' => 'app\users\profile',
            ],
        ];

        // Call the route method
        $result = $this->o_router->route($hh_routes);

        // Assert that the result is an error
        $this->assertInstanceOf(error::class, $result);
        $this->assertStringContainsString('Failed to route', $result->get_message());
    }

    /**
     * Test the route method with empty source path
     */
    public function test_route_with_error_handling(): void
    {
        // Mock the _get_source_path method to return null
        $this->o_router->expects($this->once())
            ->method('_get_source_path')
            ->with('HTTP_path')
            ->willReturn(null);

        // Create test routes
        $hh_routes = [
            'users_profile' => [
                'source' => 'HTTP_path',
                'target' => 'app\users\profile',
                'rule' => '/^\/users\/profile/',
            ],
        ];

        // Call the route method
        $result = $this->o_router->route($hh_routes);

        // Assert that the result is an error
        $this->assertInstanceOf(error::class, $result);
        $this->assertStringContainsString('Failed to route', $result->get_message());
    }
}
