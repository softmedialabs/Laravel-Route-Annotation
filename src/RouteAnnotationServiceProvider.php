<?php

namespace Softmedia\RouteAnnotation;

use Illuminate\Contracts\Config\Repository as ConfigRepository;
use Illuminate\Routing\Router;
use Illuminate\Support\ServiceProvider;
use Softmedia\RouteAnnotation\Console\Commands\RouteAnnotationCacheCommand;
use Softmedia\RouteAnnotation\Console\Commands\RouteAnnotationClearCommand;
use Softmedia\RouteAnnotation\Console\Commands\RouteAnnotationInstallAiCommand;
use Softmedia\RouteAnnotation\Console\Commands\RouteAnnotationListCommand;
use Softmedia\RouteAnnotation\Scanner\ClassFinder;
use Softmedia\RouteAnnotation\Scanner\ControllerScanner;

class RouteAnnotationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/route-annotation.php', 'route-annotation');

        $this->app->singleton(ClassFinder::class, fn () => new ClassFinder);
        $this->app->singleton(ControllerScanner::class, fn () => new ControllerScanner);

        $this->app->singleton(RouteScanner::class, function ($app) {
            return new RouteScanner(
                $app->make(ClassFinder::class),
                $app->make(ControllerScanner::class),
                $app->make(ConfigRepository::class)
            );
        });

        $this->app->singleton(RouteRegistrar::class, function ($app) {
            return new RouteRegistrar($app->make(Router::class));
        });
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/route-annotation.php' => config_path('route-annotation.php'),
            ], 'route-annotation-config');

            $this->publishes([
                __DIR__.'/../.ai' => base_path('.agents'),
            ], 'route-annotation-ai');

            $this->commands([
                RouteAnnotationListCommand::class,
                RouteAnnotationCacheCommand::class,
                RouteAnnotationClearCommand::class,
                RouteAnnotationInstallAiCommand::class,
            ]);
        }

        if (! config('route-annotation.enabled', true)) {
            return;
        }

        // When Laravel routes are already cached, Laravel loads the cached routes automatically.
        if ($this->app->routesAreCached()) {
            return;
        }

        $this->registerAnnotatedRoutes();
    }

    protected function registerAnnotatedRoutes(): void
    {
        /** @var RouteScanner $scanner */
        $scanner = $this->app->make(RouteScanner::class);

        /** @var RouteRegistrar $registrar */
        $registrar = $this->app->make(RouteRegistrar::class);

        $cachePath = (string) config('route-annotation.cache_path');
        $scanResult = $scanner->getCached($cachePath);

        if ($scanResult === null) {
            $scanResult = $scanner->scan();
        }

        $registrar->register($scanResult);
    }
}
