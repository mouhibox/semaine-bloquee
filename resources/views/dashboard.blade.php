@extends('layouts.app')

@section('title', 'لوحة التحكم')

@section('content')
<h2 class="mb-4">لوحة التحكم</h2>

@php
$entities = [
'المستويات' => $levels,
'الأساتذة' => $teachers,
'القاعات' => $rooms,
'المواد' => $subjects,
'الجداول الأسبوعية' => $blockedWeeks,
'الجداول الدراسية' => $schedules, {{-- new --}}
];

$colors = ['primary','success','warning','danger','info','secondary'];

$links = [
route('levels.index'),
route('teachers.index'),
route('rooms.index'),
route('subjects.index'),
route('blocked-weeks.index'),
route('schedules.index'), {{-- new --}}
];
@endphp

<div class="row g-3">
    @foreach(array_values($entities) as $i => $data)
    @php $name = array_keys($entities)[$i]; @endphp
    <div class="col-md-3">
        <div class="card text-white bg-{{ $colors[$i] }}">
            <div class="card-body">
                <h5 class="card-title">{{ $name }}</h5>
                <p class="card-text display-6">{{ $data['total'] }}</p>
                <p class="mb-1">
                    <span class="badge bg-light text-dark">نشط: {{ $data['active'] }}</span>
                    <span class="badge bg-light text-dark">غير نشط: {{ $data['inactive'] }}</span>
                </p>
                <a href="{{ $links[$i] }}" class="btn btn-light btn-sm">عرض الكل</a>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection