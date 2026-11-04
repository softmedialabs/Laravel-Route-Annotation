<?php

namespace SoftmediaLabs\RouteAnnotation\Scanner;

use ReflectionAttribute;
use ReflectionClass;
use ReflectionMethod;
use SoftmediaLabs\RouteAnnotation\Attributes\Can;
use SoftmediaLabs\RouteAnnotation\Attributes\Defaults;
use SoftmediaLabs\RouteAnnotation\Attributes\Domain;
use SoftmediaLabs\RouteAnnotation\Attributes\Middleware;
use SoftmediaLabs\RouteAnnotation\Attributes\Prefix;
use SoftmediaLabs\RouteAnnotation\Attributes\Resource;
use SoftmediaLabs\RouteAnnotation\Attributes\Route;
use SoftmediaLabs\RouteAnnotation\Attributes\RouteName;
use SoftmediaLabs\RouteAnnotation\Attributes\ScopeBindings;
use SoftmediaLabs\RouteAnnotation\Attributes\Where;
use SoftmediaLabs\RouteAnnotation\Attributes\WhereAlpha;
use SoftmediaLabs\RouteAnnotation\Attributes\WhereAlphaNumeric;
use SoftmediaLabs\RouteAnnotation\Attributes\WhereIn;
use SoftmediaLabs\RouteAnnotation\Attributes\WhereNumber;
use SoftmediaLabs\RouteAnnotation\Attributes\WhereUlid;
use SoftmediaLabs\RouteAnnotation\Attributes\WhereUuid;
use SoftmediaLabs\RouteAnnotation\Attributes\WithoutMiddleware;
use SoftmediaLabs\RouteAnnotation\Attributes\WithoutScopedBindings;
use SoftmediaLabs\RouteAnnotation\Attributes\WithTrashed;

class ControllerScanner
{
    /**
     * @param  array<int, string>  $classes
     */
    public function scan(array $classes): ScanResult
    {
        $result = new ScanResult;

        foreach ($classes as $class) {
            $classResult = $this->scanClass($class);
            if ($classResult !== null) {
                $result = $result->merge($classResult);
            }
        }

        return $result;
    }

    public function scanClass(string $className): ?ScanResult
    {
        if (! class_exists($className)) {
            return null;
        }

        $refClass = new ReflectionClass($className);

        if ($refClass->isAbstract() || $refClass->isInterface() || $refClass->isTrait()) {
            return null;
        }

        $routes = [];
        $resources = [];

        // 1. Class-level metadata
        $classPrefixInstance = $this->getFirstAttributeInstance($refClass, Prefix::class);
        $classPrefix = $classPrefixInstance?->prefix;
        $classNamePrefix = $classPrefixInstance?->name;

        $classNameAttr = $this->getFirstAttributeInstance($refClass, RouteName::class);
        if ($classNameAttr !== null) {
            $classNamePrefix = $classNameAttr->name;
        }

        $classDomainInstance = $this->getFirstAttributeInstance($refClass, Domain::class);
        $classDomain = $classDomainInstance?->domain;

        $classMiddleware = $this->collectMiddleware($refClass);
        $classWithoutMiddleware = $this->collectWithoutMiddleware($refClass);
        $classWheres = $this->collectWheres($refClass);
        $classWhereIns = $this->collectWhereIns($refClass);
        $classDefaults = $this->collectDefaults($refClass);

        $classWithTrashedInstance = $this->getFirstAttributeInstance($refClass, WithTrashed::class);
        $classWithTrashed = $classWithTrashedInstance?->withTrashed;

        $classScopeBindingsInstance = $this->getFirstAttributeInstance($refClass, ScopeBindings::class);
        $classScopeBindings = $classScopeBindingsInstance?->scopeBindings;

        $classWithoutScopedBindings = $this->getFirstAttributeInstance($refClass, WithoutScopedBindings::class) !== null;

        // 2. Class-level Resource attribute
        /** @var resource|null $resourceAttr */
        $resourceAttr = $this->getFirstAttributeInstance($refClass, Resource::class);
        if ($resourceAttr !== null) {
            $combinedResourceUri = self::normalizeUri($classPrefix ?? '', $resourceAttr->uri);
            $combinedResourceMiddleware = array_values(array_unique(array_merge(
                $classMiddleware,
                (array) $resourceAttr->middleware
            )));
            $combinedResourceWithoutMiddleware = array_values(array_unique(array_merge(
                $classWithoutMiddleware,
                (array) $resourceAttr->withoutMiddleware
            )));
            $combinedResourceWheres = array_merge($classWheres, $resourceAttr->where);

            $resourceName = $resourceAttr->name;
            if ($resourceName !== null && $classNamePrefix !== null) {
                $resourceName = self::combineRouteName($classNamePrefix, $resourceName);
            }

            $resources[] = new ResourceDefinition(
                controller: $className,
                uri: $combinedResourceUri,
                name: $resourceName,
                isApi: $resourceAttr->isApi,
                only: $resourceAttr->only,
                except: $resourceAttr->except,
                names: $resourceAttr->names,
                parameters: $resourceAttr->parameters,
                shallow: $resourceAttr->shallow,
                middleware: $combinedResourceMiddleware,
                withoutMiddleware: $combinedResourceWithoutMiddleware,
                domain: $resourceAttr->domain ?? $classDomain,
                wheres: $combinedResourceWheres,
                whereIns: $classWhereIns
            );
        }

        // 3. Method-level routes
        foreach ($refClass->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
            if ($method->isConstructor() || $method->isDestructor()) {
                continue;
            }

            if (str_starts_with($method->getName(), '__') && $method->getName() !== '__invoke') {
                continue;
            }

            $routeAttributes = $method->getAttributes(Route::class, ReflectionAttribute::IS_INSTANCEOF);
            if (empty($routeAttributes)) {
                continue;
            }

            $methodPrefixInstance = $this->getFirstAttributeInstance($method, Prefix::class);
            $methodPrefix = $methodPrefixInstance?->prefix;

            $methodNameAttr = $this->getFirstAttributeInstance($method, RouteName::class);
            $methodDomainInstance = $this->getFirstAttributeInstance($method, Domain::class);

            $methodMiddleware = $this->collectMiddleware($method);
            $methodWithoutMiddleware = $this->collectWithoutMiddleware($method);
            $methodWheres = $this->collectWheres($method);
            $methodWhereIns = $this->collectWhereIns($method);
            $methodDefaults = $this->collectDefaults($method);

            $methodWithTrashedInstance = $this->getFirstAttributeInstance($method, WithTrashed::class);
            $methodScopeBindingsInstance = $this->getFirstAttributeInstance($method, ScopeBindings::class);
            $methodWithoutScopedBindings = $this->getFirstAttributeInstance($method, WithoutScopedBindings::class) !== null;

            foreach ($routeAttributes as $routeAttribute) {
                /** @var Route $route */
                $route = $routeAttribute->newInstance();

                $uri = self::normalizeUri(
                    $classPrefix ?? '',
                    $methodPrefix ?? '',
                    $route->uri
                );

                $rawRouteName = $route->name ?? $methodNameAttr?->name;
                $routeName = self::combineRouteName($classNamePrefix, $rawRouteName);

                $mergedMiddleware = array_values(array_unique(array_merge(
                    $classMiddleware,
                    $methodMiddleware,
                    $route->middleware
                )));

                $mergedWithoutMiddleware = array_values(array_unique(array_merge(
                    $classWithoutMiddleware,
                    $methodWithoutMiddleware,
                    $route->withoutMiddleware
                )));

                $mergedWheres = array_merge(
                    $classWheres,
                    $methodWheres,
                    $route->where
                );

                $mergedWhereIns = array_merge(
                    $classWhereIns,
                    $methodWhereIns
                );

                $mergedDefaults = array_merge(
                    $classDefaults,
                    $methodDefaults,
                    $route->defaults
                );

                $domain = $route->domain ?? $methodDomainInstance?->domain ?? $classDomain;
                $withTrashed = $route->withTrashed ?? $methodWithTrashedInstance?->withTrashed ?? $classWithTrashed;

                $withoutScope = $route->withoutScopedBindings || $methodWithoutScopedBindings || $classWithoutScopedBindings;
                $scopeBindings = $withoutScope ? false : ($route->scopeBindings ?? $methodScopeBindingsInstance?->scopeBindings ?? $classScopeBindings);

                $routes[] = new RouteDefinition(
                    controller: $className,
                    action: $method->getName(),
                    methods: $route->methods,
                    uri: $uri,
                    name: $routeName,
                    middleware: $mergedMiddleware,
                    withoutMiddleware: $mergedWithoutMiddleware,
                    domain: $domain,
                    wheres: $mergedWheres,
                    whereIns: $mergedWhereIns,
                    defaults: $mergedDefaults,
                    withTrashed: $withTrashed,
                    scopeBindings: $scopeBindings,
                    withoutScopedBindings: $withoutScope,
                    fallback: $route->fallback
                );
            }
        }

        if (empty($routes) && empty($resources)) {
            return null;
        }

        return new ScanResult(routes: $routes, resources: $resources);
    }

    public static function normalizeUri(string ...$parts): string
    {
        $segments = [];
        foreach ($parts as $part) {
            $trimmed = trim($part, '/');
            if ($trimmed !== '') {
                $segments[] = $trimmed;
            }
        }

        if (empty($segments)) {
            return '/';
        }

        return implode('/', $segments);
    }

    public static function combineRouteName(?string $prefix, ?string $name): ?string
    {
        if ($name === null || $name === '') {
            return null;
        }

        if ($prefix === null || $prefix === '') {
            return $name;
        }

        $prefix = rtrim($prefix, '.');
        $name = ltrim($name, '.');

        return $prefix.'.'.$name;
    }

    /**
     * @return array<int, string>
     */
    protected function collectMiddleware(ReflectionClass|ReflectionMethod $target): array
    {
        $middlewareList = [];

        foreach ($this->getAttributeInstances($target, Middleware::class) as $attr) {
            $middlewareList = array_merge($middlewareList, $attr->middleware);
        }

        foreach ($this->getAttributeInstances($target, Can::class) as $can) {
            $middlewareList[] = $can->middleware;
        }

        return array_values(array_unique($middlewareList));
    }

    /**
     * @return array<int, string>
     */
    protected function collectWithoutMiddleware(ReflectionClass|ReflectionMethod $target): array
    {
        $withoutMiddlewareList = [];

        foreach ($this->getAttributeInstances($target, WithoutMiddleware::class) as $attr) {
            $withoutMiddlewareList = array_merge($withoutMiddlewareList, $attr->middleware);
        }

        return array_values(array_unique($withoutMiddlewareList));
    }

    /**
     * @return array<string, string>
     */
    protected function collectWheres(ReflectionClass|ReflectionMethod $target): array
    {
        $wheres = [];

        foreach ($this->getAttributeInstances($target, Where::class) as $attr) {
            $wheres = array_merge($wheres, $attr->where);
        }

        foreach ($this->getAttributeInstances($target, WhereNumber::class) as $attr) {
            foreach ($attr->parameters as $param) {
                $wheres[$param] = '[0-9]+';
            }
        }

        foreach ($this->getAttributeInstances($target, WhereAlpha::class) as $attr) {
            foreach ($attr->parameters as $param) {
                $wheres[$param] = '[a-zA-Z]+';
            }
        }

        foreach ($this->getAttributeInstances($target, WhereAlphaNumeric::class) as $attr) {
            foreach ($attr->parameters as $param) {
                $wheres[$param] = '[a-zA-Z0-9]+';
            }
        }

        foreach ($this->getAttributeInstances($target, WhereUuid::class) as $attr) {
            foreach ($attr->parameters as $param) {
                $wheres[$param] = '[\da-fA-F]{8}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{4}-[\da-fA-F]{12}';
            }
        }

        foreach ($this->getAttributeInstances($target, WhereUlid::class) as $attr) {
            foreach ($attr->parameters as $param) {
                $wheres[$param] = '[0-7][0-9A-HJKMNP-TV-Z]{25}';
            }
        }

        return $wheres;
    }

    /**
     * @return array<string, array<int, string>>
     */
    protected function collectWhereIns(ReflectionClass|ReflectionMethod $target): array
    {
        $whereIns = [];

        foreach ($this->getAttributeInstances($target, WhereIn::class) as $attr) {
            $whereIns[$attr->parameter] = $attr->values;
        }

        return $whereIns;
    }

    /**
     * @return array<string, mixed>
     */
    protected function collectDefaults(ReflectionClass|ReflectionMethod $target): array
    {
        $defaults = [];

        foreach ($this->getAttributeInstances($target, Defaults::class) as $attr) {
            $defaults = array_merge($defaults, $attr->defaults);
        }

        return $defaults;
    }

    /**
     * @template T of object
     *
     * @param  class-string<T>  $attributeClass
     * @return array<int, T>
     */
    protected function getAttributeInstances(ReflectionClass|ReflectionMethod $target, string $attributeClass): array
    {
        $attributes = $target->getAttributes($attributeClass, ReflectionAttribute::IS_INSTANCEOF);
        $instances = [];

        foreach ($attributes as $attribute) {
            $instances[] = $attribute->newInstance();
        }

        return $instances;
    }

    /**
     * @template T of object
     *
     * @param  class-string<T>  $attributeClass
     * @return T|null
     */
    protected function getFirstAttributeInstance(ReflectionClass|ReflectionMethod $target, string $attributeClass): ?object
    {
        $instances = $this->getAttributeInstances($target, $attributeClass);

        return $instances[0] ?? null;
    }
}
