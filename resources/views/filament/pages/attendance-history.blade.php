<x-filament-panels::page>

    <div class="space-y-6">

        @if ($errorMessage)
            <div class="rounded-lg bg-red-50 p-4 text-sm text-red-700 dark:bg-red-950 dark:text-red-300">
                {{ $errorMessage }}
            </div>
        @endif

        {{-- Filters --}}
        <div class="grid grid-cols-1 gap-4 rounded-xl bg-white p-5 shadow-sm dark:bg-gray-900 md:grid-cols-2 lg:grid-cols-4">

            <div>
                <label class="mb-2 block text-sm font-medium">
                    {{ __('attendance.from_date') }}
                </label>
                <input
                    type="date"
                    wire:model.live="dateFrom"
                    class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium">
                    {{ __('attendance.to_date') }}
                </label>
                <input
                    type="date"
                    wire:model.live="dateTo"
                    class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium">
                    {{ __('attendance.class_section') }}
                </label>
                <select
                    wire:model.live="classSectionId"
                    class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800"
                >
                    <option value="">
                        {{ __('attendance.all_assigned_classes') }}
                    </option>

                    @foreach ($classSections as $section)
                        <option value="{{ $section['id'] }}">
                            {{ $section['label'] }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium">
                    {{ __('attendance.session') }}
                </label>
                <select
                    wire:model.live="attendanceSessionId"
                    class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800"
                >
                    <option value="">
                        {{ __('attendance.all_sessions') }}
                    </option>

                    @foreach ($sessions as $session)
                        <option value="{{ $session['id'] }}">
                            {{ $session['name'] }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2 lg:col-span-4">
                <button
                    type="button"
                    wire:click="resetFilters"
                    class="rounded-lg bg-gray-100 px-4 py-2 text-sm font-medium hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700"
                >
                    {{ __('attendance.reset_filters') }}
                </button>
            </div>

        </div>

        {{-- History table --}}
        <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">

            <div class="border-b border-gray-200 p-4 dark:border-gray-700">
                <h2 class="text-lg font-bold">
                    {{ __('attendance.attendance_records') }}
                </h2>

                <p class="text-sm text-gray-500">
                    {{ __('attendance.latest_records', ['count' => count($sheets)]) }}
                </p>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-sm">

                    <thead class="bg-gray-50 dark:bg-gray-800">
                        <tr>
                            <th class="px-4 py-3 text-left">{{ __('attendance.date') }}</th>
                            <th class="px-4 py-3 text-left">{{ __('attendance.class') }}</th>
                            <th class="px-4 py-3 text-left">{{ __('attendance.programme') }}</th>
                            <th class="px-4 py-3 text-left">{{ __('attendance.academic_year') }}</th>
                            <th class="px-4 py-3 text-left">{{ __('attendance.session') }}</th>
                            <th class="px-4 py-3 text-center">{{ __('attendance.status.present') }}</th>
                            <th class="px-4 py-3 text-center">{{ __('attendance.status.absent') }}</th>
                            <th class="px-4 py-3 text-center">{{ __('attendance.status.late') }}</th>
                            <th class="px-4 py-3 text-center">{{ __('attendance.status.leave') }}</th>
                            <th class="px-4 py-3 text-center">{{ __('attendance.total') }}</th>
                            <th class="px-4 py-3 text-center">{{ __('attendance.status_label') }}</th>
                            <th class="px-4 py-3 text-center">{{ __('attendance.action') }}</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">

                        @forelse ($sheets as $sheet)
                            <tr>
                                <td class="whitespace-nowrap px-4 py-3">
                                    {{ $sheet['date'] }}
                                </td>

                                <td class="px-4 py-3">
                                    <div class="font-medium">
                                        {{ $sheet['class'] }} — {{ $sheet['section'] }}
                                    </div>
                                </td>

                                <td class="px-4 py-3">
                                    {{ $sheet['programme'] }}
                                </td>

                                <td class="px-4 py-3">
                                    {{ $sheet['academic_year'] }}
                                </td>

                                <td class="px-4 py-3">
                                    {{ $sheet['session'] }}
                                </td>

                                <td class="px-4 py-3 text-center text-green-600">
                                    {{ $sheet['present'] }}
                                </td>

                                <td class="px-4 py-3 text-center text-red-600">
                                    {{ $sheet['absent'] }}
                                </td>

                                <td class="px-4 py-3 text-center text-yellow-600">
                                    {{ $sheet['late'] }}
                                </td>

                                <td class="px-4 py-3 text-center text-blue-600">
                                    {{ $sheet['leave'] }}
                                </td>

                                <td class="px-4 py-3 text-center font-semibold">
                                    {{ $sheet['total'] }}
                                </td>

                                <td class="px-4 py-3 text-center">
                                    @if ($sheet['status'] === 'submitted')
                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                            {{ __('attendance.status.submitted') }}
                                        </span>
                                    @else
                                        <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-medium text-yellow-700">
                                            {{ __('attendance.status.draft') }}
                                        </span>
                                    @endif
                                </td>

                                <td class="px-4 py-3 text-center">
                                    <button
                                        type="button"
                                        wire:click="viewDetails({{ $sheet['id'] }})"
                                        class="rounded-lg bg-primary-600 px-3 py-2 text-xs font-medium text-white hover:bg-primary-500"
                                    >
                                        {{ __('attendance.view_details') }}
                                    </button>
                                </td>
                            </tr>

                            @if ($selectedSheetId === $sheet['id'])
                                <tr>
                                    <td colspan="12" class="bg-gray-50 p-4 dark:bg-gray-800">

                                        <div class="mb-4 flex items-center justify-between">
                                            <h3 class="font-bold">
                                                {{ __('attendance.individual_student_attendance') }}
                                            </h3>

                                            <button
                                                type="button"
                                                wire:click="closeDetails"
                                                class="rounded-lg bg-gray-200 px-3 py-2 text-sm dark:bg-gray-700"
                                            >
                                                {{ __('attendance.close') }}
                                            </button>
                                        </div>

                                        <div class="overflow-x-auto">
                                            <table class="w-full text-sm">
                                                <thead>
                                                    <tr class="border-b dark:border-gray-700">
                                                        <th class="px-3 py-2 text-left">{{ __('attendance.roll') }}</th>
                                                        <th class="px-3 py-2 text-left">{{ __('attendance.student_id') }}</th>
                                                        <th class="px-3 py-2 text-left">{{ __('attendance.student_name') }}</th>
                                                        <th class="px-3 py-2 text-left">{{ __('attendance.status_label') }}</th>
                                                        <th class="px-3 py-2 text-left">{{ __('attendance.remarks') }}</th>
                                                        <th class="px-3 py-2 text-left">{{ __('attendance.marked_at') }}</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    @forelse ($selectedRecords as $record)
                                                        <tr class="border-b dark:border-gray-700">
                                                            <td class="px-3 py-2">
                                                                {{ $record['roll_number'] }}
                                                            </td>

                                                            <td class="px-3 py-2">
                                                                {{ $record['student_code'] }}
                                                            </td>

                                                            <td class="px-3 py-2">
                                                                {{ $record['student_name'] }}
                                                            </td>

                                                            <td class="px-3 py-2">
                                                                {{ __('attendance.status.' . $record['status']) }}
                                                            </td>

                                                            <td class="px-3 py-2">
                                                                {{ $record['remarks'] ?: '—' }}
                                                            </td>

                                                            <td class="px-3 py-2">
                                                                {{ $record['marked_at'] ?: '—' }}
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="6" class="px-3 py-4 text-center text-gray-500">
                                                                {{ __('attendance.no_attendance_details') }}
                                                            </td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>

                                    </td>
                                </tr>
                            @endif

                        @empty
                            <tr>
                                <td colspan="12" class="px-4 py-10 text-center text-gray-500">
                                    {{ __('attendance.no_attendance_records') }}
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>

            </div>
        </div>

    </div>

</x-filament-panels::page>
