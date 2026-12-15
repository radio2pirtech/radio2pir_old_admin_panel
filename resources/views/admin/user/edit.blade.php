@extends('admin.layouts.master')

@section('title', 'Edit User | Radio 2 PI R Admin')
@section('page_title', 'Edit User')
@section('breadcrumbs')
	<li class="breadcrumb-item text-muted"><a href="{{ route('admin.home') }}" class="text-muted text-hover-primary">Dashboard</a></li>
	<li class="breadcrumb-item"><span class="bullet bg-gray-400 w-5px h-2px"></span></li>
	<li class="breadcrumb-item text-muted"><a href="{{ route('admin.user') }}" class="text-muted text-hover-primary">Users</a></li>
	<li class="breadcrumb-item"><span class="bullet bg-gray-400 w-5px h-2px"></span></li>
	<li class="breadcrumb-item text-dark">{{ $user->name }}</li>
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
				<h2 class="card-title fw-bold">Update User</h2>
				<div class="card-toolbar">
					<a class="btn btn-light-primary btn-sm" href="{{ route('admin.user') }}">
						<i class="bi bi-arrow-left me-1"></i> Back to Users
					</a>
				</div>
			</div>
			<div class="card-body pt-4">
				<form action="{{ route('admin.user.update') }}" method="POST" autocomplete="off">
					@csrf
					<input type="hidden" name="id" value="{{ $user->id }}">
					<div class="row g-5">
						<div class="col-md-6">
							<label class="form-label required fw-semibold">Name</label>
							<input type="text" class="form-control form-control-solid" name="name" id="name" placeholder="Full Name" value="{{ old('name', $user->name) }}" required>
						</div>
						<div class="col-md-6">
							<label class="form-label required fw-semibold">Email</label>
							<input type="email" class="form-control form-control-solid" name="email" id="email" placeholder="user@example.com" value="{{ old('email', $user->email) }}" required>
						</div>
						<div class="col-md-6">
							<label class="form-label fw-semibold">Password</label>
							<input type="password" class="form-control form-control-solid" name="password" id="password" placeholder="Leave blank to keep current password" value="" autocomplete="new-password">
							<div class="form-text text-muted">Leave blank if you do not want to change the password.</div>
						</div>
						<div class="col-md-6">
							<label class="form-label required fw-semibold">Role</label>
							<select name="role" class="form-select form-select-solid" required>
								@foreach ($roles as $role)
									<option value="{{ $role->id }}" {{ old('role', $user->role) == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
								@endforeach
							</select>
						</div>
					</div>
					<div class="d-flex justify-content-end gap-3 mt-6">
						<a href="{{ route('admin.user') }}" class="btn btn-light">Cancel</a>
						<button type="submit" class="btn btn-primary">
							<i class="bi bi-save me-1"></i> Update User
						</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
@endsection

@section('footer_script')
<script>
	window.onload = function() {
		setTimeout(() => {
			const pwd = document.getElementById('password');
			if (pwd) pwd.value = "";
		}, 50);
	};
</script>
@endsection
