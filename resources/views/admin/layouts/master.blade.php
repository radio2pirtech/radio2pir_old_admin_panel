<!DOCTYPE html>
<html lang="en">
	<!--begin::Head-->
	
	<head>
		<title>@yield('title', 'Radio 2 PI R Admin')</title>
		<meta charset="utf-8" />
		<meta name="description" content="ABC" />
		<meta name="keywords" content="ABC" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<meta property="og:locale" content="en_US" />
		<meta property="og:type" content="article" />
		<meta property="og:title" content="Title" />
		<meta property="og:url" content="https://google.com" />
		<meta property="og:site_name" content="Admin" />
		<!-- CSRF Token -->
    	<meta name="csrf-token" content="{{ csrf_token() }}">
		<link rel="shortcut icon" href="{{ asset('/assets/admin/media/logos/favicon.ico') }}" />
		<!--begin::Fonts-->
		<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
		<!--end::Fonts-->
		<!--begin::Vendor Stylesheets(used by this page)-->
		<link href="{{ asset('/assets/admin/plugins/custom/fullcalendar/fullcalendar.bundle.css') }}" rel="stylesheet" type="text/css" />
		<link href="{{ asset('/assets/admin/plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />
		<!--end::Vendor Stylesheets-->
		<!--begin::Global Stylesheets Bundle(used by all pages)-->
		<link href="{{ asset('/assets/admin/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
		<link href="{{ asset('/assets/admin/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
		<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
		<style>
			:root {
				--r2pr-red: #E10600;
				--r2pr-red-hover: #B80000;
				--r2pr-red-soft: rgba(225, 6, 0, 0.10);
				--r2pr-red-soft-hover: rgba(225, 6, 0, 0.16);
				--r2pr-dark: #111111;
				--r2pr-dark-2: #1A1A1E;
				--bs-primary: #E10600;
				--bs-primary-rgb: 225, 6, 0;
				--kt-primary: #E10600;
				--kt-primary-active: #B80000;
				--kt-primary-light: rgba(225, 6, 0, 0.10);
			}

			/* Sidebar Brand Theme (Charcoal Black + Brand Red) */
			[data-kt-app-layout="dark-sidebar"] .app-sidebar {
				background-color: var(--r2pr-dark) !important;
				border-right: 1px solid rgba(255, 255, 255, 0.06);
			}
			[data-kt-app-layout="dark-sidebar"] .app-sidebar .app-sidebar-logo {
				background: linear-gradient(180deg, #18181c 0%, #111111 100%);
				border-bottom: 1px solid rgba(255, 255, 255, 0.08);
			}
			.app-sidebar-logo img {
				background: #ffffff;
				padding: 4px 8px;
				border-radius: 6px;
			}
			[data-kt-app-layout="dark-sidebar"] .app-sidebar .menu .menu-item .menu-link.active {
				background-color: var(--r2pr-red) !important;
				color: #ffffff !important;
				box-shadow: 0 4px 12px rgba(225, 6, 0, 0.35);
			}
			[data-kt-app-layout="dark-sidebar"] .app-sidebar .menu .menu-item .menu-link.active .menu-icon i,
			[data-kt-app-layout="dark-sidebar"] .app-sidebar .menu .menu-item .menu-link.active .menu-title {
				color: #ffffff !important;
			}
			[data-kt-app-layout="dark-sidebar"] .app-sidebar .menu .menu-item .menu-link:hover:not(.active) {
				background-color: rgba(255, 255, 255, 0.06) !important;
				color: #ffffff !important;
			}

			/* Primary Buttons & Accents */
			.btn-primary {
				background-color: var(--r2pr-red) !important;
				border-color: var(--r2pr-red) !important;
				color: #ffffff !important;
			}
			.btn-primary:hover, .btn-primary:focus, .btn-primary:active {
				background-color: var(--r2pr-red-hover) !important;
				border-color: var(--r2pr-red-hover) !important;
				color: #ffffff !important;
			}
			.btn-light-primary {
				background-color: var(--r2pr-red-soft) !important;
				color: var(--r2pr-red) !important;
				border-color: transparent !important;
			}
			.btn-light-primary:hover, .btn-light-primary.active, .btn-light-primary:focus {
				background-color: var(--r2pr-red) !important;
				color: #ffffff !important;
			}
			.text-primary { color: var(--r2pr-red) !important; }
			.text-hover-primary:hover { color: var(--r2pr-red) !important; }
			.border-primary { border-color: var(--r2pr-red) !important; }
			.bg-light-primary { background-color: var(--r2pr-red-soft) !important; }
			.badge-light-primary {
				background-color: var(--r2pr-red-soft) !important;
				color: var(--r2pr-red) !important;
			}

			/* Form Controls & Switches */
			.form-control:focus, .form-select:focus {
				border-color: rgba(225, 6, 0, 0.5) !important;
				box-shadow: 0 0 0 0.2rem rgba(225, 6, 0, 0.15) !important;
			}
			.form-check-input:checked {
				background-color: var(--r2pr-red) !important;
				border-color: var(--r2pr-red) !important;
			}

			/* Cards & Utilities */
			.hover-elevate-up { transition: transform 0.18s ease, box-shadow 0.18s ease; }
			.hover-elevate-up:hover { transform: translateY(-2px); box-shadow: 0 0.5rem 1.5rem rgba(17, 17, 17, 0.08) !important; }
			.store-qr-box img { display: block; width: 64px; height: 64px; }
			.store-logo { max-height: 45px; max-width: 90px; object-fit: contain; }
		</style>
		<!--end::Global Stylesheets Bundle-->
	</head>
	<!--end::Head-->
	<!--begin::Body-->
	<body id="kt_app_body" data-kt-app-layout="dark-sidebar" data-kt-app-header-fixed="true" data-kt-app-sidebar-enabled="true" data-kt-app-sidebar-fixed="true" data-kt-app-sidebar-hoverable="true" data-kt-app-sidebar-push-header="true" data-kt-app-sidebar-push-toolbar="true" data-kt-app-sidebar-push-footer="true" data-kt-app-toolbar-enabled="true" class="app-default">
		<!--begin::Theme mode setup on page load-->
		<script>var defaultThemeMode = "light"; var themeMode; if ( document.documentElement ) { if ( document.documentElement.hasAttribute("data-theme-mode")) { themeMode = document.documentElement.getAttribute("data-theme-mode"); } else { if ( localStorage.getItem("data-theme") !== null ) { themeMode = localStorage.getItem("data-theme"); } else { themeMode = defaultThemeMode; } } if (themeMode === "system") { themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light"; } document.documentElement.setAttribute("data-theme", themeMode); }</script>
		<!--end::Theme mode setup on page load-->
		<!--begin::App-->
		<div class="d-flex flex-column flex-root app-root" id="kt_app_root">
			<!--begin::Page-->
			<div class="app-page flex-column flex-column-fluid" id="kt_app_page">
				@include('admin.layouts.header')
				<!--begin::Wrapper-->
				<div class="app-wrapper flex-column flex-row-fluid" id="kt_app_wrapper">
					@include('admin.layouts.sidebar')
					<!--begin::Main-->
					<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
						<!--begin::Content wrapper-->
						<div class="d-flex flex-column flex-column-fluid">
							<!--begin::Toolbar-->
							<div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
								<!--begin::Toolbar container-->
								<div id="kt_app_toolbar_container" class="app-container container-fluid d-flex flex-stack">
									<!--begin::Page title-->
									<div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
										<!--begin::Title-->
										<h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">@yield('page_title', 'Dashboard')</h1>
										<!--end::Title-->
										<!--begin::Breadcrumb-->
										<ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
											@hasSection('breadcrumbs')
												@yield('breadcrumbs')
											@else
												<li class="breadcrumb-item text-muted">
													<a href="{{ route('admin.home') }}" class="text-muted text-hover-primary">Home</a>
												</li>
												<li class="breadcrumb-item">
													<span class="bullet bg-gray-400 w-5px h-2px"></span>
												</li>
												<li class="breadcrumb-item text-dark">Dashboard</li>
											@endif
										</ul>
										<!--end::Breadcrumb-->
									</div>
									<!--end::Page title-->
								</div>
								<!--end::Toolbar container-->
							</div>
							<!--end::Toolbar-->
							<!--begin::Content-->
							@yield('content')
							<!--end::Content-->
						</div>
						<!--end::Content wrapper-->
						<!--begin::Footer-->
						<div id="kt_app_footer" class="app-footer">
							<!--begin::Footer container-->
							<div class="app-container container-fluid d-flex flex-column flex-md-row flex-center flex-md-stack py-3">
								<!--begin::Copyright-->
								<div class="text-dark order-2 order-md-1">
									<span class="text-muted fw-semibold me-1">{{date('Y')}}&copy;</span>
									<a href="https://keenthemes.com/" target="_blank" class="text-gray-800 text-hover-primary">Radio 2 PI R Admin</a>
								</div>
								<!--end::Copyright-->
							</div>
							<!--end::Footer container-->
						</div>
						<!--end::Footer-->
					</div>
					<!--end:::Main-->
				</div>
				<!--end::Wrapper-->
			</div>
			<!--end::Page-->
		</div>
		<!--end::App-->
		<!--begin::Javascript-->
		<script>var hostUrl = "assets/index.html";</script>
		<!--begin::Global Javascript Bundle(used by all pages)-->
		<script src="{{ asset('/assets/admin/plugins/global/plugins.bundle.js') }}"></script>
		<script src="{{ asset('/assets/admin/js/scripts.bundle.js') }}"></script>
		<!--end::Global Javascript Bundle-->
		<!--end::Javascript-->
		@yield('footer_script')
	</body>
	<!--end::Body-->

</html>