<?php

namespace App\Filament\Pages;

use App\Models\AttendanceSheet;
use App\Models\ClassSection;
use App\Traits\HasAttendanceAccess;
use Filament\Pages\Page;
use Symfony\Component\HttpFoundation\StreamedResponse;
use UnitEnum;
use BackedEnum;

class AttendanceReports extends Page
{
    use HasAttendanceAccess;

    protected string $view = 'filament.pages.attendance-reports';

    public static function getNavigationGroup(): ?string
    {
        return __('attendance.navigation_group');
    }

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-chart-bar';

    public function getTitle(): string
    {
        return __('attendance.reports_title');
    }

    public static function getNavigationLabel(): string
    {
        return __('attendance.reports_title');
    }

    public ?int $selectedStudentId = null;

    public array $studentOptions = [];

    public array $studentTimeline = [];

    public ?string $dateFrom = null;

    public ?string $dateTo = null;

    public ?int $classSectionId = null;

    public array $classSections = [];

    public array $reportRows = [];

    public array $dailyRows = [];

    public array $summary = [];

    public string $errorMessage = '';

    public static function canAccess(): bool
    {
        // return (new self())->canAccessAttendanceModule();
        return (new self())->canViewAttendancePage(
            'View:AttendanceDashboard'
        );
    }

    public function mount(): void
    {
        $this->dateFrom = now()->startOfMonth()->toDateString();
        $this->dateTo = now()->toDateString();

        $this->loadClassSections();
        $this->loadReport();
    }

    public function updatedSelectedStudentId(): void
    {
        $this->loadStudentTimeline();
    }

    public function loadStudentTimeline(): void
    {
        $this->studentTimeline = [];

        if (! $this->selectedStudentId) {
            return;
        }

        $institutionId = $this->getAttendanceInstitutionId();
        $sectionIds = $this->getAssignedSectionIds();

        if (
            ! $this->dateFrom ||
            ! $this->dateTo ||
            $this->dateFrom > $this->dateTo
        ) {
            return;
        }

        if (
            $this->classSectionId &&
            ! in_array((int) $this->classSectionId, $sectionIds, true)
        ) {
            abort(403);
        }

        $sheets = AttendanceSheet::query()
            ->where('institution_id', $institutionId)
            ->whereIn('class_section_id', $sectionIds)
            ->where('status', 'submitted')
            ->whereBetween('attendance_date', [
                $this->dateFrom,
                $this->dateTo,
            ])
            ->when(
                $this->classSectionId,
                fn ($query) => $query->where(
                    'class_section_id',
                    $this->classSectionId
                )
            )
            ->whereHas(
                'records.classEnrolment.programmeEnrolment.studentEnrolment',
                function ($query) {
                    $query->where('student_id', $this->selectedStudentId);
                }
            )
            ->with([
                'classSection.classLevel.educationProgramme',
                'attendanceSession',
                'records.classEnrolment.programmeEnrolment.studentEnrolment.student',
            ])
            ->orderByDesc('attendance_date')
            ->get();

        foreach ($sheets as $sheet) {
            foreach ($sheet->records as $record) {
                $student = $record->classEnrolment
                    ?->programmeEnrolment
                    ?->studentEnrolment
                    ?->student;

                if (
                    ! $student ||
                    $student->id !== (int) $this->selectedStudentId
                ) {
                    continue;
                }

                $this->studentTimeline[] = [
                    'date' => $sheet->attendance_date->format('d M Y'),
                    'class' => $sheet->classSection?->classLevel?->name ?? '',
                    'section' => $sheet->classSection?->name ?? '',
                    'programme' => $sheet->classSection?->classLevel
                        ?->educationProgramme?->name ?? '',
                    'session' => $sheet->attendanceSession?->name ?? '',
                    'status' => $record->status,
                    'remarks' => $record->remarks ?? '',
                ];
            }
        }
    }

    protected function getAssignedSectionIds(): array
    {
        return $this->getAccessibleAttendanceSectionIds();
    }

    protected function getStudentDisplayName($student): string
    {
        if (app()->getLocale() === 'bn') {
            return $student->name_bn
                ?: ($student->name_en ?: __('attendance.unknown_student'));
        }

        return $student->name_en
            ?: ($student->name_bn ?: __('attendance.unknown_student'));
    }

    protected function loadClassSections(): void
    {
        $institutionId = $this->getAttendanceInstitutionId();
        $sectionIds = $this->getAssignedSectionIds();

        $this->classSections = ClassSection::query()
            ->where('institution_id', $institutionId)
            ->whereIn('id', $sectionIds)
            ->with(['classLevel.educationProgramme'])
            ->orderBy('id')
            ->get()
            ->mapWithKeys(fn ($section) => [
                $section->id => trim(
                    ($section->classLevel?->name ?? __('attendance.class_fallback'))
                    . ' - '
                    . ($section->name ?? __('attendance.section_fallback'))
                    . ' ('
                    . ($section->classLevel?->educationProgramme?->name ?? __('attendance.programme_fallback'))
                    . ')'
                ),
            ])
            ->all();
    }

    public function updatedDateFrom(): void
    {
        $this->loadReport();
    }

    public function updatedDateTo(): void
    {
        $this->loadReport();
    }

    public function updatedClassSectionId(): void
    {
        $this->loadReport();
    }

    public function resetFilters(): void
    {
        $this->dateFrom = now()->startOfMonth()->toDateString();
        $this->dateTo = now()->toDateString();
        $this->classSectionId = null;

        $this->loadReport();
    }

    public function loadReport(): void
    {
        $this->errorMessage = '';
        $this->reportRows = [];
        $this->dailyRows = [];
        $this->summary = [];

        $institutionId = $this->getAttendanceInstitutionId();
        $sectionIds = $this->getAssignedSectionIds();

        if (
            ! $this->dateFrom ||
            ! $this->dateTo ||
            $this->dateFrom > $this->dateTo
        ) {
            $this->errorMessage = __('attendance.invalid_date_range');
            return;
        }

        if (
            $this->classSectionId &&
            ! in_array((int) $this->classSectionId, $sectionIds, true)
        ) {
            abort(403);
        }

        $query = AttendanceSheet::query()
            ->where('institution_id', $institutionId)
            ->whereIn('class_section_id', $sectionIds)
            ->where('status', 'submitted')
            ->whereBetween('attendance_date', [
                $this->dateFrom,
                $this->dateTo,
            ])
            ->with([
                'classSection.classLevel.educationProgramme',
                'attendanceSession',
                'records.classEnrolment.programmeEnrolment.studentEnrolment.student',
            ])
            ->orderBy('attendance_date');

        if ($this->classSectionId) {
            $query->where('class_section_id', $this->classSectionId);
        }

        $sheets = $query->get();

        $students = [];
        $studentOptions = [];
        $daily = [];

        foreach ($sheets as $sheet) {
            $dateKey = $sheet->attendance_date->format('Y-m-d');

            $dailyKey = $sheet->id;

            $daily[$dailyKey] = [
                'date' => $dateKey,
                'class' => $sheet->classSection?->classLevel?->name ?? '',
                'section' => $sheet->classSection?->name ?? '',
                'programme' => $sheet->classSection?->classLevel
                    ?->educationProgramme?->name ?? '',
                'session' => $sheet->attendanceSession?->name ?? '',
                'present' => 0,
                'absent' => 0,
                'late' => 0,
                'leave' => 0,
                'total' => 0,
            ];

            foreach ($sheet->records as $record) {
                if (array_key_exists($record->status, $daily[$dailyKey])) {
                    $daily[$dailyKey][$record->status]++;
                    $daily[$dailyKey]['total']++;
                }

                $enrolment = $record->classEnrolment;

                $student = $enrolment?->programmeEnrolment
                    ?->studentEnrolment
                    ?->student;

                if ($student) {
                    $studentOptions[$student->id] = [
                        'name' => $this->getStudentDisplayName($student),
                        'code' => $student->student_code ?? '',
                    ];
                }

                if (! $enrolment || ! $student) {
                    continue;
                }

                $key = $enrolment->id;

                if (! isset($students[$key])) {
                    $students[$key] = [
                        'class' => $sheet->classSection?->classLevel?->name ?? '',
                        'section' => $sheet->classSection?->name ?? '',
                        'programme' => $sheet->classSection?->classLevel
                            ?->educationProgramme?->name ?? '',
                        'roll_number' => $enrolment->roll_number ?? '',
                        'student_code' => $student->student_code ?? '',
                        'student_name' => $this->getStudentDisplayName($student),
                        'present' => 0,
                        'absent' => 0,
                        'late' => 0,
                        'leave' => 0,
                        'total' => 0,
                    ];
                }

                if (array_key_exists($record->status, $students[$key])) {
                    $students[$key][$record->status]++;
                    $students[$key]['total']++;
                }
            }
        }

        $this->reportRows = collect($students)
            ->map(function (array $row) {
                $attended = $row['present'] + $row['late'];

                $row['attendance_percentage'] = $row['total'] > 0
                    ? round(($attended / $row['total']) * 100, 2)
                    : 0;

                return $row;
            })
            ->sortBy([
                ['class', 'asc'],
                ['section', 'asc'],
                ['roll_number', 'asc'],
            ])
            ->values()
            ->all();

        $this->dailyRows = collect($daily)
            ->sortBy([
                ['date', 'desc'],
                ['class', 'asc'],
                ['section', 'asc'],
            ])
            ->values()
            ->all();

        $this->studentOptions = $studentOptions;

        if (
            $this->selectedStudentId &&
            ! array_key_exists($this->selectedStudentId, $this->studentOptions)
        ) {
            $this->selectedStudentId = null;
        }

        $this->loadStudentTimeline();

        $this->summary = [
            'sheets' => $sheets->count(),
            'students' => count($this->reportRows),
            'present' => collect($this->reportRows)->sum('present'),
            'absent' => collect($this->reportRows)->sum('absent'),
            'late' => collect($this->reportRows)->sum('late'),
            'leave' => collect($this->reportRows)->sum('leave'),
        ];
    }

    public function exportCsv(): StreamedResponse
    {
        $this->loadReport();

        abort_if($this->errorMessage !== '', 422, $this->errorMessage);

        $rows = $this->reportRows;

        $filename = 'attendance-report-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $output = fopen('php://output', 'w');

            // UTF-8 BOM helps Excel display Bangla and other Unicode text.
            fwrite($output, "\xEF\xBB\xBF");

            fputcsv($output, [
                __('attendance.class'),
                __('attendance.section'),
                __('attendance.programme'),
                __('attendance.roll'),
                __('attendance.student_id'),
                __('attendance.student_name'),
                __('attendance.status.present'),
                __('attendance.status.absent'),
                __('attendance.status.late'),
                __('attendance.status.leave'),
                __('attendance.total_sessions'),
                __('attendance.attendance_percentage'),
            ]);

            foreach ($rows as $row) {
                fputcsv($output, [
                    $row['class'],
                    $row['section'],
                    $row['programme'],
                    $row['roll_number'],
                    $row['student_code'],
                    $row['student_name'],
                    $row['present'],
                    $row['absent'],
                    $row['late'],
                    $row['leave'],
                    $row['total'],
                    $row['attendance_percentage'] . '%',
                ]);
            }

            fclose($output);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
