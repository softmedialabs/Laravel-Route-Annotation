<?php

namespace SoftmediaLabs\RouteAnnotation\Scanner;

use PhpToken;
use Symfony\Component\Finder\Finder;

class ClassFinder
{
    /**
     * @param  array<int, string>  $paths
     * @param  array<int, string>  $patterns
     * @param  array<int, string>  $excludedPaths
     * @return array<int, string>
     */
    public function findClasses(array $paths, array $patterns = ['*Controller.php'], array $excludedPaths = []): array
    {
        $existingPaths = array_values(array_filter($paths, fn ($p) => is_dir($p) || is_file($p)));
        if (empty($existingPaths)) {
            return [];
        }

        $finder = new Finder;
        $finder->files()->followLinks();

        foreach ($existingPaths as $path) {
            if (is_dir($path)) {
                $finder->in($path);
            } elseif (is_file($path)) {
                $finder->append([$path]);
            }
        }

        foreach ($patterns as $pattern) {
            $finder->name($pattern);
        }

        foreach ($excludedPaths as $excluded) {
            if (is_dir($excluded)) {
                $finder->notPath($excluded);
            } elseif (is_file($excluded)) {
                $finder->notPath(basename($excluded));
            }
        }

        $classes = [];

        foreach ($finder as $file) {
            $pathname = $file->getRealPath();
            $className = $this->extractClassFromFile($pathname);

            if ($className === null) {
                continue;
            }

            if (! class_exists($className)) {
                require_once $pathname;
            }

            if (class_exists($className)) {
                $classes[] = $className;
            }
        }

        return array_unique($classes);
    }

    public function extractClassFromFile(string $path): ?string
    {
        $contents = @file_get_contents($path);
        if ($contents === false || $contents === '') {
            return null;
        }

        $tokens = PhpToken::tokenize($contents);
        $namespace = '';
        $class = '';
        $inNamespace = false;

        $count = count($tokens);
        for ($i = 0; $i < $count; $i++) {
            $token = $tokens[$i];

            if ($token->id === T_NAMESPACE) {
                $inNamespace = true;
                $namespace = '';

                continue;
            }

            if ($inNamespace) {
                if ($token->text === ';' || $token->text === '{') {
                    $inNamespace = false;
                    $namespace = trim($namespace);
                } elseif ($token->id === T_NAME_QUALIFIED || $token->id === T_STRING || $token->id === T_NS_SEPARATOR) {
                    $namespace .= $token->text;
                }

                continue;
            }

            if ($token->id === T_CLASS) {
                $prev = null;
                for ($j = $i - 1; $j >= 0; $j--) {
                    if (! $tokens[$j]->isIgnorable()) {
                        $prev = $tokens[$j];
                        break;
                    }
                }

                if ($prev && ($prev->id === T_DOUBLE_COLON || $prev->id === T_NEW)) {
                    continue;
                }

                for ($k = $i + 1; $k < $count; $k++) {
                    if (! $tokens[$k]->isIgnorable()) {
                        if ($tokens[$k]->id === T_STRING) {
                            $class = $tokens[$k]->text;
                        }
                        break;
                    }
                }

                if ($class !== '') {
                    break;
                }
            }
        }

        if ($class === '') {
            return null;
        }

        return $namespace !== '' ? $namespace.'\\'.$class : $class;
    }
}
