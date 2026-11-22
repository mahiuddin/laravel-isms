
<x-filament-panels::page>
    <div class="space-y-6">

        {{-- Filters --}}
        <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-900">
            <h2 class="mb-4 text-lg font-semibold">{{ __('attendance.report_filters') }}</h2>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('attendance.from_date') }}</label>
                    <input
                        type="date"
                        wire:model.live="dateFrom"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800"
                    >
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('attendance.to_date') }}</label>
                    <input
                        type="date"
                        wire:model.live="dateTo"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800"
                    >
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('attendance.class_section') }}</label>
                    <select
                        wire:model.live="classSectionId"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800"
                    >
                        <option value="">{{ __('attendance.all_assigned_classes') }}</option>

                        @foreach ($classSections as $id => $label)
                            <option value="{{ $id }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap gap-2">
                <button
                    type="button"
                    wire:click="resetFilters"
                    class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium dark:border-gray-600"
                >
                    {{ __('attendance.reset_filters') }}
                </button>

                <button
                    type="button"
                    wire:click="exportCsv"
                    wire:loading.attr="disabled"
                    class="rounded-lg bg-primary-600 px-4 py-2 text-sm font-medium text-white hover:bg-primary-500"
                >
                    {{ __('attendance.export_csv') }}
                </button>

                <button
                    type="button"
                    onclick="window.print()"
                    class="rounded-lg bg-gray-700 px-4 py-2 text-sm font-medium text-white hover:bg-gray-600"
                >
                    {{ __('attendance.print_report') }}
                </button>
            </div>
        </div>

        @if ($errorMessage)
            <div class="rounded-lg bg-danger-50 p-4 text-sm text-danger-700 dark:bg-danger-950 dark:text-danger-300">
                {{ $errorMessage }}
            </div>
        @endif

        {{-- Summary --}}
        <div class="grid grid-cols-2 gap-3 md:grid-cols-3 lg:grid-cols-6">
            @foreach ([
                __('attendance.summary.attendance_sheets') => $summary['sheets'] ?? 0,
                __('attendance.summary.students') => $summary['students'] ?? 0,
                __('attendance.status.present') => $summary['present'] ?? 0,
                __('attendance.status.absent') => $summary['absent'] ?? 0,
                __('attendance.status.late') => $summary['late'] ?? 0,
                __('attendance.status.leave') => $summary['leave'] ?? 0,
            ] as $label => $value)
                <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-900">
                    <div class="text-sm text-gray-500 dark:text-gray-400">
                        {{ $label }}
                    </div>
                    <div class="mt-2 text-2xl font-bold">
                        {{ $value }}
                    </div>
                </div>
            @endforeach
        </div>

        
        {{-- Date-wise attendance report --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-900">

            <div class="border-b border-gray-200 p-4 dark:border-gray-700">
                <h2 class="text-lg font-semibold">{{ __('attendance.date_wise_summary') }}</h2>
                <p class="mt-1 text-sm text-gray-500">
                    {{ __('attendance.date_wise_description') }}
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-600 dark:bg-gray-800 dark:text-gray-300">
                        <tr>
                            <th class="px-4 py-3">{{ __('attendance.date') }}</th>
                            <th class="px-4 py-3">{{ __('attendance.class') }}</th>
                            <th class="px-4 py-3">{{ __('attendance.section') }}</th>
                            <th class="px-4 py-3">{{ __('attendance.programme') }}</th>
                            <th class="px-4 py-3">{{ __('attendance.session') }}</th>
                            <th class="px-4 py-3 text-center">{{ __('attendance.status.present') }}</th>
                            <th class="px-4 py-3 text-center">{{ __('attendance.status.absent') }}</th>
                            <th class="px-4 py-3 text-center">{{ __('attendance.status.late') }}</th>
                            <th class="px-4 py-3 text-center">{{ __('attendance.status.leave') }}</th>
                            <th class="px-4 py-3 text-center">{{ __('attendance.total') }}</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse ($dailyRows as $row)
                            <tr>
                                <td class="px-4 py-3">{{ $row['date'] }}</td>
                                <td class="px-4 py-3">{{ $row['class'] }}</td>
                                <td class="px-4 py-3">{{ $row['section'] }}</td>
                                <td class="px-4 py-3">{{ $row['programme'] }}</td>
                                <td class="px-4 py-3">{{ $row['session'] }}</td>
                                <td class="px-4 py-3 text-center">{{ $row['present'] }}</td>
                                <td class="px-4 py-3 text-center">{{ $row['absent'] }}</td>
                                <td class="px-4 py-3 text-center">{{ $row['late'] }}</td>
                                <td class="px-4 py-3 text-center">{{ $row['leave'] }}</td>
                                <td class="px-4 py-3 text-center font-semibold">{{ $row['total'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="px-4 py-8 text-center text-gray-500">
                                    {{ __('attendance.no_daily_records') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        
        {{-- Individual student attendance timeline --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-900">

            <div class="border-b border-gray-200 p-4 dark:border-gray-700">
                <h2 class="text-lg font-semibold">{{ __('attendance.individual_student_attendance') }}</h2>
                <p class="mt-1 text-sm text-gray-500">
                    {{ __('attendance.select_student_description') }}
                </p>
            </div>

            <div class="p-4">
                <label class="mb-2 block text-sm font-medium">
                    {{ __('attendance.select_student') }}
                </label>

                <select
                    wire:model.live="selectedStudentId"
                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 md:max-w-lg"
                >
                    <option value="">{{ __('attendance.choose_student') }}</option>

                    @foreach ($studentOptions as $id => $student)
                        <option value="{{ $id }}">
                            {{ $student['name'] }}
                            @if ($student['code'])
                                — {{ $student['code'] }}
                            @endif
                        </option>
                    @endforeach
                </select>
            </div>

            @if ($selectedStudentId)
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-50 text-xs uppercase text-gray-600 dark:bg-gray-800 dark:text-gray-300">
                            <tr>
                                <th class="px-4 py-3">{{ __('attendance.date') }}</th>
                                <th class="px-4 py-3">{{ __('attendance.class') }}</th>
                                <th class="px-4 py-3">{{ __('attendance.section') }}</th>
                                <th class="px-4 py-3">{{ __('attendance.programme') }}</th>
                                <th class="px-4 py-3">{{ __('attendance.session') }}</th>
                                <th class="px-4 py-3">{{ __('attendance.status_label') }}</th>
                                <th class="px-4 py-3">{{ __('attendance.remarks') }}</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse ($studentTimeline as $item)
                                <tr>
                                    <td class="px-4 py-3">{{ $item['date'] }}</td>
                                    <td class="px-4 py-3">{{ $item['class'] }}</td>
                                    <td class="px-4 py-3">{{ $item['section'] }}</td>
                                    <td class="px-4 py-3">{{ $item['programme'] }}</td>
                                    <td class="px-4 py-3">{{ $item['session'] }}</td>
                                    <td class="px-4 py-3">
                                        <span class="font-semibold">
                                            {{ __('attendance.status.' . $item['status']) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">{{ $item['remarks'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                        {{ __('attendance.no_student_history') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif
        </div>



        {{-- Student-wise report --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-900">
            <div class="border-b border-gray-200 p-4 dark:border-gray-700">
                <h2 class="text-lg font-semibold">{{ __('attendance.student_wise_report') }}</h2>
                <p class="mt-1 text-sm text-gray-500">
                    {{ __('attendance.attendance_rate_explanation') }}
                    {{ __('attendance.submitted_sheets_only') }}
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-600 dark:bg-gray-800 dark:text-gray-300">
                        <tr>
                            <th class="px-4 py-3">{{ __('attendance.class') }}</th>
                            <th class="px-4 py-3">{{ __('attendance.section') }}</th>
                            <th class="px-4 py-3">{{ __('attendance.roll') }}</th>
                            <th class="px-4 py-3">{{ __('attendance.student_id') }}</th>
                            <th class="px-4 py-3">{{ __('attendance.student_name') }}</th>
                            <th class="px-4 py-3 text-center">{{ __('attendance.status.present') }}</th>
                            <th class="px-4 py-3 text-center">{{ __('attendance.status.absent') }}</th>
                            <th class="px-4 py-3 text-center">{{ __('attendance.status.late') }}</th>
                            <th class="px-4 py-3 text-center">{{ __('attendance.status.leave') }}</th>
                            <th class="px-4 py-3 text-center">{{ __('attendance.total') }}</th>
                            <th class="px-4 py-3 text-center">{{ __('attendance.attendance_percentage') }}</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse ($reportRows as $row)
                            <tr>
                                <td class="px-4 py-3">{{ $row['class'] }}</td>
                                <td class="px-4 py-3">{{ $row['section'] }}</td>
                                <td class="px-4 py-3">{{ $row['roll_number'] }}</td>
                                <td class="px-4 py-3">{{ $row['student_code'] }}</td>
                                <td class="px-4 py-3 font-medium">{{ $row['student_name'] }}</td>
                                <td class="px-4 py-3 text-center">{{ $row['present'] }}</td>
                                <td class="px-4 py-3 text-center">{{ $row['absent'] }}</td>
                                <td class="px-4 py-3 text-center">{{ $row['late'] }}</td>
                                <td class="px-4 py-3 text-center">{{ $row['leave'] }}</td>
                                <td class="px-4 py-3 text-center font-semibold">{{ $row['total'] }}</td>
                                <td class="px-4 py-3 text-center font-semibold">
                                    {{ number_format($row['attendance_percentage'], 2) }}%
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="px-4 py-8 text-center text-gray-500">
                                    {{ __('attendance.no_submitted_records') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <style>
        @media print {
            .fi-sidebar,
            .fi-topbar,
            .fi-header,
            button,
            input,
            select {
                display: none !important;
            }

            .fi-main {
                margin: 0 !important;
                padding: 0 !important;
            }

            body {
                background: white !important;
            }
        }
    </style>
</x-filament-panels::page>
