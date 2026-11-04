<?php

namespace SoftmediaLabs\RouteAnnotation\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_METHOD | Attribute::IS_REPEATABLE)]
class Fallback extends Route
{
    /**
     * @param  array<int, string>|string  $middleware
     * @param  array<int, string>|string  $withoutMiddleware
     * @param  array<string, mixed>  $defaults
     */
    public function __construct(
        string $uri = '{fallbackPlaceholder}',
        ?string $name = null,
        array|string $middleware = [],
        array|string $withoutMiddleware = [],
        ?string $domain = null,
        array $defaults = []
    ) {
        parent::__construct(
            methods: ['GET', 'HEAD', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],
            uri: $uri,
            name: $name,
            middleware: $middleware,
            withoutMiddleware: $withoutMiddleware,
            where: ['fallbackPlaceholder' => '.*'],
            domain: $domain,
            defaults: $defaults,
            fallback: true
        );
    }
}
