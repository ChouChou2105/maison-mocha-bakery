<?php

namespace App\View;

use Illuminate\Support\Str;
use Illuminate\View\Compilers\BladeCompiler;

class NamedBladeCompiler extends BladeCompiler
{
    public function getCompiledPath($path): string
    {
        $path = realpath($path) ?: $path;
        $normalizedPath = str_replace('\\', '/', $path);
        $roots = [
            '' => resource_path('views'),
            '_laravel-errors.' => base_path('vendor/laravel/framework/src/Illuminate/Foundation/Exceptions/views'),
        ];

        foreach ($roots as $prefix => $directory) {
            $root = str_replace('\\', '/', realpath($directory) ?: $directory).'/';
            if (substr_compare($normalizedPath, $root, 0, strlen($root), DIRECTORY_SEPARATOR === '\\') !== 0) {
                continue;
            }

            $relativePath = substr($normalizedPath, strlen($root));
            if (preg_match('/\A([a-z0-9][a-z0-9_-]*(?:\/[a-z0-9][a-z0-9_-]*)*)\.blade\.php\z/', $relativePath, $matches)
                && strlen($matches[1]) <= 100) {
                $name = $prefix.str_replace('/', '.', $matches[1]);

                return $this->cachePath.'/'.$name.'.'.$this->compiledExtension;
            }
        }

        // Keep unusual or external view paths distinct, even when their basenames match.
        $name = Str::slug(Str::beforeLast(basename($normalizedPath), '.blade.php')) ?: 'view';

        return $this->cachePath.'/_external.'.substr($name, 0, 50).'.'.basename(parent::getCompiledPath($path));
    }
}
