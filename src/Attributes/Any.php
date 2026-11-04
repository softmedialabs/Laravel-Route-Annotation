<?php

namespace SoftmediaLabs\RouteAnnotation\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_METHOD | Attribute::IS_REPEATABLE)]
class Any extends Route
{
    /**
     * @param  array<int, string>|string  $middleware
     * @param  array<int, string>|string  $withoutMiddleware
     * @param  array<string, string>  $where
     * @param  array<string, mixed>  $defaults
     */
    public function __construct(
        string $uri = '',
        ?string $name = null,
        array|string $middleware = [],
        array|string $withoutMiddleware = [],
        array $where = [],
        ?string $domain = null,
        array $defaults = [],
        ?bool $withTrashed = null,
        ?bool $scopeBindings = null,
        bool $withoutScopedBindings = false
    ) {
        parent::__construct(
            methods: ['GET', 'HEAD', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],
            uri: $uri,
            name: $name,
            middleware: $middleware,
            withoutMiddleware: $withoutMiddleware,
            where: $where,
            domain: $domain,
            defaults: $defaults,
            withTrashed: $withTrashed,
            scopeBindings: $scopeBindings,
            withoutScopedBindings: $withoutScopedBindings,
            fallback: false
        );
    }
}
