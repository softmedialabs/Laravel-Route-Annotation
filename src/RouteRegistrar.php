<?php

namespace SoftmediaLabs\RouteAnnotation;

use Illuminate\Routing\PendingResourceRegistration;
use Illuminate\Routing\Router;
use SoftmediaLabs\RouteAnnotation\Scanner\ResourceDefinition;
use SoftmediaLabs\RouteAnnotation\Scanner\RouteDefinition;
use SoftmediaLabs\RouteAnnotation\Scanner\ScanResult;

class RouteRegistrar
{
    public function __construct(
        protected Router $router
    ) {}

    public function register(ScanResult $scanResult): void
    {
        // 1. Register Resource controllers
        foreach ($scanResult->resources as $resource) {
            $this->registerResource($resource);
        }

        // 2. Register Individual route actions
        foreach ($scanResult->routes as $route) {
            $this->registerRoute($route);
        }

        $this->router->getRoutes()->refreshNameLookups();
        $this->router->getRoutes()->refreshActionLookups();
    }

    public function registerRoute(RouteDefinition $route): void
    {
        $action = [$route->controller, $route->action];

        $laravelRoute = $this->router->match($route->methods, $route->uri, $action);

        if ($route->name !== null && $route->name !== '') {
            $laravelRoute->name($route->name);
        }

        if (! empty($route->middleware)) {
            $laravelRoute->middleware($route->middleware);
        }

        if (! empty($route->withoutMiddleware)) {
            $laravelRoute->withoutMiddleware($route->withoutMiddleware);
        }

        if ($route->domain !== null && $route->domain !== '') {
            $laravelRoute->domain($route->domain);
        }

        foreach ($route->wheres as $param => $pattern) {
            $laravelRoute->where($param, $pattern);
        }

        foreach ($route->whereIns as $param => $values) {
            $laravelRoute->whereIn($param, $values);
        }

        if (! empty($route->defaults)) {
            $laravelRoute->setDefaults($route->defaults);
        }

        if ($route->withTrashed !== null) {
            $laravelRoute->withTrashed($route->withTrashed);
        }

        if ($route->withoutScopedBindings) {
            $laravelRoute->withoutScopedBindings();
        } elseif ($route->scopeBindings === true) {
            $laravelRoute->scopeBindings();
        }

        if ($route->fallback) {
            $laravelRoute->fallback();
        }
    }

    public function registerResource(ResourceDefinition $resource): void
    {
        if ($resource->domain !== null && $resource->domain !== '') {
            $this->router->domain($resource->domain)->group(function () use ($resource) {
                $this->registerResourceDirect($resource);
            });
        } else {
            $this->registerResourceDirect($resource);
        }
    }

    protected function registerResourceDirect(ResourceDefinition $resource): PendingResourceRegistration
    {
        $options = [];

        if (! empty($resource->only)) {
            $options['only'] = $resource->only;
        }

        if (! empty($resource->except)) {
            $options['except'] = $resource->except;
        }

        if (! empty($resource->names)) {
            $options['names'] = $resource->names;
        }

        if (! empty($resource->parameters)) {
            $options['parameters'] = $resource->parameters;
        }

        if ($resource->shallow) {
            $options['shallow'] = true;
        }

        if ($resource->isApi) {
            $pendingResource = $this->router->apiResource(
                $resource->uri,
                $resource->controller,
                $options
            );
        } else {
            $pendingResource = $this->router->resource(
                $resource->uri,
                $resource->controller,
                $options
            );
        }

        if ($resource->name !== null && $resource->name !== '') {
            $pendingResource->names($resource->name);
        }

        if (! empty($resource->middleware)) {
            $pendingResource->middleware($resource->middleware);
        }

        if (! empty($resource->withoutMiddleware)) {
            $pendingResource->withoutMiddleware($resource->withoutMiddleware);
        }

        foreach ($resource->wheres as $param => $pattern) {
            $pendingResource->where($param, $pattern);
        }

        foreach ($resource->whereIns as $param => $values) {
            $pendingResource->whereIn($param, $values);
        }

        $pendingResource->register();

        return $pendingResource;
    }
}
