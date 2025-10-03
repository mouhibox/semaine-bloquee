@extends('layouts.app')

@section('title', 'الجداول الأسبوعية')

@section('content')
<div class="row mb-3">
    <div class="col">
        <h2>الجداول الأسبوعية</h2>
    </div>
    <div class="col text-start">
        <a href="{{ route('week-calendars.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> إضافة جدول جديد
        </a>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>الاسم</th>
                    <th>المعلم</th>
                    <th>المادة</th>
                    <th>المستوى</th>
                    <th>القاعة</th>
                    <th>الحالة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($weekCalendars as $calendar)
                <tr>
                    <td>{{ $calendar->id }}</td>
                    <td>{{ $calendar->name }}</td>
                    <td>{{ $calendar->teacher->name }}</td>
                    <td>{{ $calendar->subject->name }}</td>
                    <td>{{ $calendar->level->name }}</td>
                    <td>{{ $calendar->room->name }}</td>
                    <td>
                        <span class="badge bg-{{ $calendar->is_active ? 'success' : 'danger' }}">
                            {{ $calendar->is_active ? 'نشط' : 'غير نشط' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('week-calendars.edit', $calendar) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i> تعديل
                        </a>
                        <form action="{{ route('week-calendars.destroy', $calendar) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">
                                <i class="fas fa-trash"></i> حذف
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center">لا توجد بيانات</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-3">
            {{ $weekCalendars->links() }}
        </div>
    </div>
</div>
@endsection