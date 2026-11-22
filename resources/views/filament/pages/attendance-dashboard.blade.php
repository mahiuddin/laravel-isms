<x-filament-panels::page>
    <div class="space-y-6">

        @if ($errorMessage)
            <div class="rounded-lg bg-danger-50 p-4 text-danger-700 dark:bg-danger-400/10 dark:text-danger-400">
                {{ $errorMessage }}
            </div>
        @else

            {{-- Teacher Information --}}
            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
                <h2 class="text-lg font-bold">
                    {{ __('attendance.welcome') }}, {{ $teacherName }}
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    {{ __('attendance.teacher_description') }}
                </p>
            </div>

            {{-- Date and Session --}}
            <div class="grid grid-cols-1 gap-4 rounded-xl bg-white p-5 shadow-sm dark:bg-gray-900 md:grid-cols-2">

                <div>
                    <label class="mb-2 block text-sm font-medium">
                        {{ __('attendance.date') }}
                    </label>

                    <input
                        type="date"
                        wire:model.live="attendanceDate"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800"
                    >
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
                            {{ __('attendance.select_session') }}
                        </option>

                        @foreach ($attendanceSessions as $session)
                            <option value="{{ $session['id'] }}">
                                {{ $session['name'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>

            {{-- Assigned Classes --}}
            @forelse ($sections as $section)

                <div
                    wire:key="attendance-section-{{ $section['class_section_id'] }}"
                    class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10"
                >

                    {{-- Class Header --}}
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 p-4 dark:border-gray-700">

                        <div>
                            <h3 class="text-lg font-bold">
                                {{ $section['class_name'] }}
                                — {{ $section['section_name'] }}
                            </h3>

                            <p class="text-sm text-gray-500">
                                {{ $section['programme_name'] }}
                                | {{ $section['academic_year'] }}
                                | {{ $section['campus_name'] }}
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">

                            <span class="rounded-lg bg-gray-100 px-3 py-2 text-sm dark:bg-gray-800">
                                {{ $section['student_count'] }} {{ __('attendance.students') }}
                            </span>

                            @if ($section['sheet_status'] === 'submitted')
                                <span class="rounded-lg bg-success-50 px-3 py-2 text-sm font-semibold text-success-700 dark:bg-success-400/10 dark:text-success-400">
                                    {{ __('attendance.status.submitted') }}
                                </span>
                            @elseif ($section['sheet_status'] === 'draft')
                                <span class="rounded-lg bg-warning-50 px-3 py-2 text-sm font-semibold text-warning-700 dark:bg-warning-400/10 dark:text-warning-400">
                                    {{ __('attendance.status.draft') }}
                                </span>
                            @else
                                <span class="rounded-lg bg-gray-100 px-3 py-2 text-sm dark:bg-gray-800">
                                    {{ __('attendance.not_started') }}
                                </span>
                            @endif

                        </div>
                    </div>

                    @php
                        $sectionAttendance = $attendance[$section['class_section_id']] ?? [];

                        $attendanceCounts = collect($sectionAttendance)
                            ->pluck('status')
                            ->filter()
                            ->countBy();

                        $presentCount = $attendanceCounts->get('present', 0);
                        $absentCount = $attendanceCounts->get('absent', 0);
                        $lateCount = $attendanceCounts->get('late', 0);
                        $leaveCount = $attendanceCounts->get('leave', 0);

                        $unmarkedCount = max(
                            0,
                            $section['student_count']
                            - $presentCount
                            - $absentCount
                            - $lateCount
                            - $leaveCount
                        );
                    @endphp

                    {{-- Attendance Summary --}}
                    <div class="grid grid-cols-2 gap-3 p-4 sm:grid-cols-5">

                        <div class="rounded-lg bg-green-50 p-3 text-center dark:bg-green-950">
                            <div class="text-2xl font-bold text-green-700">
                                {{ $presentCount }}
                            </div>
                            <div class="text-sm text-green-700">
                                {{ __('attendance.status.present') }}
                            </div>
                        </div>

                        <div class="rounded-lg bg-red-50 p-3 text-center dark:bg-red-950">
                            <div class="text-2xl font-bold text-red-700">
                                {{ $absentCount }}
                            </div>
                            <div class="text-sm text-red-700">
                                {{ __('attendance.status.absent') }}
                            </div>
                        </div>

                        <div class="rounded-lg bg-yellow-50 p-3 text-center dark:bg-yellow-950">
                            <div class="text-2xl font-bold text-yellow-700">
                                {{ $lateCount }}
                            </div>
                            <div class="text-sm text-yellow-700">
                                {{ __('attendance.status.late') }}
                            </div>
                        </div>

                        <div class="rounded-lg bg-blue-50 p-3 text-center dark:bg-blue-950">
                            <div class="text-2xl font-bold text-blue-700">
                                {{ $leaveCount }}
                            </div>
                            <div class="text-sm text-blue-700">
                                {{ __('attendance.status.leave') }}
                            </div>
                        </div>

                        <div class="rounded-lg bg-gray-100 p-3 text-center dark:bg-gray-800">
                            <div class="text-2xl font-bold">
                                {{ $unmarkedCount }}
                            </div>
                            <div class="text-sm">
                                {{ __('attendance.unmarked') }}
                            </div>
                        </div>

                    </div>

                    {{-- Mark All Present --}}
                    @if ($section['sheet_status'] !== 'submitted')
                        <div class="flex justify-end border-b border-gray-200 p-4 dark:border-gray-700">
                            <x-filament::button
                                color="success"
                                icon="heroicon-o-check-circle"
                                wire:click="markAllPresent({{ $section['class_section_id'] }})"
                                :disabled="!$attendanceSessionId"
                            >
                                {{ __('attendance.mark_all_present') }}
                            </x-filament::button>
                        </div>
                    @endif

                    {{-- Student Table --}}
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">

                            <thead class="bg-gray-50 dark:bg-gray-800">
                                <tr>
                                    <th class="px-4 py-3 text-left">
                                        {{ __('attendance.roll') }}
                                    </th>
                                    <th class="px-4 py-3 text-left">
                                        {{ __('attendance.student_id') }}
                                    </th>
                                    <th class="px-4 py-3 text-left">
                                        {{ __('attendance.student_name') }}
                                    </th>
                                    <th class="px-4 py-3 text-left">
                                        {{ __('attendance.attendance_status') }}
                                    </th>
                                    <th class="px-4 py-3 text-left">
                                        {{ __('attendance.remarks') }}
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">

                                @forelse ($section['students'] as $student)

                                    <tr wire:key="attendance-student-{{ $student['class_enrolment_id'] }}">

                                        <td class="px-4 py-3">
                                            {{ $student['roll_number'] }}
                                        </td>

                                        <td class="px-4 py-3">
                                            {{ $student['student_code'] }}
                                        </td>

                                        <td class="px-4 py-3 font-medium">
                                            @if (app()->getLocale() === 'bn')
                                                {{ $student['name_bn'] ?: $student['name_en'] }}
                                            @else
                                                {{ $student['name_en'] ?: $student['name_bn'] }}
                                            @endif
                                        </td>

                                        <td class="min-w-52 px-4 py-3">

                                            @if ($section['sheet_status'] === 'submitted')

                                                @php
                                                    $studentStatus = $attendance[$section['class_section_id']][$student['class_enrolment_id']]['status'] ?? null;
                                                @endphp

                                                <span class="font-semibold">
                                                    {{ $studentStatus ? __('attendance.status.' . $studentStatus) : '-' }}
                                                </span>

                                            @else

                                                <select
                                                    wire:model="attendance.{{ $section['class_section_id'] }}.{{ $student['class_enrolment_id'] }}.status"
                                                    class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800"
                                                >
                                                    <option value="">
                                                        {{ __('attendance.select_status') }}
                                                    </option>
                                                    <option value="present">
                                                        {{ __('attendance.status.present') }}
                                                    </option>
                                                    <option value="absent">
                                                        {{ __('attendance.status.absent') }}
                                                    </option>
                                                    <option value="late">
                                                        {{ __('attendance.status.late') }}
                                                    </option>
                                                    <option value="leave">
                                                        {{ __('attendance.status.leave') }}
                                                    </option>
                                                </select>

                                            @endif

                                        </td>

                                        <td class="min-w-44 px-4 py-3">

                                            @if ($section['sheet_status'] !== 'submitted')
                                                <input
                                                    type="text"
                                                    wire:model="attendance.{{ $section['class_section_id'] }}.{{ $student['class_enrolment_id'] }}.remarks"
                                                    placeholder="{{ __('attendance.optional_remarks') }}"
                                                    class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800"
                                                >
                                            @else
                                                <span class="text-gray-500">
                                                    {{ $attendance[$section['class_section_id']][$student['class_enrolment_id']]['remarks'] ?? '-' }}
                                                </span>
                                            @endif

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                            {{ __('attendance.no_active_students') }}
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>
                        </table>
                    </div>

                    {{-- Actions --}}
                    @if ($section['sheet_status'] !== 'submitted' && $section['student_count'] > 0)

                        <div class="flex flex-wrap justify-end gap-3 border-t border-gray-200 p-4 dark:border-gray-700">

                            <x-filament::button
                                color="gray"
                                icon="heroicon-o-document"
                                wire:click="saveDraft({{ $section['class_section_id'] }})"
                                :disabled="!$attendanceSessionId"
                            >
                                {{ __('attendance.save_draft') }}
                            </x-filament::button>

                            <x-filament::button
                                color="success"
                                icon="heroicon-o-check-badge"
                                wire:click="submitAttendance({{ $section['class_section_id'] }})"
                                wire:confirm="{{ __('attendance.confirm_submit') }}"
                                :disabled="!$attendanceSessionId"
                            >
                                {{ __('attendance.submit_attendance') }}
                            </x-filament::button>

                        </div>

                    @endif

                    @if ($section['sheet_status'] === 'submitted' && $section['submitted_at'])
                        <div class="border-t border-gray-200 p-4 text-sm text-gray-500 dark:border-gray-700">
                            {{ __('attendance.submitted_at') }}: {{ $section['submitted_at'] }}
                        </div>
                    @endif

                </div>

            @empty

                <div class="rounded-xl bg-white p-8 text-center shadow-sm dark:bg-gray-900">
                    <h3 class="font-semibold">
                        {{ __('attendance.no_classes_assigned') }}
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        {{ __('attendance.no_class_assignments_message') }}
                    </p>
                </div>

            @endforelse

        @endif

    </div>
</x-filament-panels::page>