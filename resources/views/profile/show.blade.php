@extends('layouts.app')

@section('title', 'معلومات الحساب')

@section('content')
    <div class="container">
        <div class="container">
            <h1 class="border-bottom mb-3"> معلومات الحساب</h1>
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <p class="mb-2"><strong>الاسم:</strong> {{ $user->name }}</p>
            <p class="mb-2"><strong>البريد الإلكتروني:</strong> {{ $user->email }}</p>
            <p class="mb-0"><strong>تاريخ التسجيل:</strong> {{ $user->created_at->format('d/m/Y') }}</p>

        </div>
    </div>
@endsection
