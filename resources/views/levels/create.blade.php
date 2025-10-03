@extends('layouts.app')

@section('title', 'إضافة مستوى')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('levels.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">الاسم</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">الوصف</label>
                <textarea class="form-control" id="description" name="description"></textarea>
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" name="is_active" id="is_active" checked>
                <label class="form-check-label" for="is_active">نشط</label>
            </div>

            <button type="submit" class="btn btn-success">حفظ</button>
        </form>
    </div>
</div>
@endsection