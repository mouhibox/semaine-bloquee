@extends('layouts.app')

@section('title', 'إضافة جدول جديد')

@section('content')
<h2>إضافة جدول جديد</h2>

@if ($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('schedules.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>الأسبوع المحجوز</label>
        <select name="blocked_week_id" class="form-control">
            @foreach($blockedWeeks as $week)
            <option value="{{ $week->id }}">{{ $week->title }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>المستوى</label>
        <select name="level_id" class="form-control">
            @foreach($levels as $level)
            <option value="{{ $level->id }}">{{ $level->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>المادة</label>
        <select name="subject_id" class="form-control">
            @foreach($subjects as $subject)
            <option value="{{ $subject->id }}">{{ $subject->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>الأستاذ</label>
        <select name="teacher_id" class="form-control">
            @foreach($teachers as $teacher)
            <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>الأستاذ الاحتياطي</label>
        <select name="reserve_teacher_id" class="form-control">
            <option value="">- اختر -</option>
            @foreach($teachers as $teacher)
            <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>القاعـة</label>
        <select name="room_id" class="form-control">
            @foreach($rooms as $room)
            <option value="{{ $room->id }}">{{ $room->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>وقت البداية</label>
        <input type="time" name="start_time" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>وقت النهاية</label>
        <input type="time" name="end_time" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> إضافة جدول</button>
</form>
@endsection