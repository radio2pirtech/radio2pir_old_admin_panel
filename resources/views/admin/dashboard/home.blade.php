@extends('admin.layouts.master')

@section('title', 'Dashboard | Radio 2 PI R Admin')
@section('page_title', 'Dashboard Overview')

@php
    $baseStoreUrl = config('app.env') === 'server' ? 'https://live.radio2pir.com' : url('/');
    $baseStoreUrl = rtrim($baseStoreUrl, '/');
@endphp

@section('content')
<div id="kt_app_content" class="app-content flex-column-fluid">
    <div id="kt_app_content_container" class="app-container container-fluid">
        <!-- KPI Cards -->
        <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-6 mb-6">
            <div class="col">
                <div class="card card-flush h-100 shadow-sm border-start border-primary border-4">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted fs-7 fw-semibold text-uppercase">Total Stores</div>
                            <div class="fs-2hx fw-bold text-dark mt-1">{{ number_format($totalStores) }}</div>
                            <div class="text-muted fs-8 mt-1">{{ $radioEnabledStores }} with 2nd link active</div>
                        </div>
                        <div class="symbol symbol-50px bg-light-primary rounded d-flex align-items-center justify-content-center">
                            <i class="bi bi-shop fs-2 text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card card-flush h-100 shadow-sm border-start border-success border-4">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted fs-7 fw-semibold text-uppercase">Total Visits</div>
                            <div class="fs-2hx fw-bold text-dark mt-1">{{ number_format($totalVisits) }}</div>
                            <div class="text-muted fs-8 mt-1">Direct store page opens</div>
                        </div>
                        <div class="symbol symbol-50px bg-light-success rounded d-flex align-items-center justify-content-center">
                            <i class="bi bi-bar-chart-line-fill fs-2 text-success"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card card-flush h-100 shadow-sm border-start border-info border-4">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted fs-7 fw-semibold text-uppercase">QR Scans</div>
                            <div class="fs-2hx fw-bold text-dark mt-1">{{ number_format($totalQrScans) }}</div>
                            <div class="text-muted fs-8 mt-1">Across all store QR codes</div>
                        </div>
                        <div class="symbol symbol-50px bg-light-info rounded d-flex align-items-center justify-content-center">
                            <i class="bi bi-qr-code-scan fs-2 text-info"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card card-flush h-100 shadow-sm border-start border-warning border-4">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted fs-7 fw-semibold text-uppercase">Active Banners</div>
                            <div class="fs-2hx fw-bold text-dark mt-1">{{ number_format($activeBanners) }}</div>
                            <div class="text-muted fs-8 mt-1">{{ $totalUsers }} admin users</div>
                        </div>
                        <div class="symbol symbol-50px bg-light-warning rounded d-flex align-items-center justify-content-center">
                            <i class="bi bi-images fs-2 text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions + Recent Stores -->
        <div class="row g-6">
            <div class="col-lg-4">
                <div class="card card-flush shadow-sm h-100">
                    <div class="card-header pt-6">
                        <h3 class="card-title fw-bold">Quick Actions</h3>
                    </div>
                    <div class="card-body d-flex flex-column gap-3 pt-2">
                        <a href="{{ route('admin.store.add') }}" class="btn btn-primary d-flex align-items-center justify-content-between py-4 px-5">
                            <span><i class="bi bi-plus-circle me-2"></i> Create New Store</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                        <a href="{{ route('admin.store') }}" class="btn btn-light-primary d-flex align-items-center justify-content-between py-4 px-5">
                            <span><i class="bi bi-shop me-2"></i> Manage All Stores</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                        <a href="{{ route('admin.banner.add') }}" class="btn btn-light-info d-flex align-items-center justify-content-between py-4 px-5">
                            <span><i class="bi bi-image me-2"></i> Upload Home Banner</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                        @if(optional(auth()->user()->permission()->first())->user)
                        <a href="{{ route('admin.user') }}" class="btn btn-light-warning d-flex align-items-center justify-content-between py-4 px-5">
                            <span><i class="bi bi-people me-2"></i> Manage Admin Users</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card card-flush shadow-sm h-100">
                    <div class="card-header pt-6">
                        <h3 class="card-title fw-bold">Recent Stores</h3>
                        <div class="card-toolbar">
                            <a href="{{ route('admin.store') }}" class="btn btn-sm btn-light-primary">View All</a>
                        </div>
                    </div>
                    <div class="card-body pt-2">
                        <div class="table-responsive">
                            <table class="table table-row-dashed align-middle gs-0 gy-3 my-0">
                                <thead>
                                    <tr class="fs-7 fw-bold text-gray-500 text-uppercase border-bottom">
                                        <th>Store</th>
                                        <th>Public URL</th>
                                        <th>Traffic</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentStores as $store)
                                        @php $publicUrl = $baseStoreUrl . '/' . $store->store_slug; @endphp
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="symbol symbol-40px border rounded p-1 bg-light">
                                                        <img src="{{ $store->logo_with_url }}" alt="{{ $store->store_name }}" style="object-fit: contain;">
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold text-dark">{{ $store->store_name }}</div>
                                                        <span class="text-muted fs-8">/{{ $store->store_slug }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <a href="{{ $publicUrl }}" target="_blank" class="text-primary fs-7">{{ $publicUrl }}</a>
                                            </td>
                                            <td>
                                                <span class="badge badge-light-primary me-1">{{ (int) $store->visited }} visits</span>
                                                <span class="badge badge-light-info">{{ (int) $store->qr_visited }} QR</span>
                                            </td>
                                            <td class="text-end">
                                                <a href="{{ route('admin.store.edit', $store->id) }}" class="btn btn-sm btn-light-warning">Edit</a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-6">No stores found yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
