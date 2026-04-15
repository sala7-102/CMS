<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMS — Choose Your Role</title>
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom Styles -->
    <link href="{{ asset('css/auth.css') }}" rel="stylesheet">
</head>
<body>

    <!-- Navigation Overlay -->
    <nav class="auth-nav">
        <a href="{{ route('choose') }}" class="auth-brand">CMS</a>
        <div class="auth-nav-links">
            <a href="#">Home</a>
            <a href="#">Dashboard</a>
            <a href="#">Teams</a>
            <a href="#" class="active-pill">Profile</a>
        </div>
        <div class="auth-nav-profile">
            <button class="icon-btn"><i class="bi bi-bell-fill"></i></button>
            <div class="profile-pill"><img src="https://i.pravatar.cc/100?img=11" alt="Profile"></div>
        </div>
    </nav>

    <div class="choose-container">
        
        <div class="choose-headings">
            <div class="brand-tag" style="background: rgba(10,255,255,0.1); color: var(--student-primary); border-color: rgba(10,255,255,0.2);">WELCOME TO CMS</div>
            <h1 class="auth-heading">Who are you <span class="text-gradient-student">today?</span></h1>
            <p class="auth-subheading m-auto">Select your role to get started with the right experience tailored just for you. Manage projects or supervise submissions with a single click.</p>
        </div>

        <div class="choose-cards">
            <!-- Student Card -->
            <a href="{{ route('student.login') }}" class="role-card student">
                <div class="role-icon">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>
                <h3>Student</h3>
                <p>Manage your capstone project, team, and tasks with advanced collaboration tools.</p>
                <div class="role-arrow">
                    <i class="bi bi-chevron-right"></i>
                </div>
            </a>

            <!-- Doctor Card -->
            <a href="{{ route('login') }}" class="role-card doctor">
                <div class="role-icon">
                    <i class="bi bi-book-fill"></i>
                </div>
                <h3>Doctor</h3>
                <p>Supervise projects, review submissions, and track student progress across multiple teams.</p>
                <div class="role-arrow">
                    <i class="bi bi-chevron-right"></i>
                </div>
            </a>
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
</body>
</html>
