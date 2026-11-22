<?php

namespace App\Filament\Pages;

use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\AttendanceSheet;
use App\Models\ClassEnrolment;
use App\Models\ClassSection;
use App\Traits\HasAttendanceAccess;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use UnitEnum;
use BackedEnum;

class AttendanceDashboard extends Page
{
    use HasAttendanceAccess;

    protected string $view = 'filament.pages.attendance-dashboard';

    public static function getNavigationGroup(): ?string
    {
        return __('attendance.navigation_group');
    }

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static ?string $navigationLabel = 'Attendance Dashboard';

    protected static ?string $title = 'Attendance Dashboard';

    public string $attendanceDate;

    public ?int $attendanceSessionId = null;

    public array $attendanceSessions = [];

    public array $sections = [];

    public array $attendance = [];

    public ?string $teacherName = null;

    public ?string $errorMessage = null;

    public function getTitle(): string
    {
        return __('attendance.dashboard_title');
    }

    public static function getNavigationLabel(): string
    {
        return __('attendance.dashboard_title');
    }

    public static function canAccess(): bool
    {
        // return (new self())->canAccessAttendanceModule();
        return (new self())->canViewAttendancePage(
            'View:AttendanceDashboard'
        );
    }

    public function mount(): void
    {
        $this->attendanceDate = now()->toDateString();

        if (! $this->canAccessAttendanceModule()) {
            abort(403);
        }

        $institutionId = $this->getAttendanceInstitutionId();

        $user = auth()->user();

        if ($this->isAttendanceAdministrator()) {
            $this->teacherName = 'Administrator: ' . $user->name;
        } else {
            $teacher = $user->teacher;

            $this->teacherName = $teacher?->name_en;

            if (! $teacher || ! $teacher->is_active) {
                $this->errorMessage = 'No active teacher profile is linked to your user account.';
                return;
            }
        }

        $sessions = AttendanceSession::query()
            ->where('institution_id', $institutionId)
            ->where('is_active', true)
            ->orderBy('id')
            ->get(['id', 'name']);

        $this->attendanceSessions = $sessions->map(fn ($session) => [
            'id' => $session->id,
            'name' => $session->name,
        ])->all();

        $this->attendanceSessionId = $sessions->first()?->id;

        $this->loadAssignedSections();
    }

    protected function loadAssignedSections(): void
    {
        $institutionId = $this->getAttendanceInstitutionId();

        $sectionIds = $this->getAccessibleAttendanceSectionIds();

        $this->sections = [];
        $this->attendance = [];

        $sections = ClassSection::query()
            ->where('institution_id', $institutionId)
            ->whereIn('id', $sectionIds)
            ->where('is_active', true)
            ->with([
                'classLevel.educationProgramme',
                'campus',
                'academicYear',
                'classEnrolments' => fn ($query) => $query
                    ->where('status', 'active')
                    ->orderBy('roll_number'),
                'classEnrolments.programmeEnrolment.studentEnrolment.student',
            ])
            ->orderBy('class_level_id')
            ->orderBy('name')
            ->get();

        foreach ($sections as $section) {
            $sheet = null;

            if ($this->attendanceSessionId) {
                $sheet = AttendanceSheet::query()
                    ->with('records')
                    ->where('institution_id', $institutionId)
                    ->where('class_section_id', $section->id)
                    ->where('attendance_session_id', $this->attendanceSessionId)
                    ->whereDate('attendance_date', $this->attendanceDate)
                    ->first();
            }

            $this->attendance[$section->id] = [];

            $students = $section->classEnrolments
                ->map(function ($enrolment) {
                    $student = $enrolment->programmeEnrolment
                        ?->studentEnrolment
                        ?->student;

                    if (! $student) {
                        return null;
                    }

                    return [
                        'class_enrolment_id' => $enrolment->id,
                        'roll_number' => $enrolment->roll_number,
                        'student_code' => $student->student_code,
                        'name_en' => $student->name_en,
                        'name_bn' => $student->name_bn,
                    ];
                })
                ->filter()
                ->values()
                ->all();

            foreach ($students as $student) {
                $enrolmentId = $student['class_enrolment_id'];

                $existingRecord = $sheet?->records
                    ->firstWhere('class_enrolment_id', $enrolmentId);

                $this->attendance[$section->id][$enrolmentId] = [
                    'status' => $existingRecord?->status ?? '',
                    'remarks' => $existingRecord?->remarks ?? '',
                ];
            }

            $this->sections[] = [
                'class_section_id' => $section->id,
                'class_name' => $section->classLevel?->name,
                'programme_name' => $section->classLevel?->educationProgramme?->name,
                'section_name' => $section->name,
                'section_code' => $section->code,
                'campus_name' => $section->campus?->name,
                'academic_year' => $section->academicYear?->name,
                'students' => $students,
                'student_count' => count($students),
                'sheet_id' => $sheet?->id,
                'sheet_status' => $sheet?->status ?? 'not_created',
                'submitted_at' => $sheet?->submitted_at?->format('d M Y, h:i A'),
            ];
        }
    }

    public function updatedAttendanceDate(): void
    {
        $this->refreshDashboard();
    }

    public function updatedAttendanceSessionId(): void
    {
        $this->refreshDashboard();
    }

    protected function refreshDashboard(): void
    {
        $this->attendance = [];
        $this->sections = [];

        $this->loadAssignedSections();
    }

    public function markAllPresent(int $classSectionId): void
    {
        $section = $this->getAuthorizedSection($classSectionId);

        if ($this->getExistingSheet($classSectionId)?->status === 'submitted') {
            Notification::make()
                ->title('Attendance already submitted')
                ->warning()
                ->send();

            return;
        }

        foreach (
            $section->classEnrolments()
                ->where('status', 'active')
                ->get() as $enrolment
        ) {
            $this->attendance[$classSectionId][$enrolment->id]['status'] = 'present';
        }
    }

    public function saveDraft(int $classSectionId): void
    {
        $this->persistAttendance($classSectionId, false);
    }

    public function submitAttendance(int $classSectionId): void
    {
        $this->persistAttendance($classSectionId, true);
    }

    protected function persistAttendance(int $classSectionId, bool $submit): void
    {
        $section = $this->getAuthorizedSection($classSectionId);

        $institutionId = $this->getAttendanceInstitutionId();

        if (! $this->attendanceSessionId) {
            throw ValidationException::withMessages([
                'attendanceSessionId' => 'Please select an attendance session.',
            ]);
        }

        $this->validate([
            'attendanceDate' => ['required', 'date_format:Y-m-d'],
            'attendanceSessionId' => ['required', 'integer'],
        ]);

        $session = AttendanceSession::query()
            ->where('institution_id', $institutionId)
            ->where('is_active', true)
            ->find($this->attendanceSessionId);

        if (! $session) {
            throw ValidationException::withMessages([
                'attendanceSessionId' => 'The selected attendance session is invalid.',
            ]);
        }

        $academicYear = $section->academicYear;

        if (! $academicYear) {
            throw ValidationException::withMessages([
                'attendanceDate' => 'The selected class has no academic year.',
            ]);
        }

        if (
            $this->attendanceDate < $academicYear->start_date->format('Y-m-d') ||
            $this->attendanceDate > $academicYear->end_date->format('Y-m-d')
        ) {
            throw ValidationException::withMessages([
                'attendanceDate' => 'The attendance date must be within the class academic year.',
            ]);
        }

        DB::transaction(function () use (
            $institutionId,
            $section,
            $classSectionId,
            $submit
        ) {
            // Lock the sheet to prevent simultaneous updates.
            $sheet = AttendanceSheet::query()
                ->where('institution_id', $institutionId)
                ->where('class_section_id', $classSectionId)
                ->where('attendance_session_id', $this->attendanceSessionId)
                ->whereDate('attendance_date', $this->attendanceDate)
                ->lockForUpdate()
                ->first();

            if ($sheet?->status === 'submitted') {
                throw ValidationException::withMessages([
                    'attendance' => 'This attendance sheet has already been submitted.',
                ]);
            }

            $sheet ??= AttendanceSheet::create([
                'institution_id' => $institutionId,
                'campus_id' => $section->campus_id,
                'academic_year_id' => $section->academic_year_id,
                'class_section_id' => $section->id,
                'attendance_session_id' => $this->attendanceSessionId,
                'attendance_date' => $this->attendanceDate,
                'taken_by' => auth()->id(),
                'status' => 'draft',
            ]);

            $enrolments = ClassEnrolment::query()
                ->where('class_section_id', $classSectionId)
                ->where('institution_id', $institutionId)
                ->where('status', 'active')
                ->get();

            foreach ($enrolments as $enrolment) {
                $status = $this->attendance[$classSectionId][$enrolment->id]['status'] ?? null;

                $remarks = $this->attendance[$classSectionId][$enrolment->id]['remarks'] ?? null;

                if (! in_array($status, ['present', 'absent', 'late', 'leave'], true)) {
                    throw ValidationException::withMessages([
                        "attendance.{$classSectionId}.{$enrolment->id}.status" =>
                            "Please select an attendance status for roll {$enrolment->roll_number}.",
                    ]);
                }

                AttendanceRecord::updateOrCreate(
                    [
                        'attendance_sheet_id' => $sheet->id,
                        'class_enrolment_id' => $enrolment->id,
                    ],
                    [
                        'institution_id' => $institutionId,
                        'status' => $status,
                        'remarks' => $remarks,
                        'marked_by' => auth()->id(),
                        'marked_at' => now(),
                    ]
                );
            }

            $sheet->taken_by = auth()->id();

            if ($submit) {
                $sheet->status = 'submitted';
                $sheet->submitted_at = now();
            }

            $sheet->save();
        });

        Notification::make()
            ->title($submit ? 'Attendance submitted successfully' : 'Attendance draft saved')
            ->success()
            ->send();

        $this->refreshDashboard();
    }

    protected function getAuthorizedSection(int $sectionId): ClassSection
    {
        return ClassSection::query()
            ->where('institution_id', $this->getAttendanceInstitutionId())
            ->whereIn('id', $this->getAccessibleAttendanceSectionIds())
            ->where('is_active', true)
            ->whereKey($sectionId)
            ->firstOrFail();
    }

    protected function getExistingSheet(int $classSectionId): ?AttendanceSheet
    {
        return AttendanceSheet::query()
            ->where('institution_id', $this->getAttendanceInstitutionId())
            ->where('class_section_id', $classSectionId)
            ->where('attendance_session_id', $this->attendanceSessionId)
            ->whereDate('attendance_date', $this->attendanceDate)
            ->first();
    }
}
