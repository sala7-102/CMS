<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Portal — Register — CMS</title>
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
            <p class="auth-subheading">Join an elite network of academic supervisors. Manage student teams, track milestones, and curate high-impact research within a streamlined digital ecosystem.</p>
        </div>


        <!-- Right Form Area -->
        <div class="auth-form-container">
            <div class="auth-card large">
                <div class="auth-card-header">
                    <h2 class="auth-card-title register-title doctor"><i class="bi bi-circle-fill" style="font-size: 8px; vertical-align: middle;"></i> DOCTOR REGISTRATION</h2>
                    <p class="auth-card-subtitle">Fill in your details to activate your account</p>
                </div>

                <div class="auth-tabs">
                    <a href="{{ route('login') }}" class="auth-tab">Login</a>
                    <a href="{{ route('register') }}" class="auth-tab active doctor-theme">Sign Up</a>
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

                    <form class="needs-validation" method="POST" action="{{ route('register') }}" novalidate id="registerForm">
                        @csrf
                        <!-- Note for admin review -->
                        <div class="alert alert-info" style="background: rgba(10,255,255,0.1); border: 1px solid rgba(122, 34, 253, 0.3); color: #fff; font-size: 0.85rem;">
                            <i class="bi bi-info-circle me-2"></i> After registration, your account will be reviewed by the admin before you can log in.
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3 position-relative">
                                <label class="form-label">Full Name</label>
                                <div class="input-icon-wrapper">
                                    <i class="bi bi-person prefix-icon"></i>
                                    <input type="text" class="form-control" name="name" placeholder="Dr. Jane Doe" value="{{ old('name') }}" required>
                                </div>
                                <div class="invalid-feedback">Full Name is required.</div>
                            </div>

                            <div class="col-md-6 mb-3 position-relative">
                                <label class="form-label">Email Address</label>
                                <div class="input-icon-wrapper">
                                    <i class="bi bi-envelope prefix-icon"></i>
                                    <input type="email" class="form-control" name="email" placeholder="jane.doe@university.edu" value="{{ old('email') }}" required>
                                </div>
                                <div class="invalid-feedback">Valid email required.</div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3 position-relative">
                                <label class="form-label">National ID</label>
                                <div class="input-icon-wrapper">
                                    <i class="bi bi-person-vcard prefix-icon"></i>
                                    <input type="text" class="form-control" name="national_id" placeholder="12345678901234" value="{{ old('national_id') }}" required>
                                </div>
                                <div class="invalid-feedback">National ID is required.</div>
                            </div>

                            <div class="col-md-6 mb-3 position-relative">
                                <label class="form-label">Phone Number (Optional)</label>
                                <div class="input-icon-wrapper">
                                    <i class="bi bi-telephone prefix-icon"></i>
                                    <input type="text" class="form-control" name="phone" placeholder="+1 (555) 000-0000" value="{{ old('phone') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3 position-relative">
                                <label class="form-label">Password</label>
                                <div class="input-icon-wrapper">
                                    <i class="bi bi-lock prefix-icon"></i>
                                    <input type="password" class="form-control" name="password" id="password" placeholder="••••••••" required>
                                    <button type="button" class="btn-toggle-password" tabindex="-1"><i class="bi bi-eye"></i></button>
                                </div>
                                <div class="invalid-feedback">Minimum 8 characters.</div>
                            </div>

                            <div class="col-md-6 mb-3 position-relative">
                                <label class="form-label">Confirm Password</label>
                                <div class="input-icon-wrapper">
                                    <i class="bi bi-lock prefix-icon"></i>
                                    <input type="password" class="form-control" name="password_confirmation" id="confirm_password" placeholder="••••••••" required>
                                    <button type="button" class="btn-toggle-password" tabindex="-1"><i class="bi bi-eye"></i></button>
                                </div>
                                <div class="invalid-feedback">Passwords must match.</div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Admin For Year</label>
                            <div class="radio-pill-group">
                                <div class="radio-pill">
                                    <input type="radio" name="admin_year" id="year2" value="2" checked>
                                    <label for="year2">2nd Year</label>
                                </div>
                                <div class="radio-pill">
                                    <input type="radio" name="admin_year" id="year4" value="4">
                                    <label for="year4">4th Year</label>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn-primary-doctor mt-2">Create Account <i class="bi bi-arrow-right ms-2"></i></button>
                    </form>

                    <div class="auth-footer-text mt-3" style="font-size: 0.8rem;">
                        By registering, you agree to our <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>.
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
