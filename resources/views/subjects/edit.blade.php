@extends('layouts.app')

@section('title', 'تعديل مادة')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('subjects.update', $subject) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">الاسم</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ $subject->name }}" required>
            </div>

            <div class="mb-3">
                <label for="code" class="form-label">الرمز</label>
                <input type="text" class="form-control" id="code" name="code" value="{{ $subject->code }}" required>
            </div>

            <div class="mb-3">
                <label for="hours" class="form-label">عدد الساعات</label>
                <input type="number" class="form-control" id="hours" name="hours" value="{{ $subject->hours }}" min="0" required>
            </div>

            <div class="mb-3">
                <label for="teacher_id" class="form-label">المعلم</label>
                <select class="form-select" name="teacher_id" required>
                    @foreach($teachers as $teacher)
                    <option value="{{ $teacher->id }}" {{ $subject->teacher_id == $teacher->id ? 'selected' : '' }}>
                        {{ $teacher->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="level_id" class="form-label">المستوى</label>
                <select class="form-select" name="level_id" required>
                    @foreach($levels as $level)
                    <option value="{{ $level->id }}" {{ $subject->level_id == $level->id ? 'selected' : '' }}>
                        {{ $level->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" name="is_active" id="is_active" {{ $subject->is_active ? 'checked' : '' }}>
                <label class="form-check-label" for="is_active">نشط</label>
            </div>

            <button type="submit" class="btn btn-success">تحديث</button>
        </form>
    </div>
</div>
@endsection