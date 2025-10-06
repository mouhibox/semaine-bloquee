@extends('layouts.app')


@section('content')
    <div class="container">

        <h3 class="border-bottom mb-3"> أيام الأسبوع الحالي</h3>


        <!-- Date Filter Form -->
        <form method="GET" action="{{ route('weekly-schedule.index') }}" id="dateFilterForm" class="mb-3">
            <div class="row g-2 align-items-center">
                <div class="col-auto">
                    <label class="form-label fw-bold mb-0">من:</label>
                </div>
                <div class="col">

                    <input type="date"
                           name="start_date"
                           id="start_date"
                           value="{{ $startDate->format('Y-m-d') }}"
                           class="form-control"
                           onchange="updateEndDateAndSubmit()">

                </div>
                <div class="col-auto">
                    <label class="form-label fw-bold mb-0">إلى:</label>
                </div>
                <div class="col">

                    <input type="date"
                           name="end_date"
                           id="end_date"
                           value="{{ $endDate->format('Y-m-d') }}"
                           class="form-control"
                           onchange="submitDateForm()">

                </div>
            </div>
        </form>

        <!-- Schedule Form -->
        <form method="POST" action="{{ route('weekly-schedule.update') }}">
            @csrf

            <!-- Schedule Table -->
            <div class="card mb-3">
                <div class="card-header bg-secondary text-white">
                    <div class="row text-center fw-bold">
                        <div class="col-2"></div>
                        <div class="col">اليوم</div>
                        <div class="col">التاريخ</div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive" style="max-height: 220px; overflow-y: auto;">
                        <table class="table table-sm table-hover mb-0">
                            <tbody>
                            @foreach($schedules as $schedule)
                                <tr>
                                    <td class="text-center" style="width: 60px;">
                                        <input type="hidden" name="schedules[{{ $loop->index }}][date]"
                                               value="{{ $schedule->date->format('Y-m-d') }}">
                                        <input type="checkbox"
                                               class="form-check-input"
                                               name="schedules[{{ $loop->index }}][is_selected]"
                                               value="1"
                                            {{ $schedule->is_selected ? 'checked' : '' }}>
                                    </td>
                                    <td class="text-center">{{ $schedule->arabic_day_name }}</td>
                                    <td class="text-center">{{ $schedule->formatted_date }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Time Inputs -->
            <div class="card mb-3 bg-white">
                <div class="card-body">
                    <div class="row g-3 mb-3">
                        <div class="col-12">
                            <label class="form-label fw-bold">الفترة الصباحية</label>
                            <div class="row g-2">
                                <div class="col-auto">
                                    <small class="text-muted">من</small>
                                </div>
                                <div class="col">
                                    <input type="time"
                                           name="morning_start"
                                           value="{{ old('morning_start', '08:00') }}"
                                           class="form-control "
                                           required>
                                </div>
                                <div class="col-auto">
                                    <small class="text-muted">إلى</small>
                                </div>
                                <div class="col">
                                    <input type="time"
                                           name="morning_end"
                                           value="{{ old('morning_end','12:00') }}"
                                           class="form-control "
                                           required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold">الفترة المسائية</label>
                            <div class="row g-2">
                                <div class="col-auto">
                                    <small class="text-muted">من</small>
                                </div>
                                <div class="col">
                                    <input type="time"
                                           name="evening_start"
                                           value="{{ old('evening_start', '14:00') }}"
                                           class="form-control "
                                           required>
                                </div>
                                <div class="col-auto">
                                    <small class="text-muted">إلى</small>
                                </div>
                                <div class="col">
                                    <input type="time"
                                           name="evening_end"
                                           value="{{ old('evening_end', '18:00') }}"
                                           class="form-control "
                                           required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    موافق
                </button>
                <form action="{{ route('weekly-schedules.destroyAll') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger">
                        حذف جميع الجداول
                    </button>
                </form>
            </div>
        </form>

        <!-- Success Message -->
        @if(session('success'))
            <div class="alert alert-success mt-3" role="alert">
                ✓ {{ session('success') }}
            </div>
        @endif

        <!-- Error Messages -->
        @if($errors->any())
            <div class="alert alert-danger mt-3" role="alert">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
@push('scripts')
    <script>
        function updateEndDateAndSubmit() {
            const startDateInput = document.getElementById('start_date');
            const endDateInput = document.getElementById('end_date');

            if (startDateInput.value) {
                const startDate = new Date(startDateInput.value);
                startDate.setDate(startDate.getDate() + 5);

                const year = startDate.getFullYear();
                const month = String(startDate.getMonth() + 1).padStart(2, '0');
                const day = String(startDate.getDate()).padStart(2, '0');
                const formattedDate = `${year}-${month}-${day}`;

                endDateInput.value = formattedDate;

                // Auto submit form
                document.getElementById('dateFilterForm').submit();
            }
        }

        function submitDateForm() {
            document.getElementById('dateFilterForm').submit();
        }
    </script>
@endpush
