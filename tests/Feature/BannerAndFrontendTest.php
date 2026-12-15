<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\Store;
use App\Models\StoreBanner;
use App\Models\User;
use App\Services\StoreFolderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BannerAndFrontendTest extends TestCase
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
            'name' => 'Banner Admin',
            'email' => 'banner_' . uniqid() . '@radio2pir.com',
            'password' => Hash::make('secret123'),
            'role' => $role->id,
            'status' => 'active',
        ]);

        $this->actingAs($user);
        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);

        return $user;
    }

    public function test_banner_crud_and_toggle_workflow(): void
    {
        Storage::fake('public');
        $this->actingAsAdmin();

        $store = Store::create([
            'store_name' => 'Redfit Gym',
            'store_slug' => 'test_redfit_banner_' . uniqid(),
            'music_url' => 'https://play.radioking.io/redfit',
        ]);

        $this->post(route('admin.banner.insert'), [
            'store_id' => $store->id,
            'images' => [
                UploadedFile::fake()->image('hero1.jpg', 1200, 450),
                UploadedFile::fake()->image('hero2.jpg', 1200, 450),
            ],
            'title' => 'Redfit Offer',
            'subtitle' => 'Join Today',
            'sort_order' => 1,
            'is_active' => '1',
        ])->assertRedirect(route('admin.banner', ['store_id' => $store->id]));

        $banners = StoreBanner::where('store_id', $store->id)->orderBy('sort_order')->get();
        $this->assertCount(2, $banners);
        $banner = $banners->first();
        $this->assertTrue($banner->is_active);
        Storage::disk('public')->assertExists('banners/' . $banners[0]->image);
        Storage::disk('public')->assertExists('banners/' . $banners[1]->image);

        $this->get(route('admin.banner.toggle', $banner->id))->assertRedirect();
        $this->assertFalse($banner->fresh()->is_active);

        $this->get(route('admin.banner', ['store_id' => $store->id]))
            ->assertOk()
            ->assertSee('Redfit Offer');

        $this->get(route('admin.banner.delete', $banner->id))
            ->assertRedirect(route('admin.banner', ['store_id' => $store->id]));

        $this->assertSoftDeleted('store_banners', ['id' => $banner->id]);
    }

    public function test_banner_repeater_insert_creates_multiple_distinct_banners(): void
    {
        Storage::fake('public');
        $this->actingAsAdmin();

        $store = Store::create([
            'store_name' => 'Repeater Store',
            'store_slug' => 'test_repeater_' . uniqid(),
            'music_url' => 'https://play.radioking.io/repeater',
        ]);

        $this->post(route('admin.banner.insert'), [
            'store_id' => $store->id,
            'banners' => [
                [
                    'image' => UploadedFile::fake()->image('rep1.jpg', 1200, 450),
                    'title' => 'First Slide',
                    'subtitle' => 'Sub 1',
                    'sort_order' => 0,
                    'is_active' => '1',
                ],
                [
                    'image' => UploadedFile::fake()->image('rep2.jpg', 1200, 450),
                    'title' => 'Second Slide',
                    'subtitle' => 'Sub 2',
                    'sort_order' => 1,
                    'is_active' => '1',
                ],
            ],
        ])->assertRedirect(route('admin.banner', ['store_id' => $store->id]));

        $banners = StoreBanner::where('store_id', $store->id)->orderBy('sort_order')->get();
        $this->assertCount(2, $banners);
        $this->assertSame('First Slide', $banners[0]->title);
        $this->assertSame('Second Slide', $banners[1]->title);
        Storage::disk('public')->assertExists('banners/' . $banners[0]->image);
        Storage::disk('public')->assertExists('banners/' . $banners[1]->image);
    }

    public function test_frontend_store_renders_scaffolded_page_banners_links_and_tracks_visits(): void
    {
        $slug = 'test_front_redfit_' . uniqid();
        $this->createdDirs[] = resource_path("views/online_stores/{$slug}");
        StoreFolderService::ensureStoreFolder($slug);

        $store = Store::create([
            'store_name' => 'Redfit Live',
            'store_slug' => $slug,
            'music_url' => 'https://play.radioking.io/redfit-primary',
            'is_radio_enabled' => false,
            'radio_url' => null,
        ]);

        $globalBanner = StoreBanner::create([
            'store_id' => null,
            'image' => 'global_banner.jpg',
            'title' => 'Global Banner Title',
            'is_active' => true,
            'sort_order' => 0,
        ]);

        // Fallback to global banner when store has no active banners
        $this->get("/{$slug}")
            ->assertOk()
            ->assertSee('https://play.radioking.io/redfit-primary')
            ->assertSee('Global Banner Title');

        $this->assertSame(1, $store->fresh()->visited);

        // Store-specific active banner overrides global banner
        StoreBanner::create([
            'store_id' => $store->id,
            'image' => 'store_banner.jpg',
            'title' => 'Store Specific Banner',
            'is_active' => true,
            'sort_order' => 0,
        ]);

        $this->get("/{$slug}?qrscan=true")
            ->assertOk()
            ->assertSee('Store Specific Banner')
            ->assertDontSee('Global Banner Title');

        $this->assertSame(1, $store->fresh()->qr_visited);
        $this->assertNotNull($globalBanner);
    }

    public function test_frontend_store_returns_404_for_missing_slug(): void
    {
        $this->get('/non-existent-store-' . uniqid())->assertNotFound();
    }
}
