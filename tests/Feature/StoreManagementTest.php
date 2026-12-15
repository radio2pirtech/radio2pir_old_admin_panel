<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\Store;
use App\Models\StoreBanner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StoreManagementTest extends TestCase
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

    private function actingAsAdmin(): User
    {
        $role = new Role();
        $role->name = 'Super Admin';
        $role->status = 'active';
        $role->save();

        $permission = new Permission();
        $permission->role = $role->id;
        $permission->dashboard = '1';
        $permission->user = '1';
        $permission->status = 'active';
        $permission->save();

        $user = User::create([
            'name' => 'Admin User',
            'email' => 'admin_' . uniqid() . '@radio2pir.com',
            'password' => Hash::make('secret123'),
            'role' => $role->id,
            'status' => 'active',
        ]);

        $this->actingAs($user);
        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);

        return $user;
    }

    public function test_creating_store_auto_generates_slug_scaffolds_folder_and_saves_banner(): void
    {
        Storage::fake('public');
        $this->actingAsAdmin();

        $slug = 'test-redfit-' . uniqid();
        $this->createdDirs[] = resource_path("views/online_stores/{$slug}");

        $response = $this->post(route('admin.store.insert'), [
            'store_name' => 'Test Redfit ' . substr($slug, -6),
            'store_slug' => $slug,
            'store_music_url' => 'https://play.radioking.io/redfit-main',
            'logo' => UploadedFile::fake()->image('logo.png', 200, 200),
            'banner_images' => [
                UploadedFile::fake()->image('banner1.jpg', 1200, 450),
                UploadedFile::fake()->image('banner2.jpg', 1200, 450),
            ],
        ]);

        $response->assertRedirect(route('admin.store'));

        $store = Store::where('store_slug', $slug)->first();
        $this->assertNotNull($store);
        $this->assertFalse($store->is_radio_enabled);
        $this->assertNull($store->radio_url);
        $this->assertFileExists(resource_path("views/online_stores/{$slug}/index.blade.php"));

        Storage::disk('public')->assertExists('logo/' . $store->store_logo);

        $banners = StoreBanner::where('store_id', $store->id)->orderBy('sort_order')->get();
        $this->assertCount(2, $banners);
        $this->assertSame(0, $banners[0]->sort_order);
        $this->assertSame(1, $banners[1]->sort_order);
        Storage::disk('public')->assertExists('banners/' . $banners[0]->image);
        Storage::disk('public')->assertExists('banners/' . $banners[1]->image);
    }

    public function test_creating_store_without_slug_auto_generates_unique_slug_from_name(): void
    {
        Storage::fake('public');
        $this->actingAsAdmin();

        $uniqueName = 'Test Auto ' . uniqid();
        $expectedSlug = \Illuminate\Support\Str::slug($uniqueName);
        $this->createdDirs[] = resource_path("views/online_stores/{$expectedSlug}");
        $this->createdDirs[] = resource_path("views/online_stores/{$expectedSlug}-2");

        $this->post(route('admin.store.insert'), [
            'store_name' => $uniqueName,
            'store_music_url' => 'https://play.radioking.io/stream-1',
            'logo' => UploadedFile::fake()->image('logo1.png'),
        ])->assertRedirect(route('admin.store'));

        $this->post(route('admin.store.insert'), [
            'store_name' => $uniqueName,
            'store_music_url' => 'https://play.radioking.io/stream-2',
            'logo' => UploadedFile::fake()->image('logo2.png'),
        ])->assertRedirect(route('admin.store'));

        $this->assertDatabaseHas('store', ['store_slug' => $expectedSlug]);
        $this->assertDatabaseHas('store', ['store_slug' => "{$expectedSlug}-2"]);
        $this->assertFileExists(resource_path("views/online_stores/{$expectedSlug}/index.blade.php"));
        $this->assertFileExists(resource_path("views/online_stores/{$expectedSlug}-2/index.blade.php"));
    }

    public function test_second_link_requires_radio_url_only_when_enabled(): void
    {
        Storage::fake('public');
        $this->actingAsAdmin();

        $response = $this->post(route('admin.store.insert'), [
            'store_name' => 'Radio Required Store',
            'store_slug' => 'test_req_' . uniqid(),
            'store_music_url' => 'https://play.radioking.io/stream-1',
            'is_radio_enabled' => '1',
            'logo' => UploadedFile::fake()->image('logo.png'),
        ]);

        $response->assertSessionHasErrors('radio_url');
    }

    public function test_updating_store_renames_folder_replaces_banner_and_toggles_second_link(): void
    {
        Storage::fake('public');
        $this->actingAsAdmin();

        $oldSlug = 'test_upd_old_' . uniqid();
        $newSlug = 'test_upd_new_' . uniqid();
        $this->createdDirs[] = resource_path("views/online_stores/{$oldSlug}");
        $this->createdDirs[] = resource_path("views/online_stores/{$newSlug}");

        $this->post(route('admin.store.insert'), [
            'store_name' => 'Old Name',
            'store_slug' => $oldSlug,
            'store_music_url' => 'https://play.radioking.io/main',
            'is_radio_enabled' => '1',
            'radio_url' => 'https://play.radioking.io/second',
            'logo' => UploadedFile::fake()->image('logo.png'),
            'banner_image' => UploadedFile::fake()->image('old_banner.jpg'),
        ])->assertRedirect(route('admin.store'));

        $store = Store::where('store_slug', $oldSlug)->firstOrFail();
        $oldBannerImage = $store->banners()->first()->image;

        $this->post(route('admin.store.update'), [
            'store_id' => $store->id,
            'store_name' => 'Updated Name',
            'store_slug' => $newSlug,
            'store_music_url' => 'https://play.radioking.io/main-updated',
            'banner_images' => [
                UploadedFile::fake()->image('new_banner_1.jpg'),
                UploadedFile::fake()->image('new_banner_2.jpg'),
            ],
        ])->assertRedirect(route('admin.store'));

        $store->refresh();
        $this->assertSame('Updated Name', $store->store_name);
        $this->assertSame($newSlug, $store->store_slug);
        $this->assertFalse($store->is_radio_enabled);
        $this->assertNull($store->radio_url);
        $this->assertDirectoryDoesNotExist(resource_path("views/online_stores/{$oldSlug}"));
        $this->assertFileExists(resource_path("views/online_stores/{$newSlug}/index.blade.php"));

        $allBanners = $store->banners()->orderBy('sort_order')->get();
        $this->assertCount(3, $allBanners);
        Storage::disk('public')->assertExists('banners/' . $oldBannerImage);
        Storage::disk('public')->assertExists('banners/' . $allBanners[1]->image);
        Storage::disk('public')->assertExists('banners/' . $allBanners[2]->image);
    }

    public function test_deleting_store_soft_deletes_record(): void
    {
        $this->actingAsAdmin();

        $store = Store::create([
            'store_name' => 'Delete Me',
            'store_slug' => 'delete-me-' . uniqid(),
            'music_url' => 'https://play.radioking.io/delete',
        ]);

        $this->get(route('admin.store.delete', $store->id))
            ->assertRedirect(route('admin.store'));

        $this->assertSoftDeleted('store', ['id' => $store->id]);
    }
}
