<?php

namespace SoftmediaLabs\RouteAnnotation\Scanner;

class RouteDefinition
{
    /**
     * @param  array<int, string>  $methods
     * @param  array<int, string>  $middleware
     * @param  array<int, string>  $withoutMiddleware
     * @param  array<string, string>  $wheres
     * @param  array<string, array<int, string>>  $whereIns
     * @param  array<string, mixed>  $defaults
     */
    public function __construct(
        public string $controller,
        public string $action,
        public array $methods,
        public string $uri,
        public ?string $name = null,
        public array $middleware = [],
        public array $withoutMiddleware = [],
        public ?string $domain = null,
        public array $wheres = [],
        public array $whereIns = [],
        public array $defaults = [],
        public ?bool $withTrashed = null,
        public ?bool $scopeBindings = null,
        public bool $withoutScopedBindings = false,
        public bool $fallback = false
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'controller' => $this->controller,
            'action' => $this->action,
            'methods' => $this->methods,
            'uri' => $this->uri,
            'name' => $this->name,
            'middleware' => $this->middleware,
            'withoutMiddleware' => $this->withoutMiddleware,
            'domain' => $this->domain,
            'wheres' => $this->wheres,
            'whereIns' => $this->whereIns,
            'defaults' => $this->defaults,
            'withTrashed' => $this->withTrashed,
            'scopeBindings' => $this->scopeBindings,
            'withoutScopedBindings' => $this->withoutScopedBindings,
            'fallback' => $this->fallback,
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            controller: (string) $data['controller'],
            action: (string) $data['action'],
            methods: (array) $data['methods'],
            uri: (string) $data['uri'],
            name: isset($data['name']) ? (string) $data['name'] : null,
            middleware: (array) ($data['middleware'] ?? []),
            withoutMiddleware: (array) ($data['withoutMiddleware'] ?? []),
            domain: isset($data['domain']) ? (string) $data['domain'] : null,
            wheres: (array) ($data['wheres'] ?? []),
            whereIns: (array) ($data['whereIns'] ?? []),
            defaults: (array) ($data['defaults'] ?? []),
            withTrashed: isset($data['withTrashed']) ? (bool) $data['withTrashed'] : null,
            scopeBindings: isset($data['scopeBindings']) ? (bool) $data['scopeBindings'] : null,
            withoutScopedBindings: (bool) ($data['withoutScopedBindings'] ?? false),
            fallback: (bool) ($data['fallback'] ?? false)
        );
    }
}
