<?php

namespace App\Http\Controllers;

use App\Helpers\Common_function;
use App\Models\Role;
use App\Models\Store;
use App\Models\StoreBanner;
use App\Services\StoreFolderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StoreController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $stores = Store::withCount([
            'banners as active_banners_count' => fn ($query) => $query->where('is_active', true),
        ])->latest()->get();

        return view('admin.store.list', compact('stores'));
    }

    public function add()
    {
        $roles = Role::get();

        return view('admin.store.add', compact('roles'));
    }

    public function insert(Request $request)
    {
        $validated = $request->validate([
            'store_name' => 'required|string|max:255',
            'store_slug' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[A-Za-z0-9_-]+$/',
                Rule::unique('store', 'store_slug')->whereNull('deleted_at'),
            ],
            'store_music_url' => 'required|url',
            'radio_url' => 'nullable|url|required_if:is_radio_enabled,1',
            'logo' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:1024',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'banner_images' => 'nullable|array',
            'banner_images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ], [
            'store_slug.regex' => 'The store slug may only contain letters, numbers, dashes, and underscores.',
        ]);

        $slug = !empty($validated['store_slug'])
            ? $validated['store_slug']
            : StoreFolderService::generateUniqueSlug($validated['store_name']);

        $logoPath = '';
        if ($request->hasFile('logo')) {
            $fileName = 'logo_' . $request->logo->hashName();
            Common_function::store_file($request->logo, '/logo', $fileName);
            $logoPath = $fileName;
        }

        $isRadioEnabled = $request->boolean('is_radio_enabled');

        $store = Store::create([
            'store_name' => $validated['store_name'],
            'store_slug' => $slug,
            'music_url' => $validated['store_music_url'],
            'radio_url' => $isRadioEnabled ? ($validated['radio_url'] ?? null) : null,
            'is_radio_enabled' => $isRadioEnabled,
            'store_logo' => $logoPath,
        ]);

        $this->storeUploadedBanners($request, $store);

        StoreFolderService::ensureStoreFolder($slug);

        return redirect()->route('admin.store')->with('success', 'Store created successfully!!');
    }

    public function edit(int $id)
    {
        $roles = Role::all();
        $stores = Store::findOrFail($id);
        $storeBanners = StoreBanner::where('store_id', $id)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.store.edit', compact('roles', 'stores', 'storeBanners'));
    }

    public function update(Request $request)
    {
        $storeId = (int) $request->input('store_id');

        $validated = $request->validate([
            'store_id' => 'required|integer|exists:store,id',
            'store_name' => 'required|string|max:255',
            'store_slug' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[A-Za-z0-9_-]+$/',
                Rule::unique('store', 'store_slug')->ignore($storeId)->whereNull('deleted_at'),
            ],
            'store_music_url' => 'required|url',
            'radio_url' => 'nullable|url|required_if:is_radio_enabled,1',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:1024',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'banner_images' => 'nullable|array',
            'banner_images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ], [
            'store_slug.regex' => 'The store slug may only contain letters, numbers, dashes, and underscores.',
        ]);

        $store = Store::findOrFail($validated['store_id']);
        $oldSlug = (string) $store->store_slug;
        $newSlug = !empty($validated['store_slug'])
            ? $validated['store_slug']
            : StoreFolderService::generateUniqueSlug($validated['store_name'], $store->id);

        $isRadioEnabled = $request->boolean('is_radio_enabled');

        $data = [
            'store_name' => $validated['store_name'],
            'store_slug' => $newSlug,
            'music_url' => $validated['store_music_url'],
            'radio_url' => $isRadioEnabled ? ($validated['radio_url'] ?? null) : null,
            'is_radio_enabled' => $isRadioEnabled,
        ];

        if ($request->hasFile('logo')) {
            $fileName = 'logo_' . $request->logo->hashName();
            Common_function::store_file($request->logo, '/logo', $fileName);
            $data['store_logo'] = $fileName;
        }

        $store->update($data);

        $this->storeUploadedBanners($request, $store);

        StoreFolderService::renameStoreFolder($oldSlug, $newSlug);

        return redirect()->route('admin.store')->with('success', 'Store updated successfully!!');
    }

    public function delete(int $id)
    {
        Store::findOrFail($id)->delete();

        return redirect()->route('admin.store')->with('success', 'Store deleted successfully!!');
    }

    /**
     * Save single or multiple uploaded banners for a store.
     */
    private function storeUploadedBanners(Request $request, Store $store): void
    {
        $files = [];
        if ($request->hasFile('banner_images')) {
            $files = array_merge($files, $request->file('banner_images'));
        }
        if ($request->hasFile('banner_image')) {
            $files[] = $request->file('banner_image');
        }

        if (empty($files)) {
            return;
        }

        $nextOrder = StoreBanner::where('store_id', $store->id)->count() === 0
            ? 0
            : ((int) StoreBanner::where('store_id', $store->id)->max('sort_order')) + 1;

        foreach ($files as $file) {
            $bannerFileName = 'banner_' . $file->hashName();
            Common_function::store_file($file, '/banners', $bannerFileName);

            StoreBanner::create([
                'store_id' => $store->id,
                'image' => $bannerFileName,
                'title' => $store->store_name,
                'sort_order' => $nextOrder++,
                'is_active' => true,
            ]);
        }
    }
}
