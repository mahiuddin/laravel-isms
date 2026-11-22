<?php

namespace App\Filament\Pages;

use App\Models\AttendanceSession;
use App\Models\AttendanceSheet;
use App\Models\ClassSection;
use App\Traits\HasAttendanceAccess;
use Filament\Pages\Page;
use UnitEnum;
use BackedEnum;

class AttendanceHistory extends Page
{
    use HasAttendanceAccess;

    protected string $view = 'filament.pages.attendance-history';

    public static function getNavigationGroup(): ?string
    {
        return __('attendance.navigation_group');
    }

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-clipboard-document-list';

    public ?int $selectedSheetId = null;

    public array $selectedRecords = [];

    public ?string $dateFrom = null;

    public ?string $dateTo = null;

    public ?int $attendanceSessionId = null;

    public ?int $classSectionId = null;

    public array $sessions = [];

    public array $classSections = [];

    public array $sheets = [];

    public ?string $errorMessage = null;

    public function getTitle(): string
    {
        return __('attendance.history_title');
    }

    public static function getNavigationLabel(): string
    {
        return __('attendance.history_title');
    }

    public static function canAccess(): bool
    {
        return (new self())->canViewAttendancePage(
            'View:AttendanceDashboard'
        );
    }

    public function mount(): void
    {
        $this->loadFilters();
        $this->loadHistory();
    }

    /**
     * Return all sections accessible to the current user.
     * Administrators get all active sections.
     * Teachers get only their assigned sections.
     */
    protected function getAssignedSectionIds(): array
    {
        return $this->getAccessibleAttendanceSectionIds();
    }

    public function viewDetails(int $sheetId): void
    {
        $institutionId = $this->getAttendanceInstitutionId();
        $sectionIds = $this->getAssignedSectionIds();

        // Verify that the sheet belongs to an accessible section.
        $sheet = AttendanceSheet::query()
            ->where('institution_id', $institutionId)
            ->whereIn('class_section_id', $sectionIds)
            ->whereKey($sheetId)
            ->firstOrFail();

        $this->selectedSheetId = $sheet->id;

        $this->selectedRecords = $sheet->records()
            ->with([
                'classEnrolment.programmeEnrolment.studentEnrolment.student',
            ])
            ->orderBy('class_enrolment_id')
            ->get()
            ->map(function ($record) {
                $enrolment = $record->classEnrolment;

                $student = $enrolment?->programmeEnrolment
                    ?->studentEnrolment
                    ?->student;

                $studentName = app()->getLocale() === 'bn'
                    ? ($student?->name_bn ?: $student?->name_en)
                    : ($student?->name_en ?: $student?->name_bn);

                return [
                    'roll_number' => $enrolment?->roll_number,
                    'student_code' => $student?->student_code,
                    'student_name' => $studentName ?: __('attendance.unknown_student'),
                    'status' => $record->status,
                    'remarks' => $record->remarks,
                    'marked_at' => $record->marked_at?->format('d M Y h:i A'),
                ];
            })
            ->toArray();
    }

    public function closeDetails(): void
    {
        $this->selectedSheetId = null;
        $this->selectedRecords = [];
    }

    protected function loadFilters(): void
    {
        $institutionId = $this->getAttendanceInstitutionId();

        $this->sessions = AttendanceSession::query()
            ->where('institution_id', $institutionId)
            ->where('is_active', true)
            ->orderBy('id')
            ->get(['id', 'name'])
            ->toArray();

        $sectionIds = $this->getAssignedSectionIds();

        $this->classSections = ClassSection::query()
            ->where('institution_id', $institutionId)
            ->whereIn('id', $sectionIds)
            ->with('classLevel.educationProgramme')
            ->orderBy('id')
            ->get()
            ->map(fn ($section) => [
                'id' => $section->id,
                'label' => $section->classLevel->name
                    . ' — '
                    . $section->name
                    . ' ('
                    . $section->classLevel->educationProgramme->name
                    . ')',
            ])
            ->toArray();
    }

    public function updatedDateFrom(): void
    {
        $this->loadHistory();
    }

    public function updatedDateTo(): void
    {
        $this->loadHistory();
    }

    public function updatedAttendanceSessionId(): void
    {
        $this->loadHistory();
    }

    public function updatedClassSectionId(): void
    {
        $this->loadHistory();
    }

    public function resetFilters(): void
    {
        $this->dateFrom = null;
        $this->dateTo = null;
        $this->attendanceSessionId = null;
        $this->classSectionId = null;

        $this->loadHistory();
    }

    public function loadHistory(): void
    {
        $this->sheets = [];
        $this->errorMessage = null;

        $institutionId = $this->getAttendanceInstitutionId();
        $sectionIds = $this->getAssignedSectionIds();

        $query = AttendanceSheet::query()
            ->with([
                'classSection.classLevel.educationProgramme',
                'attendanceSession',
                'academicYear',
                'records',
            ])
            ->where('institution_id', $institutionId)
            ->whereIn('class_section_id', $sectionIds);

        if ($this->dateFrom) {
            $query->whereDate('attendance_date', '>=', $this->dateFrom);
        }

        if ($this->dateTo) {
            $query->whereDate('attendance_date', '<=', $this->dateTo);
        }

        if ($this->attendanceSessionId) {
            $query->where('attendance_session_id', $this->attendanceSessionId);
        }

        if ($this->classSectionId) {
            // Ensure the selected section is accessible to this user.
            if (! in_array((int) $this->classSectionId, $sectionIds, true)) {
                $this->errorMessage = __('attendance.unauthorized_class');
                return;
            }

            $query->where('class_section_id', $this->classSectionId);
        }

        $this->sheets = $query
            ->orderByDesc('attendance_date')
            ->orderByDesc('id')
            ->limit(100)
            ->get()
            ->map(function (AttendanceSheet $sheet) {
                $records = $sheet->records;

                return [
                    'id' => $sheet->id,
                    'date' => $sheet->attendance_date?->format('d M Y'),
                    'class' => $sheet->classSection?->classLevel?->name,
                    'section' => $sheet->classSection?->name,
                    'programme' => $sheet->classSection?->classLevel?->educationProgramme?->name,
                    'academic_year' => $sheet->academicYear?->name,
                    'session' => $sheet->attendanceSession?->name,
                    'status' => $sheet->status,
                    'submitted_at' => $sheet->submitted_at?->format('d M Y h:i A'),
                    'present' => $records->where('status', 'present')->count(),
                    'absent' => $records->where('status', 'absent')->count(),
                    'late' => $records->where('status', 'late')->count(),
                    'leave' => $records->where('status', 'leave')->count(),
                    'total' => $records->count(),
                ];
            })
            ->toArray();
    }
}