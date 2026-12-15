@extends('admin.layouts.master')

@section('title', 'Edit Banner | Radio 2 PI R Admin')
@section('page_title', 'Edit Home Banner')
@section('breadcrumbs')
	<li class="breadcrumb-item text-muted"><a href="{{ route('admin.home') }}" class="text-muted text-hover-primary">Dashboard</a></li>
	<li class="breadcrumb-item"><span class="bullet bg-gray-400 w-5px h-2px"></span></li>
	<li class="breadcrumb-item text-muted"><a href="{{ route('admin.banner') }}" class="text-muted text-hover-primary">Banners</a></li>
	<li class="breadcrumb-item"><span class="bullet bg-gray-400 w-5px h-2px"></span></li>
	<li class="breadcrumb-item text-dark">Edit</li>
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

		<div class="card card-flush shadow-sm">
			<div class="card-header pt-6">
				<h2 class="card-title fw-bold">Update Banner</h2>
				<div class="card-toolbar">
					<a class="btn btn-light-primary btn-sm" href="{{ route('admin.banner') }}">
						<i class="bi bi-arrow-left me-1"></i> Back to Banners
					</a>
				</div>
			</div>
			<div class="card-body pt-4">
				<form action="{{ route('admin.banner.update') }}" method="POST" enctype="multipart/form-data">
					@csrf
					<input type="hidden" name="banner_id" value="{{ $banner->id }}">
					<div class="row g-6">
						<div class="col-md-8">
							<div class="mb-5">
								<label class="form-label fw-semibold">Store (Leave blank for Global / Default)</label>
								<select name="store_id" class="form-select form-select-solid">
									<option value="">Global / Default (All Stores Fallback)</option>
									@foreach($stores as $store)
										<option value="{{ $store->id }}" {{ (string) old('store_id', $banner->store_id) === (string) $store->id ? 'selected' : '' }}>
											{{ $store->store_name }}
										</option>
									@endforeach
								</select>
							</div>
							<div class="mb-5">
								<label class="form-label fw-semibold">Title (Optional)</label>
								<input type="text" class="form-control form-control-solid" name="title" placeholder="e.g. Radio 2 PI R" value="{{ old('title', $banner->title) }}">
							</div>
							<div class="mb-5">
								<label class="form-label fw-semibold">Subtitle (Optional)</label>
								<input type="text" class="form-control form-control-solid" name="subtitle" placeholder="e.g. Listen with the ears & understand with the heart" value="{{ old('subtitle', $banner->subtitle) }}">
							</div>
							<div class="row">
								<div class="col-md-6 mb-5">
									<label class="form-label fw-semibold">Button Text (Optional)</label>
									<input type="text" class="form-control form-control-solid" name="button_text" placeholder="e.g. Advertise with us" value="{{ old('button_text', $banner->button_text) }}">
								</div>
								<div class="col-md-6 mb-5">
									<label class="form-label fw-semibold">Button Link (Optional)</label>
									<input type="url" class="form-control form-control-solid" name="button_link" placeholder="https://..." value="{{ old('button_link', $banner->button_link) }}">
								</div>
							</div>
							<div class="row align-items-center">
								<div class="col-md-6 mb-5">
									<label class="form-label fw-semibold">Sort Order</label>
									<input type="number" class="form-control form-control-solid" name="sort_order" min="0" value="{{ old('sort_order', $banner->sort_order) }}">
								</div>
								<div class="col-md-6 mb-5 pt-4">
									<div class="form-check form-switch form-check-custom form-check-solid">
										<input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $banner->is_active) ? 'checked' : '' }}>
										<label class="form-check-label fw-semibold" for="is_active">Active</label>
									</div>
								</div>
							</div>
						</div>
						<div class="col-md-4">
							<label class="form-label fw-semibold">Banner Image (Leave blank to keep current)</label>
							<div class="border rounded p-3 bg-light text-center mb-3">
								<img id="banner_preview" src="{{ $banner->image_with_url }}" alt="Current Banner" class="w-100 rounded" style="max-height: 180px; object-fit: cover;">
							</div>
							<input type="file" id="banner_image_input" class="form-control" name="image" accept="image/*">
							<div class="form-text mb-6">Max 2MB: jpeg, png, jpg, gif, webp.</div>
							<div class="d-grid gap-2">
								<button type="submit" class="btn btn-primary btn-lg">
									<i class="bi bi-save me-1"></i> Update Banner
								</button>
								<a href="{{ route('admin.banner') }}" class="btn btn-light">Cancel</a>
							</div>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
@endsection

@section('footer_script')
<script>
document.getElementById('banner_image_input')?.addEventListener('change', function (e) {
	const file = e.target.files[0];
	if (file) {
		document.getElementById('banner_preview').src = URL.createObjectURL(file);
	}
});
</script>
@endsection
