@extends('layouts.login')

@section('title', 'نسيت كلمة المرور')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="card shadow p-4" style="max-width: 400px; width: 100%;">
        <h4 class="text-center mb-3">نسيت كلمة المرور</h4>

        @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">البريد الإلكتروني</label>
                <input type="email" name="email" class="form-control" required autofocus>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary">إرسال رابط إعادة التعيين</button>
            </div>
        </form>
    </div>
</div>
@endsection