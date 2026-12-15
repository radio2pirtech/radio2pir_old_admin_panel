@extends('admin.layouts.master')

@section('title', 'Users | Radio 2 PI R Admin')
@section('page_title', 'Users')
@section('breadcrumbs')
	<li class="breadcrumb-item text-muted"><a href="{{ route('admin.home') }}" class="text-muted text-hover-primary">Dashboard</a></li>
	<li class="breadcrumb-item"><span class="bullet bg-gray-400 w-5px h-2px"></span></li>
	<li class="breadcrumb-item text-dark">Users</li>
@endsection

@section('content')
<div id="kt_app_content" class="app-content flex-column-fluid">
	<div id="kt_app_content_container" class="app-container container-fluid">
		@include('admin.layouts.flash_message')
		<div class="card card-flush shadow-sm">
			<div class="card-header py-5">
				<h2 class="card-title fw-bold mb-0">Admin Users</h2>
				<div class="card-toolbar">
					<a class="btn btn-primary btn-sm" href="{{ route('admin.user.add') }}">
						<i class="bi bi-person-plus-fill me-1"></i> Add User
					</a>
				</div>
			</div>
			<div class="card-body pt-4">
				<div class="table-responsive">
					<table class="table table-row-dashed align-middle gs-0 gy-4 my-0">
						<thead>
							<tr class="fs-7 fw-bold text-gray-500 text-uppercase border-bottom">
								<th>#</th>
								<th>Name</th>
								<th>Email</th>
								<th>User Role</th>
								<th class="text-end">Action</th>
							</tr>
						</thead>
						<tbody>
						@foreach ($users as $index => $user)
							<tr>
								<td class="text-muted fw-semibold">{{ $index + 1 }}</td>
								<td class="fw-bold text-dark">{{ $user->name }}</td>
								<td>{{ $user->email }}</td>
								<td><span class="badge badge-light-primary">{{ optional($user->roles)->name ?? 'User' }}</span></td>
								<td class="text-end">
									<div class="d-inline-flex gap-2">
										<a class="btn btn-light-warning btn-sm" href="{{ route('admin.user.edit', $user->id) }}">
											<i class="bi bi-pencil-square me-1"></i> Edit
										</a>
										@if($user->id > 1)
											<a class="btn btn-light-danger btn-sm" href="{{ route('admin.user.delete', $user->id) }}" onclick="return confirm('Are you sure you want to delete {{ $user->name }}?')">
												<i class="bi bi-trash"></i>
											</a>
										@endif
									</div>
								</td>
							</tr>
						@endforeach
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection
