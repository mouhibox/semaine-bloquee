@extends('layouts.app')

@section('title', 'الجداول الدراسية')

@section('content')
<div class="mb-4 ">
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
{{-- En-tête pour impression --}}


<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr>
                <th>الأسبوع المحجوز</th>
                <th>المستوى</th>
                <th>المادة</th>
                <th>الأستاذ</th>
                <th>الأستاذ الاحتياطي</th>
                <th>القاعـة</th>
                <th>الوقت</th>
                <th class="no-print">إجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($schedules as $schedule)
            <tr>
                <td>{{ $schedule->blockedWeek?->title ?? '-' }}</td>
                <td>{{ $schedule->level?->name ?? '-' }}</td>
                <td>{{ $schedule->subject?->name ?? '-' }}</td>
                <td>{{ $schedule->teacher?->name ?? '-' }}</td>
                <td>{{ $schedule->reserveTeacher?->name ?? '-' }}</td>
                <td>{{ $schedule->room?->name ?? '-' }}</td>
                <td>{{ $schedule->start_time }} - {{ $schedule->end_time }}</td>
                <td class="no-print">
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

    <!-- Bouton d'impression -->
    <button class="no-print btn btn-primary mt-3" onclick="window.print()">
        <i class="fas fa-print"></i> طباعة الجداول
    </button>
</div>

<div class="mt-3 no-print">{{ $schedules->links() }}</div>

@else
<div class="text-center py-5">
    <i class="fas fa-calendar-alt fa-3x text-muted mb-3"></i>
    <p class="text-muted">لا توجد جداول دراسية</p>
</div>
@endif

<!-- Styles spécifiques pour impression -->
<style>
    @media print {

        /* Cacher tout ce qui n’est pas nécessaire */
        .no-print,
        .btn,
        .pagination,
        .alert {
            display: none !important;
        }

        /* Table et lignes */
        .table-responsive {
            overflow: visible !important;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
            page-break-inside: auto;
        }

        th,
        td {
            border: 1px solid #000 !important;
            text-align: center;
            padding: 4px !important;
            font-size: 12px !important;
        }

        th {
            background-color: #f0f0f0 !important;
            -webkit-print-color-adjust: exact;
        }

        tr {
            background-color: #fff !important;
            page-break-inside: avoid;
            page-break-after: auto;
        }

        body {
            padding: 10px;
            font-size: 12px;
        }
    }
</style>
@endsection