@extends('layouts.app')

@section('title', 'الأسابيع المحجوزة')

@section('content')
<div class="mb-4">
    <h2>الأسابيع المحجوزة</h2>
    <a href="{{ route('blocked-weeks.create') }}" class="btn btn-primary mt-2">
        <i class="fas fa-plus"></i> إضافة أسبوع محجوز
    </a>
</div>



@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card">
    <div class="card-body">
        @if($blockedWeeks->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>العنوان</th>
                        <th>تاريخ البداية</th>
                        <th>تاريخ النهاية</th>
                        <th>الأساتذة الفعالون</th>
                        <th>الأساتذة الاحتياطيون</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($blockedWeeks as $week)
                    <tr>
                        <td>
                            <strong>{{ $week->title }}</strong>
                            @if($week->description)
                            <br><small class="text-muted">{{ Str::limit($week->description, 50) }}</small>
                            @endif
                        </td>
                        <td>{{ $week->start_date->format('Y-m-d') }}</td>
                        <td>{{ $week->end_date->format('Y-m-d') }}</td>
                        <td>
                            @if($week->activeTeachers->count() > 0)
                            <div class="d-flex flex-wrap gap-1">
                                @foreach($week->activeTeachers->take(3) as $teacher)
                                <span class="badge bg-primary">{{ $teacher->name }}</span>
                                @endforeach
                                @if($week->activeTeachers->count() > 3)
                                <span class="badge bg-secondary">+{{ $week->activeTeachers->count() - 3 }}</span>
                                @endif
                            </div>
                            @else
                            <span class="text-muted">لا يوجد</span>
                            @endif
                        </td>
                        <td>
                            @if($week->reserveTeachers->count() > 0)
                            <div class="d-flex flex-wrap gap-1">
                                @foreach($week->reserveTeachers->take(3) as $teacher)
                                <span class="badge bg-info">{{ $teacher->pivot->priority }}. {{ $teacher->name }}</span>
                                @endforeach
                                @if($week->reserveTeachers->count() > 3)
                                <span class="badge bg-secondary">+{{ $week->reserveTeachers->count() - 3 }}</span>
                                @endif
                            </div>
                            @else
                            <span class="text-muted">لا يوجد</span>
                            @endif
                        </td>
                        <td>
                            @if($week->is_active)
                            <span class="badge bg-success">نشط</span>
                            @else
                            <span class="badge bg-secondary">غير نشط</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('blocked-weeks.show', $week) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('blocked-weeks.edit', $week) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('blocked-weeks.destroy', $week) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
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

        <div class="mt-3">{{ $blockedWeeks->links() }}</div>
        @else
        <div class="text-center py-5">
            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
            <p class="text-muted">لا توجد أسابيع محجوزة</p>
            <a href="{{ route('blocked-weeks.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> إضافة أسبوع محجوز
            </a>
        </div>
        @endif
    </div>
</div>
@endsection