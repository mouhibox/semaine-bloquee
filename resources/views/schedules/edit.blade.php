@extends('layouts.app')

@section('title', 'تعديل الجدول')

@section('content')
<h2>تعديل الجدول</h2>

@if ($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('schedules.update', $schedule) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>الأسبوع المحجوز</label>
        <select name="blocked_week_id" class="form-control">
            @foreach($blockedWeeks as $week)
            <option value="{{ $week->id }}" {{ $schedule->blocked_week_id == $week->id ? 'selected' : '' }}>{{ $week->title }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>المستوى</label>
        <select name="level_id" class="form-control">
            @foreach($levels as $level)
            <option value="{{ $level->id }}" {{ $schedule->level_id == $level->id ? 'selected' : '' }}>{{ $level->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>المادة</label>
        <select name="subject_id" class="form-control">
            @foreach($subjects as $subject)
            <option value="{{ $subject->id }}" {{ $schedule->subject_id == $subject->id ? 'selected' : '' }}>{{ $subject->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>الأستاذ</label>
        <select name="teacher_id" class="form-control">
            @foreach($teachers as $teacher)
            <option value="{{ $teacher->id }}" {{ $schedule->teacher_id == $teacher->id ? 'selected' : '' }}>{{ $teacher->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>الأستاذ الاحتياطي</label>
        <select name="reserve_teacher_id" class="form-control">
            <option value="">- اختر -</option>
            @foreach($teachers as $teacher)
            <option value="{{ $teacher->id }}" {{ $schedule->reserve_teacher_id == $teacher->id ? 'selected' : '' }}>{{ $teacher->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>القاعـة</label>
        <select name="room_id" class="form-control">
            @foreach($rooms as $room)
            <option value="{{ $room->id }}" {{ $schedule->room_id == $room->id ? 'selected' : '' }}>{{ $room->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>وقت البداية</label>
        <input type="time" name="start_time" class="form-control" value="{{ $schedule->start_time }}" required>
    </div>
    <div class="mb-3">
        <label>وقت النهاية</label>
        <input type="time" name="end_time" class="form-control" value="{{ $schedule->end_time }}" required>
    </div>

    <button type="submit" class="btn btn-primary"><i class="fas fa-edit"></i> تحديث الجدول</button>
</form>
@endsection