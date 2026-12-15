<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\StoreBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class FrontendStoreController extends Controller
{
    /**
     * Handle the display of a specific store.
     */
    public function show(string $slug, Request $request)
    {
        if ($slug === 'admin') {
            return redirect('admin/login');
        }

        $store = Store::where('store_slug', $slug)->first();

        if (!$store) {
            abort(404);
        }

        $this->updateVisitCount($store, $request);

        $banners = $this->getActiveBanners($store);

        // Automatically use a store-specific Blade view when one exists.
        // Slugs are restricted here before being used to build a view name.
        if (preg_match('/^[A-Za-z0-9_-]+$/', $slug)) {
            $customView = "online_stores.{$slug}.index";

            if (View::exists($customView)) {
                return view($customView, ['page' => $store, 'banners' => $banners]);
            }
        }

        // Fallback for generic stores
        return view('frontStore1', ['page' => $store, 'banners' => $banners]);
    }

    /**
     * Legacy route handler for /1/{slug}
     */
    public function showLegacy(string $slug, Request $request)
    {
        if ($slug === 'admin') {
            return redirect('admin/login');
        }

        $store = Store::where('store_slug', $slug)->first();

        if (!$store) {
            abort(404);
        }

        $this->updateVisitCount($store, $request);

        $banners = $this->getActiveBanners($store);

        return view('frontStore', ['page' => $store, 'banners' => $banners]);
    }

    /**
     * Get active banners for the store, falling back to global banners.
     */
    private function getActiveBanners(Store $store)
    {
        $storeBanners = StoreBanner::where('store_id', $store->id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        if ($storeBanners->isNotEmpty()) {
            return $storeBanners;
        }

        return StoreBanner::whereNull('store_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    /**
     * Increment visit counts based on source (QR or Direct)
     */
    private function updateVisitCount(Store $store, Request $request): void
    {
        if ($request->has('qrscan')) {
            $store->increment('qr_visited');
            // We decrease 'visited' because it might have been incremented by a global counter or we want to balance it
            // Assuming current logic wants to track separately
            $store->decrement('visited');
        } else {
            $store->increment('visited');
        }
    }
}
