@extends('layouts.app')

@section('title', 'المستويات')

@section('content')
<div class="row mb-3">
    
    <div class="mb-4">
        <h2>المستويات</h2>
        <a href="{{ route('levels.create') }}" class="btn btn-primary mt-2">
            <i class="fas fa-plus"></i> إضافة مستوى جديد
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
                        <th>رمز المستوى</th>
                        <th>اسم المستوى</th>
                        <th>البيان</th>
                        <th>عدد الأقسام</th>
                        <th>الحالة</th>
                        <th>العمليات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($levels as $level)
                    <tr>
                        <td>{{ $level->id }}</td>
                        <td><span class="badge bg-primary">{{ $level->code }}</span></td>
                        <td>{{ $level->name }}</td>
                        <td>{{ $level->description ?? '-' }}</td>
                        <td><span class="badge bg-info">{{ $level->number_of_classes }}</span></td>
                        <td>
                            <span class="badge bg-{{ $level->is_active ? 'success' : 'danger' }}">
                                {{ $level->is_active ? 'نشط' : 'غير نشط' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('levels.edit', $level) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> تعديل
                            </a>
                            <form action="{{ route('levels.destroy', $level) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('هل أنت متأكد من حذف هذا المستوى؟')">
                                    <i class="fas fa-trash"></i> حذف
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">لا توجد بيانات</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $levels->links() }}
        </div>
    </div>
</div>
@endsection