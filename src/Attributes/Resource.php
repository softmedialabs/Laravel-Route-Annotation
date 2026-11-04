<?php

namespace SoftmediaLabs\RouteAnnotation\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS)]
class Resource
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
        public string $uri,
        public ?string $name = null,
        public array $only = [],
        public array $except = [],
        public array|string $names = [],
        public array $parameters = [],
        public bool $shallow = false,
        public array|string $middleware = [],
        public array|string $withoutMiddleware = [],
        public ?string $domain = null,
        public array $where = [],
        public bool $isApi = false
    ) {}
}
