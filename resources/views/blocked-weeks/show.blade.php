@extends('layouts.app')

@section('title', 'تفاصيل الأسبوع المحجوز')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5>تفاصيل الأسبوع المحجوز</h5>
        <a href="{{ route('blocked-weeks.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> العودة
        </a>
    </div>
    <div class="card-body">

        <div class="mb-3">
            <h6>العنوان:</h6>
            <p>{{ $blockedWeek->title }}</p>
        </div>

        <div class="mb-3">
            <h6>الوصف:</h6>
            <p>{{ $blockedWeek->description ?? '-' }}</p>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <h6>تاريخ البداية:</h6>
                <p>{{ $blockedWeek->start_date->format('Y-m-d') }}</p>
            </div>
            <div class="col-md-6">
                <h6>تاريخ النهاية:</h6>
                <p>{{ $blockedWeek->end_date->format('Y-m-d') }}</p>
            </div>
        </div>

        <div class="mb-3">
            <h6>الأساتذة الفعالون:</h6>
            @if($blockedWeek->activeTeachers->count() > 0)
            <div class="d-flex flex-wrap gap-1">
                @foreach($blockedWeek->activeTeachers as $teacher)
                <span class="badge bg-primary">{{ $teacher->name }}</span>
                @endforeach
            </div>
            @else
            <span class="text-muted">لا يوجد</span>
            @endif
        </div>

        <div class="mb-3">
            <h6>الأساتذة الاحتياطيون:</h6>
            @if($blockedWeek->reserveTeachers->count() > 0)
            <div class="d-flex flex-wrap gap-1">
                @foreach($blockedWeek->reserveTeachers as $teacher)
                <span class="badge bg-info">{{ $teacher->pivot->priority }}. {{ $teacher->name }}</span>
                @endforeach
            </div>
            @else
            <span class="text-muted">لا يوجد</span>
            @endif
        </div>

        <div class="mb-3">
            <h6>الحالة:</h6>
            @if($blockedWeek->is_active)
            <span class="badge bg-success">نشط</span>
            @else
            <span class="badge bg-secondary">غير نشط</span>
            @endif
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('blocked-weeks.edit', $blockedWeek) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> تعديل
            </a>
            <form action="{{ route('blocked-weeks.destroy', $blockedWeek) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash"></i> حذف
                </button>
            </form>
        </div>

    </div>
</div>
@endsection