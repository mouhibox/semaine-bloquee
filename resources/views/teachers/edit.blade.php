@extends('layouts.app')

@section('title', 'تعديل معلم')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('teachers.update', $teacher) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">الاسم</label>
                <input type="text" class="form-control" id="name" name="name"
                    value="{{ old('name', $teacher->name) }}" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">البريد الإلكتروني</label>
                <input type="email" class="form-control" id="email" name="email"
                    value="{{ old('email', $teacher->email) }}">
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">الهاتف</label>
                <input type="text" class="form-control" id="phone" name="phone"
                    value="{{ old('phone', $teacher->phone) }}"
                    style="direction: ltr; text-align: left;">
            </div>


            <div class="mb-3">
                <label for="specialty" class="form-label">التخصص</label>
                <input type="text" class="form-control" id="specialty" name="specialty"
                    value="{{ old('specialty', $teacher->specialty) }}">
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" name="is_active" id="is_active"
                    {{ old('is_active', $teacher->is_active) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_active">نشط</label>
            </div>

            <button type="submit" class="btn btn-success">تحديث</button>
            <a href="{{ route('teachers.index') }}" class="btn btn-secondary">رجوع</a>
        </form>
    </div>
</div>
@endsection