@extends('admin.layouts.master')

@section('title', 'Add Banner | Radio 2 PI R Admin')
@section('page_title', 'Add Home Banners')
@section('breadcrumbs')
	<li class="breadcrumb-item text-muted"><a href="{{ route('admin.home') }}" class="text-muted text-hover-primary">Dashboard</a></li>
	<li class="breadcrumb-item"><span class="bullet bg-gray-400 w-5px h-2px"></span></li>
	<li class="breadcrumb-item text-muted"><a href="{{ route('admin.banner') }}" class="text-muted text-hover-primary">Banners</a></li>
	<li class="breadcrumb-item"><span class="bullet bg-gray-400 w-5px h-2px"></span></li>
	<li class="breadcrumb-item text-dark">Add</li>
@endsection

@section('content')
<div id="kt_app_content" class="app-content flex-column-fluid">
	<div id="kt_app_content_container" class="app-container container-fluid">
		@include('admin.layouts.flash_message')

		@if($errors->any())
			<div class="alert alert-danger p-5 mb-5">
				<ul class="mb-0 ps-3">
					@foreach($errors->all() as $error)
						<li>{{ $error }}</li>
					@endforeach
				</ul>
			</div>
		@endif

		<form action="{{ route('admin.banner.insert') }}" method="POST" enctype="multipart/form-data">
			@csrf
			<div class="card card-flush shadow-sm mb-6">
				<div class="card-header py-5 flex-wrap gap-3">
					<div class="card-title flex-column">
						<h2 class="fw-bold mb-1">Upload Banners</h2>
						<span class="text-muted fs-7">Use <strong>+ Add Banner</strong> to add multiple banner sections, or <strong>-</strong> to remove one.</span>
					</div>
					<div class="card-toolbar d-flex gap-2">
						<button type="button" id="add_banner_row_top" class="btn btn-light-primary btn-sm">
							<i class="bi bi-plus-lg me-1"></i> Add Banner
						</button>
						<a class="btn btn-light btn-sm" href="{{ route('admin.banner', $selectedStoreId ? ['store_id' => $selectedStoreId] : []) }}">
							<i class="bi bi-arrow-left me-1"></i> Back to Banners
						</a>
					</div>
				</div>
				<div class="card-body pt-4">
					<div class="mb-2">
						<label class="form-label fw-semibold">Store (Leave blank for Global / Default)</label>
						<select name="store_id" class="form-select form-select-solid">
							<option value="">Global / Default (All Stores Fallback)</option>
							@foreach($stores as $store)
								<option value="{{ $store->id }}" {{ (string) old('store_id', $selectedStoreId) === (string) $store->id ? 'selected' : '' }}>
									{{ $store->store_name }}
								</option>
							@endforeach
						</select>
					</div>
				</div>
			</div>

			<div id="banner_repeater_container" class="d-flex flex-column gap-5 mb-6">
				<div class="card card-flush shadow-sm border banner-repeater-item" data-index="0">
					<div class="card-header py-4 bg-light">
						<div class="card-title">
							<span class="badge badge-light-primary me-2 banner-number-badge">Banner #1</span>
							<span class="fw-bold text-dark fs-6">Banner Details</span>
						</div>
						<div class="card-toolbar">
							<button type="button" class="btn btn-sm btn-light-danger remove-banner-row d-none" title="Remove this banner">
								<i class="bi bi-dash-lg me-1"></i> Remove
							</button>
						</div>
					</div>
					<div class="card-body pt-5">
						<div class="row g-6">
							<div class="col-md-8">
								<div class="mb-4">
									<label class="form-label fw-semibold">Title (Optional)</label>
									<input type="text" class="form-control form-control-solid" name="banners[0][title]" placeholder="e.g. Radio 2 PI R" value="{{ old('banners.0.title') }}">
								</div>
								<div class="mb-4">
									<label class="form-label fw-semibold">Subtitle (Optional)</label>
									<input type="text" class="form-control form-control-solid" name="banners[0][subtitle]" placeholder="e.g. Listen with the ears & understand with the heart" value="{{ old('banners.0.subtitle') }}">
								</div>
								<div class="row">
									<div class="col-md-6 mb-4">
										<label class="form-label fw-semibold">Button Text (Optional)</label>
										<input type="text" class="form-control form-control-solid" name="banners[0][button_text]" placeholder="e.g. Advertise with us" value="{{ old('banners.0.button_text') }}">
									</div>
									<div class="col-md-6 mb-4">
										<label class="form-label fw-semibold">Button Link (Optional)</label>
										<input type="url" class="form-control form-control-solid" name="banners[0][button_link]" placeholder="https://..." value="{{ old('banners.0.button_link') }}">
									</div>
								</div>
								<div class="row align-items-center">
									<div class="col-md-6 mb-2">
										<label class="form-label fw-semibold">Sort Order</label>
										<input type="number" class="form-control form-control-solid banner-sort-input" name="banners[0][sort_order]" min="0" value="{{ old('banners.0.sort_order', 0) }}">
									</div>
									<div class="col-md-6 mb-2 pt-4">
										<div class="form-check form-switch form-check-custom form-check-solid">
											<input class="form-check-input" type="checkbox" id="is_active_0" name="banners[0][is_active]" value="1" {{ old('banners.0.is_active', true) ? 'checked' : '' }}>
											<label class="form-check-label fw-semibold" for="is_active_0">Active</label>
										</div>
									</div>
								</div>
							</div>
							<div class="col-md-4">
								<label class="form-label required fw-semibold">Banner Image</label>
								<div class="border rounded p-3 bg-light text-center mb-3">
									<img class="banner-preview-img w-100 rounded" src="{{ asset('images/store_images/radio_image7.webp') }}" alt="Banner Preview" style="height: 165px; object-fit: cover;">
								</div>
								<input type="file" class="form-control banner-file-input" name="banners[0][image]" accept="image/*" required>
								<div class="form-text">Max 2MB (jpeg, png, jpg, gif, webp).</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
				<button type="button" id="add_banner_row_bottom" class="btn btn-light-primary">
					<i class="bi bi-plus-lg me-1"></i> Add Another Banner
				</button>
				<div class="d-flex gap-3">
					<a href="{{ route('admin.banner', $selectedStoreId ? ['store_id' => $selectedStoreId] : []) }}" class="btn btn-light">Cancel</a>
					<button type="submit" class="btn btn-primary btn-lg">
						<i class="bi bi-check2-circle me-1"></i> Save Banner(s)
					</button>
				</div>
			</div>
		</form>
	</div>
</div>

<template id="banner_row_template">
	<div class="card card-flush shadow-sm border banner-repeater-item" data-index="__INDEX__">
		<div class="card-header py-4 bg-light">
			<div class="card-title">
				<span class="badge badge-light-primary me-2 banner-number-badge">Banner #__NUM__</span>
				<span class="fw-bold text-dark fs-6">Banner Details</span>
			</div>
			<div class="card-toolbar">
				<button type="button" class="btn btn-sm btn-light-danger remove-banner-row" title="Remove this banner">
					<i class="bi bi-dash-lg me-1"></i> Remove
				</button>
			</div>
		</div>
		<div class="card-body pt-5">
			<div class="row g-6">
				<div class="col-md-8">
					<div class="mb-4">
						<label class="form-label fw-semibold">Title (Optional)</label>
						<input type="text" class="form-control form-control-solid" name="banners[__INDEX__][title]" placeholder="e.g. Radio 2 PI R">
					</div>
					<div class="mb-4">
						<label class="form-label fw-semibold">Subtitle (Optional)</label>
						<input type="text" class="form-control form-control-solid" name="banners[__INDEX__][subtitle]" placeholder="e.g. Listen with the ears & understand with the heart">
					</div>
					<div class="row">
						<div class="col-md-6 mb-4">
							<label class="form-label fw-semibold">Button Text (Optional)</label>
							<input type="text" class="form-control form-control-solid" name="banners[__INDEX__][button_text]" placeholder="e.g. Advertise with us">
						</div>
						<div class="col-md-6 mb-4">
							<label class="form-label fw-semibold">Button Link (Optional)</label>
							<input type="url" class="form-control form-control-solid" name="banners[__INDEX__][button_link]" placeholder="https://...">
						</div>
					</div>
					<div class="row align-items-center">
						<div class="col-md-6 mb-2">
							<label class="form-label fw-semibold">Sort Order</label>
							<input type="number" class="form-control form-control-solid banner-sort-input" name="banners[__INDEX__][sort_order]" min="0" value="__SORT__">
						</div>
						<div class="col-md-6 mb-2 pt-4">
							<div class="form-check form-switch form-check-custom form-check-solid">
								<input class="form-check-input" type="checkbox" id="is_active___INDEX__" name="banners[__INDEX__][is_active]" value="1" checked>
								<label class="form-check-label fw-semibold" for="is_active___INDEX__">Active</label>
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-4">
					<label class="form-label required fw-semibold">Banner Image</label>
					<div class="border rounded p-3 bg-light text-center mb-3">
						<img class="banner-preview-img w-100 rounded" src="{{ asset('images/store_images/radio_image7.webp') }}" alt="Banner Preview" style="height: 165px; object-fit: cover;">
					</div>
					<input type="file" class="form-control banner-file-input" name="banners[__INDEX__][image]" accept="image/*" required>
					<div class="form-text">Max 2MB (jpeg, png, jpg, gif, webp).</div>
				</div>
			</div>
		</div>
	</div>
</template>
@endsection

@section('footer_script')
<script>
document.addEventListener('DOMContentLoaded', function () {
	const container = document.getElementById('banner_repeater_container');
	const template = document.getElementById('banner_row_template');
	const addTopBtn = document.getElementById('add_banner_row_top');
	const addBottomBtn = document.getElementById('add_banner_row_bottom');
	let nextIndex = 1;

	function syncRowState() {
		const items = container.querySelectorAll('.banner-repeater-item');
		items.forEach(function (item, idx) {
			const badge = item.querySelector('.banner-number-badge');
			if (badge) badge.textContent = `Banner #${idx + 1}`;
			const removeBtn = item.querySelector('.remove-banner-row');
			if (removeBtn) {
				removeBtn.classList.toggle('d-none', items.length <= 1);
			}
		});
	}

	function bindRowEvents(row) {
		const fileInput = row.querySelector('.banner-file-input');
		const previewImg = row.querySelector('.banner-preview-img');
		const removeBtn = row.querySelector('.remove-banner-row');

		if (fileInput && previewImg) {
			fileInput.addEventListener('change', function (e) {
				const file = e.target.files[0];
				if (file) {
					previewImg.src = URL.createObjectURL(file);
				}
			});
		}

		if (removeBtn) {
			removeBtn.addEventListener('click', function () {
				if (container.querySelectorAll('.banner-repeater-item').length > 1) {
					row.remove();
					syncRowState();
				}
			});
		}
	}

	function addBannerRow() {
		const currentCount = container.querySelectorAll('.banner-repeater-item').length;
		const html = template.innerHTML
			.replace(/__INDEX__/g, nextIndex)
			.replace(/__NUM__/g, currentCount + 1)
			.replace(/__SORT__/g, currentCount);

		const wrapper = document.createElement('div');
		wrapper.innerHTML = html.trim();
		const newRow = wrapper.firstElementChild;
		container.appendChild(newRow);
		bindRowEvents(newRow);
		syncRowState();
		nextIndex++;
	}

	container.querySelectorAll('.banner-repeater-item').forEach(bindRowEvents);
	syncRowState();

	addTopBtn?.addEventListener('click', addBannerRow);
	addBottomBtn?.addEventListener('click', addBannerRow);
});
</script>
@endsection
