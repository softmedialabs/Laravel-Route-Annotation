<?php

namespace SoftmediaLabs\RouteAnnotation\Console\Commands;

use Illuminate\Console\Command;
use SoftmediaLabs\RouteAnnotation\RouteScanner;

class RouteAnnotationClearCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'route-annotation:clear';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remove the route annotation cache file';

    public function handle(RouteScanner $scanner): int
    {
        $cachePath = (string) config('route-annotation.cache_path');

        if ($scanner->clearCache($cachePath)) {
            $this->info('Route annotation cache cleared successfully!');

            return self::SUCCESS;
        }

        $this->error("Failed to clear route annotation cache file at: {$cachePath}");

        return self::FAILURE;
    }
}
