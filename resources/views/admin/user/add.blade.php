@extends('admin.layouts.master')

@section('title', 'Add User | Radio 2 PI R Admin')
@section('page_title', 'Add User')
@section('breadcrumbs')
	<li class="breadcrumb-item text-muted"><a href="{{ route('admin.home') }}" class="text-muted text-hover-primary">Dashboard</a></li>
	<li class="breadcrumb-item"><span class="bullet bg-gray-400 w-5px h-2px"></span></li>
	<li class="breadcrumb-item text-muted"><a href="{{ route('admin.user') }}" class="text-muted text-hover-primary">Users</a></li>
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

		<div class="card card-flush shadow-sm">
			<div class="card-header pt-6">
				<h2 class="card-title fw-bold">Create User</h2>
				<div class="card-toolbar">
					<a class="btn btn-light-primary btn-sm" href="{{ route('admin.user') }}">
						<i class="bi bi-arrow-left me-1"></i> Back to Users
					</a>
				</div>
			</div>
			<div class="card-body pt-4">
				<form action="{{ route('admin.user.create') }}" method="POST">
					@csrf
					<div class="row g-5">
						<div class="col-md-6">
							<label class="form-label required fw-semibold">Name</label>
							<input type="text" class="form-control form-control-solid" name="name" placeholder="Full Name" value="{{ old('name') }}" required>
						</div>
						<div class="col-md-6">
							<label class="form-label required fw-semibold">Email</label>
							<input type="email" class="form-control form-control-solid" name="email" placeholder="user@example.com" value="{{ old('email') }}" required>
						</div>
						<div class="col-md-6">
							<label class="form-label required fw-semibold">Password</label>
							<input type="password" class="form-control form-control-solid" name="password" placeholder="Minimum 8 characters" required>
						</div>
						<div class="col-md-6">
							<label class="form-label required fw-semibold">Role</label>
							<select name="role" class="form-select form-select-solid" required>
								@foreach ($roles as $role)
									<option value="{{ $role->id }}" {{ old('role') == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
								@endforeach
							</select>
						</div>
					</div>
					<div class="d-flex justify-content-end gap-3 mt-6">
						<a href="{{ route('admin.user') }}" class="btn btn-light">Cancel</a>
						<button type="submit" class="btn btn-primary">
							<i class="bi bi-check2-circle me-1"></i> Create User
						</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
@endsection
