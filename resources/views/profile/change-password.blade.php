@extends('layouts.app')

@section('title', 'تغيير كلمة المرور')

@section('content')
    <div class="container">
        <h1 class="border-bottom mb-3">تغيير كلمة المرور</h1>
        <div class="col-md-6 col-sm-12">

            {{-- تنبيه عام للأخطاء --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    يرجى تصحيح الأخطاء أدناه
                </div>
            @endif

            <form action="{{ route('password.change') }}" method="POST">
                @csrf
                {{-- كلمة المرور الحالية --}}
                <div class="mb-3">
                    <label>كلمة المرور الحالية</label>
                    <input type="password"
                           name="current_password"
                           class="form-control @error('current_password') is-invalid @enderror"
                           required>
                    @error('current_password')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- كلمة المرور الجديدة --}}
                <div class="mb-3">
                    <label>كلمة المرور الجديدة</label>
                    <input type="password"
                           name="new_password"
                           class="form-control @error('new_password') is-invalid @enderror"
                           required>
                    @error('new_password')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- تأكيد كلمة المرور الجديدة --}}
                <div class="mb-3">
                    <label>تأكيد كلمة المرور الجديدة</label>
                    <input type="password"
                           name="new_password_confirmation"
                           class="form-control @error('new_password_confirmation') is-invalid @enderror"
                           required>
                    @error('new_password_confirmation')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">تغيير كلمة المرور</button>
            </form>
        </div>
    </div>
@endsection
