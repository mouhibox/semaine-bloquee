@extends('layouts.app')

@section('title', 'تعديل قاعة')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('rooms.update', $room) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">الاسم</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ $room->name }}" required>
            </div>

            <div class="mb-3">
                <label for="code" class="form-label">الرمز</label>
                <input type="text" class="form-control" id="code" name="code" value="{{ $room->code }}" required>
            </div>

            <div class="mb-3">
                <label for="capacity" class="form-label">السعة</label>
                <input type="number" class="form-control" id="capacity" name="capacity" value="{{ $room->capacity }}" min="0" required>
            </div>

            <div class="mb-3">
                <label for="location" class="form-label">الموقع</label>
                <input type="text" class="form-control" id="location" name="location" value="{{ $room->location }}">
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" name="is_active" id="is_active" {{ $room->is_active ? 'checked' : '' }}>
                <label class="form-check-label" for="is_active">نشط</label>
            </div>

            <button type="submit" class="btn btn-success">تحديث</button>
        </form>
    </div>
</div>
@endsection