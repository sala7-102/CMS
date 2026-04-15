<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Portal — Login — CMS</title>
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom Styles -->
    <link href="{{ asset('css/auth.css') }}" rel="stylesheet">
</head>
<body class="doctor-theme">

<!-- Navigation -->
<nav class="auth-nav">
    <a href="{{ route('choose') }}" class="auth-brand">CMS</a>
    <div class="auth-nav-links">
        <a href="{{ route('choose') }}">Home</a>
        <a href="#">Dashboard</a>
        <a href="#">Teams</a>
        <a href="#" class="active-pill">Profile</a>
    </div>
    <div class="auth-nav-profile">
        <button class="icon-btn"><i class="bi bi-bell-fill"></i></button>
        <div class="profile-pill"><img src="https://i.pravatar.cc/100?img=11" alt="Profile"></div>
    </div>
</nav>

<div class="auth-wrapper">

    <!-- Left Branding Area -->
    <div class="auth-sidebar">
        <div class="brand-tag doctor"><i class="bi bi-circle-fill" style="font-size: 8px;"></i> DOCTOR PORTAL</div>
        <h1 class="auth-heading">Your Capstone <br><span class="text-gradient-doctor">Graduation Project</span><br>Journey Starts Here.</h1>
        <p class="auth-subheading">Streamline academic mentorship, track student progress, and manage doctoral evaluations through our high-performance CMS environment.</p>
    </div>

    <!-- Right Form Area -->
    <div class="auth-form-container">
        <div class="auth-card large">

            <!-- Card Header -->
            <div class="auth-card-header">
                <h2 class="auth-card-title">Welcome Back 👋</h2>
                <p class="auth-card-subtitle">Sign in to your doctor account</p>
            </div>

            <!-- Tabs -->
            <div class="auth-tabs">
                <a href="{{ route('login') }}" class="auth-tab active doctor-theme">Login</a>
                <a href="{{ route('register') }}" class="auth-tab">Sign Up</a>
            </div>

            <div class="form-panel panel-visible">
                @if ($errors->any())
                    <div class="alert alert-danger" style="background: rgba(255,0,0,0.1); border: 1px solid rgba(255,0,0,0.3); color: #fff; font-size: 0.85rem; padding: 10px; margin-bottom: 1.5rem; text-shadow: 1px 1px 2px rgba(0,0,0,0.8);">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                @if (session('success'))
                    <div class="alert alert-success" style="background: rgba(0,255,0,0.1); border: 1px solid rgba(0,255,0,0.3); color: #fff; font-size: 0.85rem; padding: 10px; margin-bottom: 1.5rem; text-shadow: 1px 1px 2px rgba(0,0,0,0.8);">
                        {{ session('success') }}
                    </div>
                @endif

                <form class="needs-validation" method="POST" action="{{ route('login') }}" novalidate>
                    @csrf
                    <div class="mb-4 position-relative">
                        <label class="form-label" for="loginEmail">Email Address</label>
                        <div class="input-icon-wrapper">
                            <i class="bi bi-envelope prefix-icon"></i>
                            <input type="email" class="form-control" name="email" id="loginEmail"
                                   placeholder="doctor@university.edu" value="{{ old('email') }}" required>
                        </div>
                        <div class="invalid-feedback">Please enter a valid email address.</div>
                    </div>

                    <div class="mb-4 position-relative">
                        <div class="d-flex justify-content-between">
                            <label class="form-label" for="loginPassword">Password</label>
                        </div>
                        <div class="input-icon-wrapper">
                            <i class="bi bi-lock prefix-icon"></i>
                            <input type="password" class="form-control" name="password" id="loginPassword"
                                   placeholder="Enter your password" required>
                            <button type="button" class="btn-toggle-password" tabindex="-1">
                                <i class="bi bi-eye"></i>
                            </button>
                            <a href="#" class="btn-forgot">Forgot your password?</a>
                        </div>
                        <div class="invalid-feedback">Password is required.</div>
                    </div>

                    <div class="mb-4">
                        <label class="custom-checkbox">
                            <input type="checkbox" name="remember">
                            <span>Remember me</span>
                        </label>
                    </div>

                    <button type="submit" class="btn-primary-doctor">
                        Sign In <i class="bi bi-arrow-right ms-2"></i>
                    </button>
                </form>

                <div class="auth-footer-text mt-3">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="switch-panel-link">Register here</a>
                </div>
            </div>

        </div>
    </div>

</div>

<!-- Unified Footer -->
<footer class="bottom-footer">
    <div class="footer-brand">CMS</div>
    <div class="footer-links">
        <a href="#">Privacy Policy</a>
        <a href="#">Terms of Service</a>
        <a href="#">University Guidelines</a>
    </div>
    <div class="footer-copy">&copy; 2024 Academic Management System. All rights reserved.</div>
</footer>

    <!-- Bootstrap & Custom JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/auth.js') }}"></script>
</body>
</html>
