@extends('admin.layouts.master')

@section('title', 'Banners | Radio 2 PI R Admin')
@section('page_title', 'Home Banners')
@section('breadcrumbs')
	<li class="breadcrumb-item text-muted"><a href="{{ route('admin.home') }}" class="text-muted text-hover-primary">Dashboard</a></li>
	<li class="breadcrumb-item"><span class="bullet bg-gray-400 w-5px h-2px"></span></li>
	<li class="breadcrumb-item text-dark">Banners</li>
@endsection

@section('content')
<div id="kt_app_content" class="app-content flex-column-fluid">
	<div id="kt_app_content_container" class="app-container container-fluid">
		@include('admin.layouts.flash_message')
		<div class="card card-flush shadow-sm">
			<div class="card-header py-5 flex-wrap gap-3">
				<div class="card-title">
					<h2 class="fw-bold mb-0">Manage Banners</h2>
				</div>
				<div class="card-toolbar d-flex align-items-center gap-3 flex-wrap">
					<form action="{{ route('admin.banner') }}" method="GET" class="d-flex align-items-center gap-2">
						<select name="store_id" class="form-select form-select-solid form-select-sm w-200px" onchange="this.form.submit()">
							<option value="">All Stores</option>
							<option value="global" {{ $storeId === 'global' ? 'selected' : '' }}>Global / Default</option>
							@foreach($stores as $store)
								<option value="{{ $store->id }}" {{ (string) $storeId === (string) $store->id ? 'selected' : '' }}>
									{{ $store->store_name }}
								</option>
							@endforeach
						</select>
					</form>
					<a class="btn btn-primary btn-sm" href="{{ route('admin.banner.add', $storeId && $storeId !== 'global' ? ['store_id' => $storeId] : []) }}">
						<i class="bi bi-plus-lg me-1"></i> Add Banner
					</a>
				</div>
			</div>
			<div class="card-body pt-4">
				<div class="table-responsive">
					<table class="table table-row-dashed align-middle gs-0 gy-4 my-0">
						<thead>
							<tr class="fs-7 fw-bold text-gray-500 text-uppercase border-bottom">
								<th>#</th>
								<th>Preview</th>
								<th>Store</th>
								<th>Title / Subtitle</th>
								<th>Order</th>
								<th>Status</th>
								<th class="text-end">Action</th>
							</tr>
						</thead>
						<tbody>
						@forelse($banners as $index => $banner)
							<tr>
								<td class="text-muted fw-semibold">{{ $index + 1 }}</td>
								<td>
									<img src="{{ $banner->image_with_url }}" alt="Banner" class="border" style="width: 150px; height: 68px; object-fit: cover; border-radius: 8px;">
								</td>
								<td>
									<span class="badge badge-light-primary">{{ $banner->store ? $banner->store->store_name : 'Global / Default' }}</span>
								</td>
								<td>
									<div class="fw-bold text-dark">{{ $banner->title ?: '—' }}</div>
									@if($banner->subtitle)
										<div class="text-muted fs-7">{{ $banner->subtitle }}</div>
									@endif
								</td>
								<td><span class="badge badge-light">{{ $banner->sort_order }}</span></td>
								<td>
									<a href="{{ route('admin.banner.toggle', $banner->id) }}" class="badge {{ $banner->is_active ? 'badge-light-success' : 'badge-light-danger' }}" title="Click to toggle status">
										{{ $banner->is_active ? 'Active' : 'Inactive' }}
									</a>
								</td>
								<td class="text-end">
									<div class="d-inline-flex gap-2">
										<a class="btn btn-light-warning btn-sm" href="{{ route('admin.banner.edit', $banner->id) }}">
											<i class="bi bi-pencil-square me-1"></i> Edit
										</a>
										<a class="btn btn-light-danger btn-sm" href="{{ route('admin.banner.delete', $banner->id) }}" onclick="return confirm('Are you sure you want to delete this banner?')">
											<i class="bi bi-trash"></i>
										</a>
									</div>
								</td>
							</tr>
						@empty
							<tr>
								<td colspan="7" class="text-center text-muted py-10">No banners uploaded yet.</td>
							</tr>
						@endforelse
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection
