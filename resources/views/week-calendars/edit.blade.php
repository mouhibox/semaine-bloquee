@extends('layouts.app')

@section('title', 'تعديل جدول أسبوعي')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('week-calendars.update', $weekCalendar) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">الاسم</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ $weekCalendar->name }}" required>
            </div>

            <div class="mb-3">
                <label for="teacher_id" class="form-label">المعلم</label>
                <select class="form-select" name="teacher_id" required>
                    @foreach($teachers as $teacher)
                    <option value="{{ $teacher->id }}" {{ $weekCalendar->teacher_id == $teacher->id ? 'selected' : '' }}>
                        {{ $teacher->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="subject_id" class="form-label">المادة</label>
                <select class="form-select" name="subject_id" required>
                    @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}" {{ $weekCalendar->subject_id == $subject->id ? 'selected' : '' }}>
                        {{ $subject->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="level_id" class="form-label">المستوى</label>
                <select class="form-select" name="level_id" required>
                    @foreach($levels as $level)
                    <option value="{{ $level->id }}" {{ $weekCalendar->level_id == $level->id ? 'selected' : '' }}>
                        {{ $level->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="room_id" class="form-label">القاعة</label>
                <select class="form-select" name="room_id" required>
                    @foreach($rooms as $room)
                    <option value="{{ $room->id }}" {{ $weekCalendar->room_id == $room->id ? 'selected' : '' }}>
                        {{ $room->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" name="is_active" id="is_active" {{ $weekCalendar->is_active ? 'checked' : '' }}>
                <label class="form-check-label" for="is_active">نشط</label>
            </div>

            <button type="submit" class="btn btn-success">تحديث</button>
        </form>
    </div>
</div>
@endsection