<?php

namespace SoftmediaLabs\RouteAnnotation\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS)]
class ApiResource extends Resource
{
    /**
     * @param  array<int, string>  $only
     * @param  array<int, string>  $except
     * @param  array<string, string>|string  $names
     * @param  array<string, string>  $parameters
     * @param  array<int, string>|string  $middleware
     * @param  array<int, string>|string  $withoutMiddleware
     */
    public function __construct(
        string $uri,
        ?string $name = null,
        array $only = [],
        array $except = [],
        array|string $names = [],
        array $parameters = [],
        bool $shallow = false,
        array|string $middleware = [],
        array|string $withoutMiddleware = [],
        ?string $domain = null,
        array $where = []
    ) {
        parent::__construct(
            uri: $uri,
            name: $name,
            only: $only,
            except: $except,
            names: $names,
            parameters: $parameters,
            shallow: $shallow,
            middleware: $middleware,
            withoutMiddleware: $withoutMiddleware,
            domain: $domain,
            where: $where,
            isApi: true
        );
    }
}
