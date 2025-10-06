@extends('layouts.app')

@section('content')
    <div class="container schedule-container bg-white p-4 shadow">
        <h4 class="text-center mb-4 border-bottom pb-2">أيام الأسبوع المغلق</h4>

        @if(session('success'))
            <div class="alert alert-success text-center">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger text-center">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('schedules.store') }}">
            @csrf

            <div class="row mb-3 align-items-center">
                <div class="col-auto">
                    <label for="start_date" class="form-label mb-0">من:</label>
                </div>
                <div class="col-sm-4">
                    <input type="date" name="start_date" id="start_date" class="form-control"
                           value="{{ old('start_date', $startDate) }}"
                           required onChange="this.form.submit();">
                </div>

                <div class="col-auto">
                    <label for="end_date" class="form-label mb-0">إلى:</label>
                </div>
                <div class="col-sm-4">
                    <input type="date" name="end_date" id="end_date" class="form-control"
                           value="{{ old('end_date') }}"
                           readonly>
                </div>
            </div>

            <div class="table-responsive mb-4" style="max-height: 300px; overflow-y: auto;">
                <table class="table table-bordered table-striped align-middle text-center">
                    <thead class="table-primary sticky-top">
                    <tr>
                        <th style="width: 10%;"></th>
                        <th style="width: 40%;">اليوم</th>
                        <th style="width: 40%;">التاريخ</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($dates as $date)
                        @php
                            $carbonDate = \Carbon\Carbon::parse($date);
                            $isChecked = isset($currentSchedules[$date]);
                            $morning_start = $currentSchedules[$date]->morning_start ?? '08:00';
                            $morning_end = $currentSchedules[$date]->morning_end ?? '12:00';
                            $evening_start = $currentSchedules[$date]->evening_start ?? '14:00';
                            $evening_end = $currentSchedules[$date]->evening_end ?? '18:00';
                        @endphp
                        <tr>
                            <td>
                                <div class="form-check d-flex justify-content-center">
                                    <input type="checkbox" name="closed_days[]" value="{{ $date }}"
                                           class="form-check-input" {{ $isChecked ? 'checked' : '' }}>
                                </div>
                            </td>
                            <td>{{ $carbonDate->translatedFormat('l') }}</td>
                            <td>{{ $carbonDate->format('d/m/Y') }}</td>

                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <div class="row g-3 mb-4 align-items-center">
                <div class="col-3">
                    <label class="form-label mb-0">الفترة الصباحية:</label>
                </div>
                <div class="col-3">
                    <input type="time" name="morning_start" class="form-control"
                           value="{{ old('morning_start', $currentSchedules->first()?->morning_start ?? '08:00') }}">
                </div>
                <div class="col-1 text-center">إلى</div>
                <div class="col-3">
                    <input type="time" name="morning_end" class="form-control"
                           value="{{ old('morning_end', $currentSchedules->first()?->morning_end ?? '12:00') }}">
                </div>
            </div>

            <div class="row g-3 mb-4 align-items-center">
                <div class="col-3">
                    <label class="form-label mb-0">الفترة المسائية:</label>
                </div>
                <div class="col-3">
                    <input type="time" name="evening_start" class="form-control"
                           value="{{ old('evening_start', $currentSchedules->first()?->evening_start ?? '14:00') }}">
                </div>
                <div class="col-1 text-center">إلى</div>
                <div class="col-3">
                    <input type="time" name="evening_end" class="form-control"
                           value="{{ old('evening_end', $currentSchedules->first()?->evening_end ?? '18:00') }}">
                </div>
            </div>

            <div class="d-flex justify-content-center gap-3">
                <button type="submit" class="btn btn-primary px-4">موافق (Save)</button>
                <a href="#" class="btn btn-secondary px-4">غلق (Close)</a>
            </div>
        </form>
    </div>
@endsection
{{--@push('scripts')--}}
{{--    <script>--}}
{{--        document.addEventListener('DOMContentLoaded', function () {--}}
{{--            const startInput = document.getElementById('start_date');--}}
{{--            const endInput = document.getElementById('end_date');--}}

{{--            startInput.addEventListener('change', () => {--}}
{{--                const startDate = new Date(startInput.value);--}}
{{--                if (!startDate) return;--}}

{{--                const endDate = new Date(startDate);--}}
{{--                endDate.setDate(endDate.getDate() + 5); // Add 5 days--}}

{{--                // Format YYYY-MM-DD for input value--}}
{{--                const year = endDate.getFullYear();--}}
{{--                const month = String(endDate.getMonth() + 1).padStart(2, '0');--}}
{{--                const day = String(endDate.getDate()).padStart(2, '0');--}}

{{--                endInput.value = `${year}-${month}-${day}`;--}}
{{--            });--}}
{{--        });--}}
{{--    </script>--}}

{{--@endpush--}}
