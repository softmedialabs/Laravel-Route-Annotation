<?php

namespace SoftmediaLabs\RouteAnnotation\Scanner;

class ScanResult
{
    /**
     * @param  array<int, RouteDefinition>  $routes
     * @param  array<int, ResourceDefinition>  $resources
     */
    public function __construct(
        public array $routes = [],
        public array $resources = []
    ) {}

    public function merge(self $other): self
    {
        return new self(
            routes: array_merge($this->routes, $other->routes),
            resources: array_merge($this->resources, $other->resources)
        );
    }

    /**
     * @return array<string, array<int, array<string, mixed>>>
     */
    public function toArray(): array
    {
        return [
            'routes' => array_map(fn (RouteDefinition $r) => $r->toArray(), $this->routes),
            'resources' => array_map(fn (ResourceDefinition $r) => $r->toArray(), $this->resources),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $routes = array_map(
            fn (array $r) => RouteDefinition::fromArray($r),
            $data['routes'] ?? []
        );

        $resources = array_map(
            fn (array $r) => ResourceDefinition::fromArray($r),
            $data['resources'] ?? []
        );

        return new self($routes, $resources);
    }
}
