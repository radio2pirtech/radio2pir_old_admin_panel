<?php

namespace Tests\Unit;

use App\Models\Store;
use App\Services\StoreFolderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class StoreFolderServiceTest extends TestCase
{
    use RefreshDatabase;

    private array $createdDirs = [];

    protected function tearDown(): void
    {
        foreach ($this->createdDirs as $dir) {
            if (File::isDirectory($dir)) {
                File::deleteDirectory($dir);
            }
        }

        parent::tearDown();
    }

    public function test_generate_unique_slug_handles_collisions_and_empty_names(): void
    {
        $this->assertSame('redfit', StoreFolderService::generateUniqueSlug('Redfit'));
        $this->assertSame('store', StoreFolderService::generateUniqueSlug('!!!'));

        $first = Store::create([
            'store_name' => 'Redfit',
            'store_slug' => 'redfit',
            'music_url' => 'https://example.com/1',
        ]);

        $this->assertSame('redfit-2', StoreFolderService::generateUniqueSlug('Redfit'));
        $this->assertSame('redfit', StoreFolderService::generateUniqueSlug('Redfit', $first->id));

        Store::create([
            'store_name' => 'Redfit',
            'store_slug' => 'redfit-2',
            'music_url' => 'https://example.com/2',
        ]);

        $this->assertSame('redfit-3', StoreFolderService::generateUniqueSlug('Redfit'));
    }

    public function test_ensure_store_folder_creates_index_and_preserves_existing(): void
    {
        $slug = 'test_unit_' . uniqid();
        $dir = resource_path("views/online_stores/{$slug}");
        $this->createdDirs[] = $dir;

        $this->assertTrue(StoreFolderService::ensureStoreFolder($slug));
        $this->assertFileExists("{$dir}/index.blade.php");

        File::put("{$dir}/index.blade.php", 'custom-content');
        $this->assertTrue(StoreFolderService::ensureStoreFolder($slug));
        $this->assertSame('custom-content', File::get("{$dir}/index.blade.php"));
    }

    public function test_rename_store_folder_and_rejects_invalid_slugs(): void
    {
        $oldSlug = 'test_old_' . uniqid();
        $newSlug = 'test_new_' . uniqid();
        $oldDir = resource_path("views/online_stores/{$oldSlug}");
        $newDir = resource_path("views/online_stores/{$newSlug}");
        $this->createdDirs[] = $oldDir;
        $this->createdDirs[] = $newDir;

        StoreFolderService::ensureStoreFolder($oldSlug);
        $this->assertTrue(StoreFolderService::renameStoreFolder($oldSlug, $newSlug));
        $this->assertDirectoryDoesNotExist($oldDir);
        $this->assertFileExists("{$newDir}/index.blade.php");

        $this->assertFalse(StoreFolderService::isValidSlug('../evil'));
        $this->assertFalse(StoreFolderService::ensureStoreFolder('../evil'));
        $this->assertTrue(StoreFolderService::isValidSlug('redfit-01_test'));
    }
}
