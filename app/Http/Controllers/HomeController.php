<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\StoreBanner;
use App\Models\User;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $totalStores = Store::count();
        $radioEnabledStores = Store::where('is_radio_enabled', true)->count();
        $activeBanners = StoreBanner::where('is_active', true)->count();
        $totalVisits = (int) Store::sum('visited');
        $totalQrScans = (int) Store::sum('qr_visited');
        $totalUsers = User::count();
        $recentStores = Store::latest()->take(6)->get();

        return view('admin.dashboard.home', [
            'page_name' => 'index',
            'totalStores' => $totalStores,
            'radioEnabledStores' => $radioEnabledStores,
            'activeBanners' => $activeBanners,
            'totalVisits' => $totalVisits,
            'totalQrScans' => $totalQrScans,
            'totalUsers' => $totalUsers,
            'recentStores' => $recentStores,
        ]);
    }
}
