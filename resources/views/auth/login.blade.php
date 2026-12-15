<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign In | Radio 2 PI R Admin</title>
    <link rel="shortcut icon" href="{{ asset('/assets/admin/media/logos/favicon.ico') }}" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" />
    <link href="{{ asset('/assets/admin/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/assets/admin/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f5f8;
            min-height: 100vh;
            margin: 0;
        }
        .r2pr-auth-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: row;
        }
        .r2pr-brand-panel {
            background: linear-gradient(90deg, rgba(17, 17, 17, 0.80) 0%, rgba(17, 17, 17, 0.42) 60%, rgba(17, 17, 17, 0.65) 100%),
                        url("{{ asset('images/login-bg.jpg') }}") center right / cover no-repeat;
            color: #ffffff;
            position: relative;
            overflow: hidden;
        }
        @keyframes r2prFadeUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .r2pr-login-card {
            animation: r2prFadeUp 0.35s ease-out;
        }
        .r2pr-brand-logo-box {
            background: #ffffff;
            padding: 14px 24px;
            border-radius: 14px;
            display: inline-block;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.35);
        }
        .r2pr-tagline-pill {
            display: inline-block;
            background: #E10600;
            color: #ffffff;
            font-weight: 700;
            font-size: 0.78rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 6px 14px;
            border-radius: 999px;
        }
        .r2pr-feature-item {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            padding: 14px 18px;
        }
        .r2pr-login-card {
            border: 0;
            border-radius: 18px;
            box-shadow: 0 16px 48px rgba(17, 17, 17, 0.08);
            border-top: 4px solid #E10600;
        }
        .r2pr-btn-primary {
            background-color: #E10600 !important;
            border-color: #E10600 !important;
            color: #ffffff !important;
            border-radius: 10px;
            padding: 13px 20px;
            font-weight: 600;
            transition: background-color 0.15s ease, transform 0.15s ease;
        }
        .r2pr-btn-primary:hover, .r2pr-btn-primary:focus {
            background-color: #B80000 !important;
            border-color: #B80000 !important;
            transform: translateY(-1px);
        }
        .form-control:focus {
            border-color: rgba(225, 6, 0, 0.5) !important;
            box-shadow: 0 0 0 0.2rem rgba(225, 6, 0, 0.14) !important;
        }
        .form-check-input:checked {
            background-color: #E10600 !important;
            border-color: #E10600 !important;
        }
        @media (max-width: 991.98px) {
            .r2pr-auth-wrapper { flex-direction: column; }
        }
    </style>
</head>
<body>
    <div class="r2pr-auth-wrapper">
        <!-- Left Brand Panel -->
        <div class="col-lg-5 r2pr-brand-panel d-flex flex-column justify-content-between p-8 p-lg-15">
            <div>
                <div class="r2pr-brand-logo-box mb-6">
                    <img src="{{ asset('images/2pir_logo.png') }}" alt="Radio 2 PI R" style="height: 52px; object-fit: contain;">
                </div>
                <div class="mb-4">
                    <span class="r2pr-tagline-pill">Entertaining Circumferences Through Air</span>
                </div>
                <h1 class="fw-bolder text-white display-6 mb-4">Radio 2 PI R Control Center</h1>
                <p class="text-gray-300 fs-5 mb-0">
                    Manage your branded audio stores, slug-based QR storefronts, and promotional banner sliders from one place.
                </p>
            </div>

            <div class="d-none d-lg-flex flex-column gap-3 my-8">
                <div class="r2pr-feature-item d-flex align-items-center gap-4">
                    <i class="bi bi-shop fs-2 text-danger"></i>
                    <div>
                        <div class="fw-bold text-white">Auto-Scaffolded Storefronts</div>
                        <div class="text-gray-400 fs-7">Instant slug URLs, logos, and QR codes per store</div>
                    </div>
                </div>
                <div class="r2pr-feature-item d-flex align-items-center gap-4">
                    <i class="bi bi-images fs-2 text-danger"></i>
                    <div>
                        <div class="fw-bold text-white">Multi-Banner Sliders</div>
                        <div class="text-gray-400 fs-7">Upload and schedule store or global hero banners</div>
                    </div>
                </div>
            </div>

            <div class="text-gray-500 fs-8 d-none d-lg-block">
                &copy; {{ date('Y') }} Radio 2 PI R. All rights reserved.
            </div>
        </div>

        <!-- Right Sign-In Form -->
        <div class="col-lg-7 d-flex align-items-center justify-content-center p-6 p-md-12">
            <div class="w-100" style="max-width: 440px;">
                <div class="card r2pr-login-card bg-white">
                    <div class="card-body p-8 p-md-10">
                        <div class="mb-7">
                            <h2 class="fw-bolder text-dark fs-2 mb-1">Welcome Back</h2>
                            <p class="text-muted fs-6 mb-0">Sign in to your admin account to continue</p>
                        </div>

                        @if($errors->any())
                            <div class="alert alert-danger d-flex align-items-center p-4 mb-6">
                                <i class="bi bi-exclamation-triangle-fill text-danger fs-4 me-3"></i>
                                <div class="fs-7 fw-semibold">{{ $errors->first() }}</div>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}" id="r2pr_login_form">
                            @csrf

                            <div class="mb-5">
                                <label for="email" class="form-label fw-semibold text-dark">{{ __('Email Address') }}</label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-light border-end-0 text-muted">
                                        <i class="bi bi-envelope"></i>
                                    </span>
                                    <input id="email" type="email" class="form-control bg-light border-start-0 @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="admin@radio2pir.com">
                                </div>
                            </div>

                            <div class="mb-5">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label for="password" class="form-label fw-semibold text-dark mb-0">{{ __('Password') }}</label>
                                    @if (Route::has('password.request'))
                                        <a class="text-danger fs-8 fw-semibold text-decoration-none" href="{{ route('password.request') }}">
                                            {{ __('Forgot Password?') }}
                                        </a>
                                    @endif
                                </div>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-light border-end-0 text-muted">
                                        <i class="bi bi-lock"></i>
                                    </span>
                                    <input id="password" type="password" class="form-control bg-light border-start-0 border-end-0 @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="Enter your password">
                                    <button type="button" id="toggle_password_btn" class="input-group-text bg-light border-start-0 text-muted" title="Show/Hide Password">
                                        <i class="bi bi-eye" id="toggle_password_icon"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                    <label class="form-check-label text-muted fs-7" for="remember">
                                        {{ __('Keep me signed in') }}
                                    </label>
                                </div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" id="login_submit_btn" class="btn r2pr-btn-primary btn-lg">
                                    <span class="btn-label">{{ __('Sign In') }}</span>
                                    <span class="btn-spinner d-none">
                                        <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                        Signing in...
                                    </span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const pwdInput = document.getElementById('password');
            const toggleBtn = document.getElementById('toggle_password_btn');
            const toggleIcon = document.getElementById('toggle_password_icon');

            if (toggleBtn && pwdInput) {
                toggleBtn.addEventListener('click', function () {
                    const isHidden = pwdInput.type === 'password';
                    pwdInput.type = isHidden ? 'text' : 'password';
                    toggleIcon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
                });
            }

            const form = document.getElementById('r2pr_login_form');
            const submitBtn = document.getElementById('login_submit_btn');
            if (form && submitBtn) {
                form.addEventListener('submit', function () {
                    submitBtn.disabled = true;
                    submitBtn.querySelector('.btn-label').classList.add('d-none');
                    submitBtn.querySelector('.btn-spinner').classList.remove('d-none');
                });
            }
        });
    </script>
</body>
</html>
