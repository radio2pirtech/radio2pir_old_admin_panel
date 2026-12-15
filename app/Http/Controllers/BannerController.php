<?php

namespace App\Http\Controllers;

use App\Helpers\Common_function;
use App\Models\Store;
use App\Models\StoreBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $storeId = $request->query('store_id');
        $stores = Store::orderBy('store_name')->get();

        $banners = StoreBanner::with('store')
            ->when($storeId === 'global', function ($query) {
                $query->whereNull('store_id');
            })
            ->when($storeId && $storeId !== 'global', function ($query) use ($storeId) {
                $query->where('store_id', $storeId);
            })
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        return view('admin.banner.list', compact('banners', 'stores', 'storeId'));
    }

    public function add(Request $request)
    {
        $stores = Store::orderBy('store_name')->get();
        $selectedStoreId = $request->query('store_id');

        return view('admin.banner.add', compact('stores', 'selectedStoreId'));
    }

    public function insert(Request $request)
    {
        $validated = $request->validate([
            'store_id' => 'nullable|integer|exists:store,id',
            'banners' => 'nullable|array|min:1',
            'banners.*.image' => 'required_with:banners|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'banners.*.title' => 'nullable|string|max:255',
            'banners.*.subtitle' => 'nullable|string|max:255',
            'banners.*.button_text' => 'nullable|string|max:100',
            'banners.*.button_link' => 'nullable|url|max:255',
            'banners.*.sort_order' => 'nullable|integer|min:0',
            'image' => 'nullable|required_without_all:images,banners|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'images' => 'nullable|required_without_all:image,banners|array|min:1',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|url|max:255',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $createdCount = 0;

        if ($request->has('banners') && is_array($request->input('banners'))) {
            foreach ($request->input('banners') as $index => $row) {
                $file = $request->file("banners.{$index}.image");
                if (!$file) {
                    continue;
                }

                $fileName = 'banner_' . $file->hashName();
                Common_function::store_file($file, '/banners', $fileName);

                StoreBanner::create([
                    'store_id' => $validated['store_id'] ?? null,
                    'image' => $fileName,
                    'title' => $row['title'] ?? null,
                    'subtitle' => $row['subtitle'] ?? null,
                    'button_text' => $row['button_text'] ?? null,
                    'button_link' => $row['button_link'] ?? null,
                    'sort_order' => isset($row['sort_order']) ? (int) $row['sort_order'] : $index,
                    'is_active' => !empty($row['is_active']),
                ]);

                $createdCount++;
            }
        } else {
            $files = [];
            if ($request->hasFile('images')) {
                $files = array_merge($files, $request->file('images'));
            }
            if ($request->hasFile('image')) {
                $files[] = $request->file('image');
            }

            $sortOrder = (int) ($validated['sort_order'] ?? 0);

            foreach ($files as $file) {
                $fileName = 'banner_' . $file->hashName();
                Common_function::store_file($file, '/banners', $fileName);

                StoreBanner::create([
                    'store_id' => $validated['store_id'] ?? null,
                    'image' => $fileName,
                    'title' => $validated['title'] ?? null,
                    'subtitle' => $validated['subtitle'] ?? null,
                    'button_text' => $validated['button_text'] ?? null,
                    'button_link' => $validated['button_link'] ?? null,
                    'sort_order' => $sortOrder++,
                    'is_active' => $request->boolean('is_active'),
                ]);

                $createdCount++;
            }
        }

        return redirect()
            ->route('admin.banner', !empty($validated['store_id']) ? ['store_id' => $validated['store_id']] : [])
            ->with('success', $createdCount > 1 ? "{$createdCount} banners created successfully!!" : 'Banner created successfully!!');
    }

    public function edit(int $id)
    {
        $banner = StoreBanner::findOrFail($id);
        $stores = Store::orderBy('store_name')->get();

        return view('admin.banner.edit', compact('banner', 'stores'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'banner_id' => 'required|integer|exists:store_banners,id',
            'store_id' => 'nullable|integer|exists:store,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|url|max:255',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $banner = StoreBanner::findOrFail($validated['banner_id']);

        $data = [
            'store_id' => $validated['store_id'] ?? null,
            'title' => $validated['title'] ?? null,
            'subtitle' => $validated['subtitle'] ?? null,
            'button_text' => $validated['button_text'] ?? null,
            'button_link' => $validated['button_link'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->hasFile('image')) {
            if ($banner->image && Storage::disk('public')->exists('banners/' . $banner->image)) {
                Storage::disk('public')->delete('banners/' . $banner->image);
            }

            $fileName = 'banner_' . $request->image->hashName();
            Common_function::store_file($request->image, '/banners', $fileName);
            $data['image'] = $fileName;
        }

        $banner->update($data);

        return redirect()
            ->route('admin.banner', !empty($validated['store_id']) ? ['store_id' => $validated['store_id']] : [])
            ->with('success', 'Banner updated successfully!!');
    }

    public function delete(int $id)
    {
        $banner = StoreBanner::findOrFail($id);
        $storeId = $banner->store_id;

        if ($banner->image && Storage::disk('public')->exists('banners/' . $banner->image)) {
            Storage::disk('public')->delete('banners/' . $banner->image);
        }

        $banner->delete();

        return redirect()
            ->route('admin.banner', $storeId ? ['store_id' => $storeId] : [])
            ->with('success', 'Banner deleted successfully!!');
    }

    public function toggleStatus(int $id)
    {
        $banner = StoreBanner::findOrFail($id);
        $banner->update(['is_active' => !$banner->is_active]);

        return redirect()->back()->with('success', 'Banner status updated successfully!!');
    }
}
