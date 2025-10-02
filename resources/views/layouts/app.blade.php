<!doctype html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'منظومة الأسبوع المغلق')</title>

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.rtl.min.css">

    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+Bhaijaan+2:wght@500;600;700;800&display=swap"
          rel="stylesheet">

    <style>
        body {
            font-family: 'Baloo Bhaijaan 2', sans-serif;
            min-height: 100vh;
        }

        input[type="number"] {
            direction: rtl;
            text-align: right; /* أو text-align: end */
        }

    </style>

    @stack('styles')
</head>

<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ route('dashboard') }}">
            منظومة الأسبوع المغلق
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                aria-label="تبديل القائمة">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- Right-aligned items -->
            {{--            <ul class="navbar-nav me-auto mb-2 mb-lg-0">--}}
            {{--                <li class="nav-item dropdown {{ request()->routeIs('students.*') ? 'active' : '' }}">--}}
            {{--                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"--}}
            {{--                       aria-expanded="false">--}}
            {{--                        شؤون التلاميذ--}}
            {{--                    </a>--}}
            {{--                    <ul class="dropdown-menu dropdown-menu-dark">--}}
            {{--                        <li><a class="dropdown-item" href="{{ route('students.index') }}">قائمة التلاميذ</a></li>--}}
            {{--                        <li><a class="dropdown-item" href="{{ route('sections.index') }}">الأقسام</a></li>--}}
            {{--                        <li><a class="dropdown-item" href="{{ route('levels.index') }}">المستويات</a></li>--}}
            {{--                    </ul>--}}
            {{--                </li>--}}

            {{--                <li class="nav-item">--}}
            {{--                    <a class="nav-link {{ request()->routeIs('employees.*') ? 'active' : '' }}"--}}
            {{--                       href="">الموظفين و العملة</a>--}}
            {{--                </li>--}}
            {{--                <li class="nav-item">--}}
            {{--                    <a class="nav-link {{ request()->routeIs('general-expenses.*') ? 'active' : '' }}"--}}
            {{--                       href="">المصاريف</a>--}}
            {{--                </li>--}}
            {{--            </ul>--}}

            {{--            <!-- Left-aligned items -->--}}
            {{--            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">--}}
            {{--                <!-- Dropdown account menu -->--}}
            {{--                <li class="nav-item dropdown">--}}
            {{--                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"--}}
            {{--                       aria-expanded="false">--}}
            {{--                        <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}--}}
            {{--                    </a>--}}
            {{--                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark">--}}
            {{--                        <li><a class="dropdown-item" href="{{ route('profile.show') }}">معلومات الحساب</a></li>--}}
            {{--                        <li><a class="dropdown-item" href="{{ route('password.change') }}">كلمة المرور</a></li>--}}
            {{--                        <li>--}}
            {{--                            <hr class="dropdown-divider">--}}
            {{--                        </li>--}}
            {{--                        <li>--}}
            {{--                            <form action="{{ route('logout') }}" method="POST" class="m-0">--}}
            {{--                                @csrf--}}
            {{--                                <button type="submit" class="dropdown-item">الخروج</button>--}}
            {{--                            </form>--}}
            {{--                        </li>--}}
            {{--                    </ul>--}}
            {{--                </li>--}}
            {{--            </ul>--}}
        </div>

    </div>
</nav>

<div class="container py-4">
    @yield('content')
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')
</body>

</html>
