<?php

namespace SoftmediaLabs\RouteAnnotation\Scanner;

class ResourceDefinition
{
    /**
     * @param  array<int, string>  $only
     * @param  array<int, string>  $except
     * @param  array<string, string>|string  $names
     * @param  array<string, string>  $parameters
     * @param  array<int, string>  $middleware
     * @param  array<int, string>  $withoutMiddleware
     * @param  array<string, string>  $wheres
     * @param  array<string, array<int, string>>  $whereIns
     */
    public function __construct(
        public string $controller,
        public string $uri,
        public ?string $name = null,
        public bool $isApi = false,
        public array $only = [],
        public array $except = [],
        public array|string $names = [],
        public array $parameters = [],
        public bool $shallow = false,
        public array $middleware = [],
        public array $withoutMiddleware = [],
        public ?string $domain = null,
        public array $wheres = [],
        public array $whereIns = []
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'controller' => $this->controller,
            'uri' => $this->uri,
            'name' => $this->name,
            'isApi' => $this->isApi,
            'only' => $this->only,
            'except' => $this->except,
            'names' => $this->names,
            'parameters' => $this->parameters,
            'shallow' => $this->shallow,
            'middleware' => $this->middleware,
            'withoutMiddleware' => $this->withoutMiddleware,
            'domain' => $this->domain,
            'wheres' => $this->wheres,
            'whereIns' => $this->whereIns,
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            controller: (string) $data['controller'],
            uri: (string) $data['uri'],
            name: isset($data['name']) ? (string) $data['name'] : null,
            isApi: (bool) ($data['isApi'] ?? false),
            only: (array) ($data['only'] ?? []),
            except: (array) ($data['except'] ?? []),
            names: $data['names'] ?? [],
            parameters: (array) ($data['parameters'] ?? []),
            shallow: (bool) ($data['shallow'] ?? false),
            middleware: (array) ($data['middleware'] ?? []),
            withoutMiddleware: (array) ($data['withoutMiddleware'] ?? []),
            domain: isset($data['domain']) ? (string) $data['domain'] : null,
            wheres: (array) ($data['wheres'] ?? []),
            whereIns: (array) ($data['whereIns'] ?? [])
        );
    }
}
