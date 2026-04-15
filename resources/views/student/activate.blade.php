<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activate Your Account — CMS</title>
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom Styles -->
    <link href="{{ asset('css/auth.css') }}" rel="stylesheet">
</head>
<body class="student-theme">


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
            <div class="brand-tag student">STUDENT PORTAL</div>
            <h1 class="auth-heading">Your Capstone <br><span class="text-gradient-student">Graduation Project</span><br>Journey Starts Here.</h1>
            <p class="auth-subheading">Access your research dashboard, connect with faculty advisors, and manage your academic milestones through our curated management console.</p>
        </div>


        <!-- Right Form Area -->
        <div class="auth-form-container">
            <div class="auth-card large">
                <div class="auth-card-header">
                    <h2 class="auth-card-title register-title student"><i class="bi bi-circle-fill" style="font-size: 8px; vertical-align: middle;"></i> STUDENT REGISTRATION</h2>
                    <p class="auth-card-subtitle">Fill in your details to activate your account</p>
                </div>

                <div class="auth-tabs">
                    <a href="{{ route('student.login') }}" class="auth-tab">Login</a>
                    <a href="{{ route('student.activate') }}" class="auth-tab active student-theme">Sign Up</a>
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

                    <form class="needs-validation" method="POST" action="{{ route('student.activate') }}" novalidate id="activateForm">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3 position-relative">
                                <label class="form-label">Email Address</label>
                                <div class="input-icon-wrapper">
                                    <i class="bi bi-envelope prefix-icon"></i>
                                    <input type="email" class="form-control" name="email" placeholder="name@university.edu" value="{{ old('email') }}" required>
                                </div>
                                <div class="invalid-feedback">Valid email required.</div>
                            </div>

                            <div class="col-md-6 mb-3 position-relative">
                                <label class="form-label">Password</label>
                                <div class="input-icon-wrapper">
                                    <i class="bi bi-lock prefix-icon"></i>
                                    <input type="password" class="form-control" name="password" id="password" placeholder="••••••••" required>
                                    <button type="button" class="btn-toggle-password" tabindex="-1"><i class="bi bi-eye"></i></button>
                                </div>
                                <div class="invalid-feedback">Minimum 8 characters.</div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3 position-relative">
                                <label class="form-label">Confirm Password</label>
                                <div class="input-icon-wrapper">
                                    <i class="bi bi-lock prefix-icon"></i>
                                    <input type="password" class="form-control" name="password_confirmation" id="confirm_password" placeholder="••••••••" required>
                                    <button type="button" class="btn-toggle-password" tabindex="-1"><i class="bi bi-eye"></i></button>
                                </div>
                                <div class="invalid-feedback">Passwords must match.</div>
                            </div>

                            <div class="col-md-6 mb-3 position-relative">
                                <label class="form-label">Activation Code</label>
                                <div class="input-icon-wrapper">
                                    <i class="bi bi-key prefix-icon"></i>
                                    <input type="text" class="form-control" name="activation_code" placeholder="Provided by your doctor" value="{{ old('activation_code') }}" required>
                                </div>
                                <div class="invalid-feedback">Activation Code is required.</div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-12">
                                <label class="form-label">Academic Year</label>
                                <div class="radio-pill-group">
                                    <div class="radio-pill">
                                        <input type="radio" name="academic_year" id="year2" value="2" checked>
                                        <label for="year2">2nd Year</label>
                                    </div>
                                    <div class="radio-pill">
                                        <input type="radio" name="academic_year" id="year4" value="4">
                                        <label for="year4">4th Year</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn-primary-student mt-2">Activate Your Account</button>
                    </form>

                    <div class="auth-footer-text mt-4" style="font-size: 0.8rem; margin-top: 2rem;">
                        Already have an account? <a href="{{ route('student.login') }}">Login</a>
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
