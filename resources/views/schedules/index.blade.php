@extends('layouts.app')

@section('title', 'الجداول الدراسية')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>الجداول الدراسية</h2>
    <a href="{{ route('schedules.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> إضافة جدول جديد
    </a>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if($schedules->count() > 0)
<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>الأسبوع المحجوز</th>
                <th>المستوى</th>
                <th>المادة</th>
                <th>الأستاذ</th>
                <th>الأستاذ الاحتياطي</th>
                <th>القاعـة</th>
                <th>الوقت</th>
                <th>إجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($schedules as $schedule)
            <tr>
                <td>{{ $schedule->blockedWeek->title }}</td>
                <td>{{ $schedule->level->name }}</td>
                <td>{{ $schedule->subject->name }}</td>
                <td>{{ $schedule->teacher->name }}</td>
                <td>{{ $schedule->reserveTeacher?->name ?? '-' }}</td>
                <td>{{ $schedule->room->name }}</td>
                <td>{{ $schedule->start_time }} - {{ $schedule->end_time }}</td>
                <td>
                    <div class="btn-group" role="group">
                        <a href="{{ route('schedules.edit', $schedule) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('schedules.destroy', $schedule) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-3">{{ $schedules->links() }}</div>

@else
<div class="text-center py-5">
    <i class="fas fa-calendar-alt fa-3x text-muted mb-3"></i>
    <p class="text-muted">لا توجد جداول دراسية</p>
    <a href="{{ route('schedules.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> إضافة جدول جديد
    </a>
</div>
@endif
@endsection