<?php

namespace SoftmediaLabs\RouteAnnotation\Console\Commands;

use Illuminate\Console\Command;
use SoftmediaLabs\RouteAnnotation\RouteScanner;

class RouteAnnotationCacheCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'route-annotation:cache';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Scan and cache annotated routes to optimize performance';

    public function handle(RouteScanner $scanner): int
    {
        $cachePath = (string) config('route-annotation.cache_path');

        $this->info('Scanning controllers for route annotations...');
        $scanResult = $scanner->scan();

        if ($scanner->putCache($cachePath, $scanResult)) {
            $total = count($scanResult->routes) + count($scanResult->resources);
            $this->info("Routes cached successfully! Total: {$total} definition(s) cached to: {$cachePath}");

            return self::SUCCESS;
        }

        $this->error("Failed to write route annotation cache file to: {$cachePath}");

        return self::FAILURE;
    }
}
