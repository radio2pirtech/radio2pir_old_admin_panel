@extends('admin.layouts.master')

@section('title', 'Edit Store | Radio 2 PI R Admin')
@section('page_title', 'Edit Store')
@section('breadcrumbs')
    <li class="breadcrumb-item text-muted"><a href="{{ route('admin.home') }}" class="text-muted text-hover-primary">Dashboard</a></li>
    <li class="breadcrumb-item"><span class="bullet bg-gray-400 w-5px h-2px"></span></li>
    <li class="breadcrumb-item text-muted"><a href="{{ route('admin.store') }}" class="text-muted text-hover-primary">Stores</a></li>
    <li class="breadcrumb-item"><span class="bullet bg-gray-400 w-5px h-2px"></span></li>
    <li class="breadcrumb-item text-dark">{{ $stores->store_name }}</li>
@endsection

@php
    $baseStoreUrl = config('app.env') === 'server' ? 'https://live.radio2pir.com' : url('/');
    $baseStoreUrl = rtrim($baseStoreUrl, '/');
@endphp

@section('content')
<div id="kt_app_content" class="app-content flex-column-fluid">
    <div id="kt_app_content_container" class="app-container container-fluid">
        @include('admin.layouts.flash_message')

        @if($errors->any())
            <div class="alert alert-danger d-flex align-items-start p-5 mb-5">
                <i class="bi bi-exclamation-triangle-fill fs-2 text-danger me-4 mt-1"></i>
                <div>
                    <h5 class="mb-1 text-danger">Please fix the following errors</h5>
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form action="{{ route('admin.store.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="store_id" value="{{ $stores->id }}">
            <div class="row g-6">
                <div class="col-lg-8">
                    <div class="card card-flush shadow-sm">
                        <div class="card-header pt-6">
                            <div class="card-title flex-column">
                                <h2 class="fw-bold mb-1">Update Store</h2>
                                <span class="text-muted fs-7">Modify store links, branding, or banner settings.</span>
                            </div>
                            <div class="card-toolbar d-flex gap-2">
                                <a class="btn btn-light-info btn-sm" href="{{ route('admin.banner', ['store_id' => $stores->id]) }}">
                                    <i class="bi bi-images me-1"></i> Manage All Banners
                                </a>
                                <a class="btn btn-light-primary btn-sm" href="{{ route('admin.store') }}">
                                    <i class="bi bi-arrow-left me-1"></i> Back to Stores
                                </a>
                            </div>
                        </div>

                        <div class="card-body pt-4">
                            <div class="mb-6">
                                <label class="form-label required fw-semibold">Store Name</label>
                                <input type="text" id="store_name_input" class="form-control form-control-solid @error('store_name') is-invalid @enderror" name="store_name" placeholder="Store Name" value="{{ old('store_name', $stores->store_name) }}" required>
                            </div>

                            <div class="mb-6 p-4 rounded bg-light border">
                                <label class="form-label fw-semibold mb-2">Generated Store URL</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white text-muted fs-7">{{ $baseStoreUrl }}/</span>
                                    <input type="text" id="store_slug_input" name="store_slug" class="form-control bg-light text-muted @error('store_slug') is-invalid @enderror" value="{{ old('store_slug', $stores->store_slug) }}" readonly>
                                    <button type="button" id="copy_store_url_btn" class="btn btn-light-primary">
                                        <i class="bi bi-clipboard me-1"></i> Copy URL
                                    </button>
                                </div>
                                <div class="mt-2">
                                    <span class="form-text m-0">
                                        Live URL: <a id="live_url_link" href="{{ $baseStoreUrl }}/{{ old('store_slug', $stores->store_slug) }}" target="_blank"><code id="live_url_preview">{{ $baseStoreUrl }}/{{ old('store_slug', $stores->store_slug) }}</code></a>
                                    </span>
                                </div>
                            </div>

                            <div class="mb-6">
                                <label class="form-label required fw-semibold">First Link (Primary Music URL)</label>
                                <input type="url" class="form-control form-control-solid @error('store_music_url') is-invalid @enderror" name="store_music_url" placeholder="https://play.radioking.io/..." value="{{ old('store_music_url', $stores->music_url) }}" required>
                            </div>

                            <div class="separator my-6"></div>

                            <div class="mb-4">
                                <div class="form-check form-switch form-check-custom form-check-solid">
                                    <input class="form-check-input" type="checkbox" id="is_radio_enabled" name="is_radio_enabled" value="1" {{ old('is_radio_enabled', $stores->is_radio_enabled) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="is_radio_enabled">
                                        Enable Second Link (Secondary Radio)
                                    </label>
                                </div>
                                <div class="form-text">When disabled, the second link is hidden from both this form and the public store page.</div>
                            </div>

                            <div id="radio_url_group" class="mb-6 {{ old('is_radio_enabled', $stores->is_radio_enabled) ? '' : 'd-none' }}">
                                <label class="form-label required fw-semibold">Second Link (Secondary Radio URL)</label>
                                <input type="url" class="form-control form-control-solid @error('radio_url') is-invalid @enderror" id="radio_url_input" name="radio_url" placeholder="https://play.radioking.io/..." value="{{ old('radio_url', $stores->radio_url) }}">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card card-flush shadow-sm mb-6">
                        <div class="card-header pt-6">
                            <h3 class="card-title fw-bold">Store Branding</h3>
                        </div>
                        <div class="card-body pt-2">
                            <div class="mb-6">
                                <label class="form-label fw-semibold">Store Logo</label>
                                <div class="border rounded p-4 text-center bg-light mb-3">
                                    <img id="logo_preview" src="{{ $stores->logo_with_url }}" alt="Logo Preview" style="max-height: 90px; object-fit: contain;">
                                </div>
                                <input type="file" id="logo_input" class="form-control @error('logo') is-invalid @enderror" name="logo" accept="image/*">
                                <div class="form-text">Leave blank to keep the current logo.</div>
                            </div>

                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-label fw-semibold mb-0">Store Banners ({{ $storeBanners->count() }})</label>
                                    <a href="{{ route('admin.banner', ['store_id' => $stores->id]) }}" class="fs-8 fw-semibold text-primary">Manage All</a>
                                </div>

                                @if($storeBanners->isNotEmpty())
                                    <div class="row g-2 mb-3">
                                        @foreach($storeBanners as $banner)
                                            <div class="col-6">
                                                <div class="border rounded p-1 bg-light position-relative">
                                                    <img src="{{ $banner->image_with_url }}" alt="Banner" class="w-100 rounded" style="height: 80px; object-fit: cover;">
                                                    <div class="d-flex justify-content-between align-items-center mt-1 px-1">
                                                        <span class="badge {{ $banner->is_active ? 'badge-light-success' : 'badge-light-danger' }} fs-9">
                                                            {{ $banner->is_active ? 'Active' : 'Off' }}
                                                        </span>
                                                        <a href="{{ route('admin.banner.delete', $banner->id) }}" class="text-danger fs-8" onclick="return confirm('Delete this banner?')" title="Delete Banner">
                                                            <i class="bi bi-trash"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                                <div id="banner_preview_grid" class="row g-2 border rounded p-3 bg-light mb-3 d-none"></div>
                                <input type="file" id="banner_input" class="form-control @error('banner_images') is-invalid @enderror @error('banner_images.*') is-invalid @enderror" name="banner_images[]" accept="image/*" multiple>
                                <div class="form-text">Select one or more new banners to add to this store (max 2 MB each).</div>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-3">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-save me-2"></i> Update Store
                        </button>
                        <a href="{{ route('admin.store') }}" class="btn btn-light">Cancel</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('footer_script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const baseUrl = @json($baseStoreUrl);
    const slugInput = document.getElementById('store_slug_input');
    const urlPreview = document.getElementById('live_url_preview');
    const urlLink = document.getElementById('live_url_link');
    const copyBtn = document.getElementById('copy_store_url_btn');
    const toggle = document.getElementById('is_radio_enabled');
    const radioGroup = document.getElementById('radio_url_group');
    const radioInput = document.getElementById('radio_url_input');
    const logoInput = document.getElementById('logo_input');
    const logoPreview = document.getElementById('logo_preview');
    const bannerInput = document.getElementById('banner_input');
    const bannerPreviewGrid = document.getElementById('banner_preview_grid');

    function slugify(text) {
        return text
            .toString()
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s_-]/g, '')
            .replace(/[\s]+/g, '-')
            .replace(/-+/g, '-');
    }

    function updateUrlPreview() {
        const slug = slugInput.value.trim() || 'store';
        const full = `${baseUrl}/${slug}`;
        urlPreview.textContent = full;
        urlLink.href = full;
    }

    slugInput.addEventListener('input', function () {
        slugInput.value = slugify(slugInput.value);
        updateUrlPreview();
    });

    copyBtn.addEventListener('click', function () {
        navigator.clipboard.writeText(urlPreview.textContent).then(function () {
            const orig = copyBtn.innerHTML;
            copyBtn.innerHTML = '<i class="bi bi-check2 me-1"></i> Copied!';
            setTimeout(() => copyBtn.innerHTML = orig, 1500);
        });
    });

    function syncRadioInput() {
        const enabled = toggle.checked;
        radioGroup.classList.toggle('d-none', !enabled);
        radioInput.required = enabled;
    }
    toggle.addEventListener('change', syncRadioInput);
    syncRadioInput();

    logoInput.addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (file) {
            logoPreview.src = URL.createObjectURL(file);
        }
    });

    bannerInput.addEventListener('change', function (e) {
        const files = Array.from(e.target.files || []);
        bannerPreviewGrid.innerHTML = '';
        bannerPreviewGrid.classList.toggle('d-none', files.length === 0);
        files.forEach(function (file) {
            const col = document.createElement('div');
            col.className = files.length === 1 ? 'col-12' : 'col-6';
            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.className = 'w-100 rounded border';
            img.style.height = files.length === 1 ? '120px' : '85px';
            img.style.objectFit = 'cover';
            col.appendChild(img);
            bannerPreviewGrid.appendChild(col);
        });
    });
});
</script>
@endsection
