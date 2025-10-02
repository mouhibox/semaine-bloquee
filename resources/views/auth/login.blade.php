@extends('layouts.login')

@section('title', 'تسجيل الدخول')

@section('content')
    <div class="d-flex justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="card shadow p-4 hover-lift" style="max-width: 400px; width: 100%;">
            <!-- Logo with floating effect -->
            <img src="{{ asset('assets/img/logo.png') }}"
                 class="floating-logo"
                 style="max-width: 200px; height: auto; display: block; margin: 0 auto 20px auto;"/>

            <!-- Card body -->
            <div class="card-body">

                <!-- عرض رسائل الخطأ -->
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('status'))
                    <div class="alert alert-success">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">البريد الإلكتروني</label>
                        <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}"
                               required autofocus>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">كلمة المرور</label>
                        <input type="password" id="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label" for="remember">تذكرني</label>
                    </div>

                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-primary btn-hover">تسجيل الدخول</button>
                    </div>

                    <div class="text-center">
                        <a href="{{ route('password.request') }}" class="link-hover">نسيت كلمة المرور؟</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
