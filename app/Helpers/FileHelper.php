<?php

namespace App\Helpers;

class FileHelper
{
    public static function getMigrationPaths(string $dir): array
    {
        $paths = [$dir];

        $migrationDirs = array_diff(scandir($dir), ['..', '.']);
        $migrationDirPaths = array_map(static function ($path) use ($dir) {
            return $dir . DIRECTORY_SEPARATOR . $path;
        }, $migrationDirs);
        return array_merge($paths, $migrationDirPaths);
    }
}
