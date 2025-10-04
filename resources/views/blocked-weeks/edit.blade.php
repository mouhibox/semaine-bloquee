@extends('layouts.app')

@section('title', 'تعديل أسبوع محجوز')

@section('content')
<div class="card">
    <div class="card-header">
        <h5>تعديل أسبوع محجوز</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('blocked-weeks.update', $blockedWeek) }}" method="POST" id="blockedWeekForm">
            @csrf
            @method('PUT')

            <!-- العنوان -->
            <div class="mb-3">
                <label for="title" class="form-label">عنوان الأسبوع <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('title') is-invalid @enderror"
                    name="title" id="title" value="{{ old('title', $blockedWeek->title) }}" required>
                @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- التواريخ -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="start_date" class="form-label">تاريخ البداية <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('start_date') is-invalid @enderror"
                        name="start_date" id="start_date" value="{{ old('start_date', $blockedWeek->start_date->format('Y-m-d')) }}" required>
                    @error('start_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="end_date" class="form-label">تاريخ النهاية <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('end_date') is-invalid @enderror"
                        name="end_date" id="end_date" value="{{ old('end_date', $blockedWeek->end_date->format('Y-m-d')) }}" required>
                    @error('end_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- الوصف -->
            <div class="mb-3">
                <label for="description" class="form-label">الوصف</label>
                <textarea class="form-control @error('description') is-invalid @enderror"
                    name="description" id="description" rows="3">{{ old('description', $blockedWeek->description) }}</textarea>
                @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- الأساتذة الفعالون -->
            <div class="mb-4">
                <label class="form-label fw-bold">الأساتذة الفعالون <span class="text-danger">*</span></label>
                <div class="border rounded p-3 bg-light">
                    @error('active_teachers')
                    <div class="alert alert-danger">{{ $message }}</div>
                    @enderror

                    @php
                    $activeTeacherIds = old('active_teachers', $blockedWeek->activeTeachers->pluck('id')->toArray());
                    @endphp

                    <div class="row">
                        @foreach($teachers as $teacher)
                        <div class="col-md-6 col-lg-4 mb-2">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox"
                                    name="active_teachers[]" value="{{ $teacher->id }}"
                                    id="active_teacher_{{ $teacher->id }}"
                                    {{ in_array($teacher->id, $activeTeacherIds) ? 'checked' : '' }}>
                                <label class="form-check-label" for="active_teacher_{{ $teacher->id }}">
                                    {{ $teacher->name }}
                                </label>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    @if($teachers->isEmpty())
                    <p class="text-muted mb-0">لا يوجد أساتذة متاحون</p>
                    @endif
                </div>
            </div>

            <!-- الأساتذة الاحتياطيون -->
            <div class="mb-4">
                <label class="form-label fw-bold">الأساتذة الاحتياطيون</label>
                <small class="text-muted d-block mb-2">يمكنك ترتيب الأساتذة حسب الأولوية</small>
                <div class="border rounded p-3 bg-light">
                    <div id="reserveTeachersContainer">
                        @php
                        $reserveTeacherIds = old('reserve_teachers', $blockedWeek->reserveTeachers->pluck('id')->toArray());
                        @endphp
                        @foreach($reserveTeacherIds as $teacherId)
                        <div class="reserve-teacher-item mb-2 p-2 bg-white rounded border">
                            <div class="d-flex align-items-center">
                                <span class="badge bg-secondary me-2 priority-badge">{{ $loop->iteration }}</span>
                                <select class="form-select form-select-sm flex-grow-1 reserve-teacher-select" name="reserve_teachers[]">
                                    <option value="">اختر أستاذ</option>
                                    @foreach($teachers as $teacher)
                                    <option value="{{ $teacher->id }}" {{ $teacher->id == $teacherId ? 'selected' : '' }}>
                                        {{ $teacher->name }}
                                    </option>
                                    @endforeach
                                </select>
                                <button type="button" class="btn btn-sm btn-danger ms-2 remove-reserve-teacher">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <button type="button" class="btn btn-sm btn-primary mt-2" id="addReserveTeacher">
                        <i class="fas fa-plus"></i> إضافة أستاذ احتياطي
                    </button>
                </div>
            </div>

            <!-- الحالة -->
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" name="is_active" id="is_active" value="1"
                    {{ old('is_active', $blockedWeek->is_active) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_active">نشط</label>
            </div>

            <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> تحديث</button>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const reserveContainer = document.getElementById('reserveTeachersContainer');
        const addButton = document.getElementById('addReserveTeacher');

        const teachers = JSON.parse('@json($teachers)'.replace(/&quot;/g, '"'));

        function createReserveTeacherItem() {
            const div = document.createElement('div');
            div.className = 'reserve-teacher-item mb-2 p-2 bg-white rounded border';
            const priority = reserveContainer.children.length + 1;
            div.innerHTML = `
                <div class="d-flex align-items-center">
                    <span class="badge bg-secondary me-2 priority-badge">${priority}</span>
                    <select class="form-select form-select-sm flex-grow-1 reserve-teacher-select" name="reserve_teachers[]">
                        <option value="">اختر أستاذ</option>
                        ${teachers.map(t => `<option value="${t.id}">${t.name}</option>`).join('')}
                    </select>
                    <button type="button" class="btn btn-sm btn-danger ms-2 remove-reserve-teacher">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;
            return div;
        }

        function updatePriorities() {
            const items = reserveContainer.querySelectorAll('.reserve-teacher-item');
            items.forEach((item, index) => {
                item.querySelector('.priority-badge').textContent = index + 1;
            });
        }

        addButton.addEventListener('click', function() {
            const item = createReserveTeacherItem();
            reserveContainer.appendChild(item);
            updatePriorities();
        });

        reserveContainer.addEventListener('click', function(e) {
            if (e.target.closest('.remove-reserve-teacher')) {
                e.target.closest('.reserve-teacher-item').remove();
                updatePriorities();
            }
        });

        updatePriorities();
    });
</script>
@endpush
@endsection