<?php

namespace SoftmediaLabs\RouteAnnotation\Console\Commands;

use Illuminate\Console\Command;
use SoftmediaLabs\RouteAnnotation\RouteScanner;

class RouteAnnotationListCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'route-annotation:list';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'List all routes and resources discovered from route annotations';

    public function handle(RouteScanner $scanner): int
    {
        $this->info('Scanning controllers for route annotations...');

        $scanResult = $scanner->scan();

        $rows = [];
        foreach ($scanResult->routes as $route) {
            $rows[] = [
                'type' => 'Route',
                'methods' => implode('|', $route->methods),
                'uri' => $route->uri,
                'name' => $route->name ?? '-',
                'action' => class_basename($route->controller).'@'.$route->action,
                'middleware' => implode(', ', $route->middleware) ?: '-',
            ];
        }

        foreach ($scanResult->resources as $res) {
            $rows[] = [
                'type' => $res->isApi ? 'ApiResource' : 'Resource',
                'methods' => 'REST',
                'uri' => $res->uri,
                'name' => $res->name ?? '-',
                'action' => class_basename($res->controller),
                'middleware' => implode(', ', $res->middleware) ?: '-',
            ];
        }

        if (empty($rows)) {
            $this->warn('No annotated routes found in the configured scan paths.');

            return self::SUCCESS;
        }

        $this->table(
            ['Type', 'Methods', 'URI', 'Name', 'Action', 'Middleware'],
            $rows
        );

        $this->info(sprintf('Total: %d route(s) and resource(s) found.', count($rows)));

        return self::SUCCESS;
    }
}
