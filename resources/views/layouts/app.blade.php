<!doctype html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'منظومة الأسبوع المغلق')</title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon.png') }}">
    <!-- Optional: shortcut icon for older browsers -->
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.rtl.min.css">

    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Baloo+Bhaijaan+2:wght@500;600;700;800&display=swap"
          rel="stylesheet">

    <style>
        body {
            font-family: 'Baloo Bhaijaan 2', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /*input[type="date"] {*/
        /*    direction: rtl; !* optional for Arabic/Hebrew *!*/
        /*    text-align: right; !* aligns text to the right *!*/
        /*}*/

        /*input[type="date"]::-webkit-calendar-picker-indicator {*/
        /*    display: none;*/
        /*}*/

        /*input[type="date"]::after {*/
        /*    content: "\1F4C5"; !* Unicode calendar *!*/
        /*    position: absolute;*/
        /*    top: 25%;*/
        /*    left: 5px;*/
        /*    right: auto;*/
        /*}*/

        main {
            flex: 1;
        }

        input[type="number"] {
            direction: rtl;
            text-align: right;
        }

        /* Footer styling */
        .footer {
            background-color: rgba(0, 0, 0, 0.8);
            color: #fff;
            text-align: center;
            padding: 0.5rem 0;
            transition: background-color 0.3s ease;
        }

        .footer:hover {
            background-color: rgba(0, 0, 0, 1);
        }

        .footer a {
            color: #FFD700;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .ltr-text {
            direction: ltr;
            text-align: left;
        }

        .footer a:hover {
            color: #fff;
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
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                       aria-expanded="false">
                        المعطيات العامة
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('levels.index') }}">المستويات</a></li>
                        <li><a class="dropdown-item" href="{{ route('teachers.index') }}">الاساتذة</a></li>
                        <li><a class="dropdown-item" href="{{ route('subjects.index') }}">المواد</a></li>
                        <li><a class="dropdown-item" href="{{ route('rooms.index') }}">القاعات</a></li>
                        <li><a class="dropdown-item" href="{{ route('blocked-weeks.index') }}">رزنامة الاسبوع المغلق</a>
                        </li>
                        <li><a class="dropdown-item" href="{{ route('pedagogical-distributions.index') }}">التوزيع
                                البيداغوجي</a></li>
                    </ul>
                </li>
            </ul>

            <!-- Left-aligned items -->
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <!-- Dropdown account menu -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                       aria-expanded="false">
                        <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark">
                        <li><a class="dropdown-item" href="{{ route('profile.show') }}">معلومات الحساب</a></li>
                        <li><a class="dropdown-item" href="{{ route('password.change') }}">كلمة المرور</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="dropdown-item">الخروج</button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>

    </div>
</nav>

<!-- Main Content -->
<main class="container py-4">
    @yield('content')
</main>

<footer class="footer text-center small" style="direction: ltr; padding: 0.25rem 0;">
    &copy; {{ date('Y') }}
    <a href="https://abdeljalil.tn/" target="_blank">@Abdeljalil web</a>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>

</html>
