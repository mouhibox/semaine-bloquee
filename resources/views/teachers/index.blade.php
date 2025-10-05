@extends('layouts.app')

@section('title', 'الأساتذة')

@section('content')
<div class="row mb-3">
    <div class="mb-4">
        <h2>الأساتذة</h2>
        <a href="{{ route('teachers.create') }}" class="btn btn-primary mt-2">
            <i class="fas fa-plus"></i> إضافة أستاذ جديد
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
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>المعرف</th>
                        <th>الاسم</th>
                        <th>البريد الإلكتروني</th>
                        <th>الهاتف</th>
                        <th>الاختصاص</th>
                        <th>الرتبة</th>
                        <th>الحالة</th>
                        <th>العمليات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($teachers as $teacher)
                    <tr>
                        <td>{{ $teacher->id }}</td>
                        <td><span class="badge bg-info">{{ $teacher->uid }}</span></td>
                        <td>{{ $teacher->name }}</td>
                        <td>{{ $teacher->email }}</td>
                        <td style="direction: ltr; text-align: left;">{{ $teacher->phone ?? '-' }}</td>
                        <td>{{ $teacher->specialty ?? '-' }}</td>
                        <td>
                            @if($teacher->grade)
                            <small>{{ $teacher->grade }}</small>
                            @else
                            -
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-{{ $teacher->is_active ? 'success' : 'danger' }}">
                                {{ $teacher->is_active ? 'نشط' : 'غير نشط' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('teachers.edit', $teacher) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> تعديل
                            </a>
                            <form action="{{ route('teachers.destroy', $teacher) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('هل أنت متأكد من حذف هذا الأستاذ؟')">
                                    <i class="fas fa-trash"></i> حذف
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center">لا توجد بيانات</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $teachers->links() }}
        </div>
    </div>
</div>
@endsection