<?php

namespace app\models;

use FilesystemIterator;
use Yii;

final class CourseworkFiles
{
    private const SECTIONS = [
        'team' => ['团队作业', ['pdf', 'doc', 'docx', 'ppt', 'pptx']],
        'personal' => ['个人作业', ['zip']],
    ];

    public static function sections(): array
    {
        $sections = [];
        foreach (self::SECTIONS as $category => [$label, $extensions]) {
            $sections[$category] = [$label, array_keys(self::files($category, $extensions))];
        }
        return $sections;
    }

    public static function path(string $category, string $filename): ?string
    {
        $section = self::SECTIONS[$category] ?? null;
        return $section === null ? null : (self::files($category, $section[1])[$filename] ?? null);
    }

    /** @return array<string, string> Actual file names mapped to their canonical paths. */
    private static function files(string $category, array $extensions): array
    {
        $directory = realpath(Yii::getAlias('@app')) . DIRECTORY_SEPARATOR
            . 'data' . DIRECTORY_SEPARATOR . $category;
        if (!is_dir($directory) || realpath($directory) !== $directory) {
            return [];
        }

        $files = [];
        foreach (new FilesystemIterator($directory) as $entry) {
            $name = $entry->getFilename();
            if ($name[0] === '.' || str_contains($name, '..') || strpbrk($name, "/\\%\r\n") !== false
                || !in_array(strtolower($entry->getExtension()), $extensions, true)
                || $entry->isLink() || !$entry->isFile() || !$entry->isReadable()) {
                continue;
            }

            $path = $entry->getRealPath();
            if ($path !== false && dirname($path) === $directory) {
                $files[$name] = $path;
            }
        }

        ksort($files, SORT_NATURAL);
        return $files;
    }
}
