<?php

namespace SoftmediaLabs\RouteAnnotation\Tests;

use SoftmediaLabs\RouteAnnotation\RouteRegistrar;
use SoftmediaLabs\RouteAnnotation\RouteScanner;

class IntegrationTest extends TestCase
{
    protected string $customCachePath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->customCachePath = storage_path('framework/cache/test-routes-annotation.php');
        config([
            'route-annotation.scan_paths' => [__DIR__.'/Fixtures'],
            'route-annotation.patterns' => ['*Controller.php'],
            'route-annotation.cache_path' => $this->customCachePath,
        ]);
    }

    protected function tearDown(): void
    {
        if (file_exists($this->customCachePath)) {
            @unlink($this->customCachePath);
        }

        parent::tearDown();
    }

    public function test_http_request_hits_annotated_routes(): void
    {
        $scanner = $this->app->make(RouteScanner::class);
        $registrar = $this->app->make(RouteRegistrar::class);

        $result = $scanner->scan([__DIR__.'/Fixtures']);
        $registrar->register($result);

        $response = $this->get('/simple');
        $response->assertStatus(200);
        $this->assertSame('simple index', $response->getContent());

        $postResponse = $this->post('/simple');
        $postResponse->assertStatus(200);
        $this->assertSame('simple store', $postResponse->getContent());
    }

    public function test_route_annotation_list_command(): void
    {
        $this->artisan('route-annotation:list')
            ->expectsOutputToContain('Scanning controllers for route annotations...')
            ->assertSuccessful();
    }

    public function test_route_annotation_cache_and_clear_commands(): void
    {
        $this->artisan('route-annotation:cache')
            ->expectsOutputToContain('Routes cached successfully!')
            ->assertSuccessful();

        $this->assertFileExists($this->customCachePath);

        // Verify cached file structure
        $cachedData = require $this->customCachePath;
        $this->assertIsArray($cachedData);
        $this->assertArrayHasKey('routes', $cachedData);
        $this->assertArrayHasKey('resources', $cachedData);

        // Clear command
        $this->artisan('route-annotation:clear')
            ->expectsOutputToContain('Route annotation cache cleared successfully!')
            ->assertSuccessful();

        $this->assertFileDoesNotExist($this->customCachePath);
    }

    public function test_route_cache_compatibility(): void
    {
        $scanner = $this->app->make(RouteScanner::class);
        $registrar = $this->app->make(RouteRegistrar::class);

        $result = $scanner->scan([__DIR__.'/Fixtures']);
        $registrar->register($result);

        // Laravel standard route:cache command
        $this->artisan('route:cache')
            ->assertSuccessful();

        // Standard route:clear
        $this->artisan('route:clear')
            ->assertSuccessful();
    }
}
