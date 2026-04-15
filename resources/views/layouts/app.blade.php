<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Capstone Management System')</title>
    <!-- Bootstrap CSS (RTL version) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: Tahoma, Arial, sans-serif; }
        .card-auth { max-width: 450px; margin: 50px auto; padding: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-radius: 10px; background-color: #fff; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="/">نظام إدارة مشاريع التخرج</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    @auth('web')
                        <li class="nav-item">
                            @if(auth('web')->user()->role->name === 'admin')
                                <a class="nav-link" href="{{ route('admin.dashboard') }}">لوحة التحكم</a>
                            @else
                                <a class="nav-link" href="{{ route('doctor.dashboard') }}">لوحة التحكم</a>
                            @endif
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-link nav-link">تسجيل الخروج</button>
                            </form>
                        </li>
                    @elseauth('student')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('student.dashboard') }}">لوحة التحكم</a>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('student.logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-link nav-link">تسجيل الخروج</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">دخول (إدارة/دكتور)</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('student.login') }}">دخول (طالب)</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
