<?php

namespace SoftmediaLabs\RouteAnnotation;

use Illuminate\Contracts\Config\Repository as ConfigRepository;
use SoftmediaLabs\RouteAnnotation\Scanner\ClassFinder;
use SoftmediaLabs\RouteAnnotation\Scanner\ControllerScanner;
use SoftmediaLabs\RouteAnnotation\Scanner\ScanResult;

class RouteScanner
{
    public function __construct(
        protected ClassFinder $classFinder,
        protected ControllerScanner $controllerScanner,
        protected ?ConfigRepository $config = null
    ) {}

    /**
     * @param  array<int, string>|null  $paths
     * @param  array<int, string>|null  $patterns
     * @param  array<int, string>|null  $excludedPaths
     */
    public function scan(?array $paths = null, ?array $patterns = null, ?array $excludedPaths = null): ScanResult
    {
        $scanPaths = $paths ?? (array) ($this->config?->get('route-annotation.scan_paths') ?? [app_path('Http/Controllers')]);
        $scanPatterns = $patterns ?? (array) ($this->config?->get('route-annotation.patterns') ?? ['*Controller.php']);
        $excluded = $excludedPaths ?? (array) ($this->config?->get('route-annotation.excluded_paths') ?? []);

        $classes = $this->classFinder->findClasses($scanPaths, $scanPatterns, $excluded);

        return $this->controllerScanner->scan($classes);
    }

    public function getCached(string $cachePath): ?ScanResult
    {
        if (! file_exists($cachePath)) {
            return null;
        }

        $data = @require $cachePath;
        if (! is_array($data)) {
            return null;
        }

        return ScanResult::fromArray($data);
    }

    public function putCache(string $cachePath, ScanResult $result): bool
    {
        $dir = dirname($cachePath);
        if (! is_dir($dir) && ! @mkdir($dir, 0755, true) && ! is_dir($dir)) {
            return false;
        }

        $dir = realpath($dir);
        if ($dir === false) {
            return false;
        }

        $temporaryPath = @tempnam($dir, '.route-annotation-');
        if ($temporaryPath === false || dirname($temporaryPath) !== $dir) {
            if ($temporaryPath !== false) {
                @unlink($temporaryPath);
            }

            return false;
        }

        $content = '<?php'.PHP_EOL.PHP_EOL.'return '.var_export($result->toArray(), true).';'.PHP_EOL;
        if (@file_put_contents($temporaryPath, $content, LOCK_EX) !== strlen($content)) {
            @unlink($temporaryPath);

            return false;
        }

        $permissions = @fileperms($cachePath);
        $permissions = $permissions === false ? (0666 & ~umask()) : ($permissions & 0777);
        if (! @chmod($temporaryPath, $permissions) || ! @rename($temporaryPath, $cachePath)) {
            @unlink($temporaryPath);

            return false;
        }

        return true;
    }

    public function clearCache(string $cachePath): bool
    {
        if (file_exists($cachePath)) {
            return @unlink($cachePath);
        }

        return true;
    }
}
