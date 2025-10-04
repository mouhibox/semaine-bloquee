@extends('layouts.app')

@section('title', 'تعديل الأستاذ')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4>تعديل الأستاذ: {{ $teacher->name }}</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('teachers.update', $teacher) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="uid" class="form-label">المعرف الوحيد <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('uid') is-invalid @enderror"
                            id="uid" name="uid" value="{{ old('uid', $teacher->uid) }}" required
                            placeholder="مثال: T00001">
                        @error('uid')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">أدخل معرف فريد للأستاذ</div>
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">الاسم الكامل <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                            id="name" name="name" value="{{ old('name', $teacher->name) }}" required>
                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">البريد الإلكتروني <span class="text-danger">*</span></label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                            id="email" name="email" value="{{ old('email', $teacher->email) }}" required>
                        @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">رقم الهاتف</label>
                        <input type="text" class="form-control @error('phone') is-invalid @enderror"
                            id="phone" name="phone" value="{{ old('phone', $teacher->phone) }}"
                            style="direction: ltr; text-align: left;">
                        @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="specialty" class="form-label">الاختصاص</label>
                        <input type="text" class="form-control @error('specialty') is-invalid @enderror"
                            id="specialty" name="specialty" value="{{ old('specialty', $teacher->specialty) }}"
                            placeholder="مثال: رياضيات، فيزياء، علوم حاسوب">
                        @error('specialty')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="grade" class="form-label">الرتبة</label>
                        <select class="form-select @error('grade') is-invalid @enderror" id="grade" name="grade">
                            <option value="">-- اختر الرتبة --</option>
                            <option value="أستاذ تعليم عالي" {{ old('grade', $teacher->grade) == 'أستاذ تعليم عالي' ? 'selected' : '' }}>أستاذ تعليم عالي</option>
                            <option value="أستاذ محاضر صنف أ" {{ old('grade', $teacher->grade) == 'أستاذ محاضر صنف أ' ? 'selected' : '' }}>أستاذ محاضر صنف أ</option>
                            <option value="أستاذ محاضر صنف ب" {{ old('grade', $teacher->grade) == 'أستاذ محاضر صنف ب' ? 'selected' : '' }}>أستاذ محاضر صنف ب</option>
                            <option value="أستاذ مساعد صنف أ" {{ old('grade', $teacher->grade) == 'أستاذ مساعد صنف أ' ? 'selected' : '' }}>أستاذ مساعد صنف أ</option>
                            <option value="أستاذ مساعد صنف ب" {{ old('grade', $teacher->grade) == 'أستاذ مساعد صنف ب' ? 'selected' : '' }}>أستاذ مساعد صنف ب</option>
                            <option value="أستاذ مساعد متعاقد" {{ old('grade', $teacher->grade) == 'أستاذ مساعد متعاقد' ? 'selected' : '' }}>أستاذ مساعد متعاقد</option>
                            <option value="تقني" {{ old('grade', $teacher->grade) == 'تقني' ? 'selected' : '' }}>تقني</option>
                        </select>
                        @error('grade')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="is_active"
                            name="is_active" value="1" {{ old('is_active', $teacher->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">
                            نشط
                        </label>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> تحديث
                        </button>
                        <a href="{{ route('teachers.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> رجوع
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection