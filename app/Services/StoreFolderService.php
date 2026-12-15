<?php

namespace App\Services;

use App\Models\Store;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class StoreFolderService
{
    /**
     * Generate a URL-safe, unique slug from a store name.
     */
    public static function generateUniqueSlug(string $name, ?int $ignoreStoreId = null): string
    {
        $base = Str::slug($name);
        if ($base === '') {
            $base = 'store';
        }

        $candidate = $base;
        $suffix = 2;

        while (
            Store::where('store_slug', $candidate)
                ->when($ignoreStoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreStoreId))
                ->exists()
        ) {
            $candidate = "{$base}-{$suffix}";
            $suffix++;
        }

        return $candidate;
    }

    /**
     * Validate that a slug only contains safe directory characters.
     */
    public static function isValidSlug(string $slug): bool
    {
        return preg_match('/^[A-Za-z0-9_-]+$/', $slug) === 1;
    }

    /**
     * Ensure the online_stores/{slug}/index.blade.php view exists.
     */
    public static function ensureStoreFolder(string $slug): bool
    {
        if (!self::isValidSlug($slug)) {
            return false;
        }

        $storeDir = resource_path("views/online_stores/{$slug}");
        $targetFile = "{$storeDir}/index.blade.php";

        if (File::exists($targetFile)) {
            return true;
        }

        File::ensureDirectoryExists($storeDir);

        $templatePath = resource_path('views/online_stores/_template/index.blade.php');
        if (!File::exists($templatePath)) {
            $templatePath = resource_path('views/frontStore1.blade.php');
        }

        if (File::exists($templatePath)) {
            return File::copy($templatePath, $targetFile);
        }

        return false;
    }

    /**
     * Rename an existing store's view folder when its slug changes.
     */
    public static function renameStoreFolder(string $oldSlug, string $newSlug): bool
    {
        if ($oldSlug === $newSlug) {
            return self::ensureStoreFolder($newSlug);
        }

        if (!self::isValidSlug($newSlug)) {
            return false;
        }

        $oldDir = self::isValidSlug($oldSlug) ? resource_path("views/online_stores/{$oldSlug}") : null;
        $newDir = resource_path("views/online_stores/{$newSlug}");

        if ($oldDir && File::isDirectory($oldDir) && !File::exists($newDir)) {
            File::moveDirectory($oldDir, $newDir);
        }

        return self::ensureStoreFolder($newSlug);
    }
}
