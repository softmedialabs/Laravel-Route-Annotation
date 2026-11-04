<?php

namespace SoftmediaLabs\RouteAnnotation\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_METHOD | Attribute::TARGET_CLASS | Attribute::IS_REPEATABLE)]
class Route
{
    /**
     * @var array<int, string>
     */
    public array $methods;

    /**
     * @var array<int, string>
     */
    public array $middleware;

    /**
     * @var array<int, string>
     */
    public array $withoutMiddleware;

    /**
     * @param  array<int, string>|string  $methods
     * @param  array<int, string>|string  $middleware
     * @param  array<int, string>|string  $withoutMiddleware
     * @param  array<string, string>  $where
     * @param  array<string, mixed>  $defaults
     */
    public function __construct(
        array|string $methods = ['GET', 'HEAD'],
        public string $uri = '',
        public ?string $name = null,
        array|string $middleware = [],
        array|string $withoutMiddleware = [],
        public array $where = [],
        public ?string $domain = null,
        public array $defaults = [],
        public ?bool $withTrashed = null,
        public ?bool $scopeBindings = null,
        public bool $withoutScopedBindings = false,
        public bool $fallback = false
    ) {
        $this->methods = array_map('strtoupper', (array) $methods);
        $this->middleware = (array) $middleware;
        $this->withoutMiddleware = (array) $withoutMiddleware;
    }
}
