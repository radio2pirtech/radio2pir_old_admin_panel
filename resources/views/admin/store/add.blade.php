@extends('admin.layouts.master')

@section('title', 'Add Store | Radio 2 PI R Admin')
@section('page_title', 'Create Store')
@section('breadcrumbs')
    <li class="breadcrumb-item text-muted"><a href="{{ route('admin.home') }}" class="text-muted text-hover-primary">Dashboard</a></li>
    <li class="breadcrumb-item"><span class="bullet bg-gray-400 w-5px h-2px"></span></li>
    <li class="breadcrumb-item text-muted"><a href="{{ route('admin.store') }}" class="text-muted text-hover-primary">Stores</a></li>
    <li class="breadcrumb-item"><span class="bullet bg-gray-400 w-5px h-2px"></span></li>
    <li class="breadcrumb-item text-dark">Create</li>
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

        <form action="{{ route('admin.store.insert') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-6">
                <div class="col-lg-8">
                    <div class="card card-flush shadow-sm">
                        <div class="card-header pt-6">
                            <div class="card-title flex-column">
                                <h2 class="fw-bold mb-1">Store Details</h2>
                                <span class="text-muted fs-7">Enter the store name — its URL slug and page folder are generated automatically.</span>
                            </div>
                            <div class="card-toolbar">
                                <a class="btn btn-light-primary btn-sm" href="{{ route('admin.store') }}">
                                    <i class="bi bi-arrow-left me-1"></i> Back to Stores
                                </a>
                            </div>
                        </div>

                        <div class="card-body pt-4">
                            <div class="mb-6">
                                <label class="form-label required fw-semibold">Store Name</label>
                                <input type="text" id="store_name_input" class="form-control form-control-solid @error('store_name') is-invalid @enderror" name="store_name" placeholder="e.g. Redfit" value="{{ old('store_name') }}" required>
                            </div>

                            <div class="mb-6 p-4 rounded bg-light border">
                                <label class="form-label fw-semibold mb-2">Generated Store URL</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white text-muted fs-7">{{ $baseStoreUrl }}/</span>
                                    <input type="text" id="store_slug_input" name="store_slug" class="form-control bg-light text-muted @error('store_slug') is-invalid @enderror" value="{{ old('store_slug') }}" placeholder="auto-generated-from-name" readonly>
                                    <button type="button" id="copy_store_url_btn" class="btn btn-light-primary">
                                        <i class="bi bi-clipboard me-1"></i> Copy URL
                                    </button>
                                </div>
                                <div class="form-text mt-2">
                                    Live URL: <code id="live_url_preview">{{ $baseStoreUrl }}/{{ old('store_slug', 'your-store-slug') }}</code>
                                </div>
                            </div>

                            <div class="mb-6">
                                <label class="form-label required fw-semibold">First Link (Primary Music URL)</label>
                                <input type="url" class="form-control form-control-solid @error('store_music_url') is-invalid @enderror" name="store_music_url" placeholder="https://play.radioking.io/..." value="{{ old('store_music_url') }}" required>
                                <div class="form-text">Primary audio stream played when visitors open the store player.</div>
                            </div>

                            <div class="separator my-6"></div>

                            <div class="mb-4">
                                <div class="form-check form-switch form-check-custom form-check-solid">
                                    <input class="form-check-input" type="checkbox" id="is_radio_enabled" name="is_radio_enabled" value="1" {{ old('is_radio_enabled') ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="is_radio_enabled">
                                        Enable Second Link (Secondary Radio)
                                    </label>
                                </div>
                                <div class="form-text">Disabled by default. Enable only if this store needs a second radio stream button.</div>
                            </div>

                            <div id="radio_url_group" class="mb-6 {{ old('is_radio_enabled') ? '' : 'd-none' }}">
                                <label class="form-label required fw-semibold">Second Link (Secondary Radio URL)</label>
                                <input type="url" class="form-control form-control-solid @error('radio_url') is-invalid @enderror" id="radio_url_input" name="radio_url" placeholder="https://play.radioking.io/..." value="{{ old('radio_url') }}">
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
                                <label class="form-label required fw-semibold">Store Logo</label>
                                <div class="border rounded p-4 text-center bg-light mb-3">
                                    <img id="logo_preview" src="{{ asset('images/2pir_logo.png') }}" alt="Logo Preview" style="max-height: 90px; object-fit: contain;">
                                </div>
                                <input type="file" id="logo_input" class="form-control @error('logo') is-invalid @enderror" name="logo" accept="image/*" required>
                                <div class="form-text">PNG, JPG, SVG, or WEBP (max 1 MB).</div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold">Store Banners (Multiple Supported)</label>
                                <div id="banner_preview_grid" class="row g-2 border rounded p-3 bg-light mb-3">
                                    <div class="col-12 text-center">
                                        <img src="{{ asset('images/store_images/radio_image7.webp') }}" alt="Banner Preview" class="w-100 rounded" style="max-height: 140px; object-fit: cover;">
                                    </div>
                                </div>
                                <input type="file" id="banner_input" class="form-control @error('banner_images') is-invalid @enderror @error('banner_images.*') is-invalid @enderror" name="banner_images[]" accept="image/*" multiple>
                                <div class="form-text">Select one or more banner images (max 2 MB each).</div>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-3">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-check2-circle me-2"></i> Create Store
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
    const nameInput = document.getElementById('store_name_input');
    const slugInput = document.getElementById('store_slug_input');
    const urlPreview = document.getElementById('live_url_preview');
    const copyBtn = document.getElementById('copy_store_url_btn');
    const toggle = document.getElementById('is_radio_enabled');
    const radioGroup = document.getElementById('radio_url_group');
    const radioInput = document.getElementById('radio_url_input');
    const logoInput = document.getElementById('logo_input');
    const logoPreview = document.getElementById('logo_preview');
    const bannerInput = document.getElementById('banner_input');
    const bannerPreviewGrid = document.getElementById('banner_preview_grid');

    let slugManuallyEdited = {{ old('store_slug') ? 'true' : 'false' }};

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
        const slug = slugInput.value.trim() || 'your-store-slug';
        urlPreview.textContent = `${baseUrl}/${slug}`;
    }

    nameInput.addEventListener('input', function () {
        if (!slugManuallyEdited) {
            slugInput.value = slugify(nameInput.value);
            updateUrlPreview();
        }
    });

    slugInput.addEventListener('input', function () {
        slugInput.value = slugify(slugInput.value);
        slugManuallyEdited = slugInput.value.trim().length > 0;
        updateUrlPreview();
    });

    copyBtn.addEventListener('click', function () {
        const text = urlPreview.textContent;
        navigator.clipboard.writeText(text).then(function () {
            const orig = copyBtn.innerHTML;
            copyBtn.innerHTML = '<i class="bi bi-check2 me-1"></i> Copied!';
            setTimeout(() => copyBtn.innerHTML = orig, 1500);
        });
    });

    function syncRadioInput() {
        const enabled = toggle.checked;
        radioGroup.classList.toggle('d-none', !enabled);
        radioInput.required = enabled;
        if (!enabled) {
            radioInput.value = '';
        }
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
        if (!files.length) return;
        bannerPreviewGrid.innerHTML = '';
        files.forEach(function (file) {
            const col = document.createElement('div');
            col.className = files.length === 1 ? 'col-12' : 'col-6';
            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.className = 'w-100 rounded border';
            img.style.height = files.length === 1 ? '140px' : '90px';
            img.style.objectFit = 'cover';
            col.appendChild(img);
            bannerPreviewGrid.appendChild(col);
        });
    });

    if (nameInput.value && !slugInput.value) {
        slugInput.value = slugify(nameInput.value);
    }
    updateUrlPreview();
});
</script>
@endsection
