<?php

namespace SoftmediaLabs\RouteAnnotation\Tests;

use SoftmediaLabs\RouteAnnotation\RouteScanner;
use SoftmediaLabs\RouteAnnotation\Scanner\ScanResult;

class RouteScannerCacheTest extends TestCase
{
    protected string $cachePath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->cachePath = storage_path('framework/cache/test-route-annotation-atomic.php');
    }

    protected function tearDown(): void
    {
        if (file_exists($this->cachePath)) {
            @unlink($this->cachePath);
        }

        parent::tearDown();
    }

    public function test_cache_replacement_creates_a_new_complete_cache_file(): void
    {
        $scanner = $this->app->make(RouteScanner::class);
        $this->assertTrue($scanner->putCache($this->cachePath, new ScanResult([], [])));
        $previousInode = fileinode($this->cachePath);

        $result = $scanner->scan([__DIR__.'/Fixtures']);

        $this->assertTrue($scanner->putCache($this->cachePath, $result));
        clearstatcache(true, $this->cachePath);
        $this->assertNotSame($previousInode, fileinode($this->cachePath));

        $cached = $scanner->getCached($this->cachePath);
        $this->assertNotNull($cached);
        $this->assertNotEmpty($cached->routes);
    }
}
