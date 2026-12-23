<?php

namespace SoftmediaLabs\RouteAnnotation\Tests;

use Orchestra\Testbench\TestCase as BaseTestCase;
use SoftmediaLabs\RouteAnnotation\RouteAnnotationServiceProvider;

abstract class TestCase extends BaseTestCase
{
    protected function getPackageProviders($app): array
    {
        return [RouteAnnotationServiceProvider::class];
    }
}
