@extends('layouts.app')

@section('title', 'معلومات الحساب')

@section('content')
    <div class="container">
        <h3 class="border-bottom mb-3"> معلومات الحساب</h3>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <p class="mb-2"><strong>الاسم:</strong> {{ $user->name }}</p>
        <p class="mb-2"><strong>البريد الإلكتروني:</strong> {{ $user->email }}</p>
        <p class="mb-0"><strong>تاريخ التسجيل:</strong> {{ $user->created_at->format('d/m/Y') }}</p>

        <h3 class="border-bottom my-3"> معلومات المؤسسة</h3>

        <p class="mb-2"><strong>الوزارة:</strong> {{ $institution->ministry ?? 'غير محدد' }}</p>
        <p class="mb-2"><strong>المندوبية الجهوية:</strong> {{ $institution->regional_delegation ?? 'غير محدد' }}</p>
        <p class="mb-2"><strong>المدينة:</strong> {{ $institution->city ?? 'غير محدد' }}</p>
        <p class="mb-2"><strong>اسم المؤسسة:</strong> {{ $institution->institution_name ?? 'غير محدد' }}</p>
        <p class="mb-2"><strong>المدير:</strong> {{ $institution->director_name ?? 'غير محدد' }}</p>
        <p class="mb-0"><strong>السنة الدراسية:</strong> {{ $institution->academic_year ?? 'غير محدد' }}</p>

    </div>

@endsection
