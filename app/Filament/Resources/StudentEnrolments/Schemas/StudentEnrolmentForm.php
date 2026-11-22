<?php

namespace App\Filament\Resources\StudentEnrolments\Schemas;

use App\Models\AcademicYear;
use App\Models\Admission;
use App\Models\Campus;
use App\Models\Institution;
use App\Models\StudentEnrolment;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class StudentEnrolmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Student Enrolment Information')
                ->description('Create a yearly enrolment for an existing admitted student.')
                ->schema([

                    Select::make('institution_id')
                        ->label('Institution')
                        ->options(fn () => Institution::query()
                            ->where('is_active', true)
                            ->pluck('name', 'id'))
                        ->searchable()
                        ->live()
                        ->required()
                        ->afterStateUpdated(function (Set $set) {
                            $set('academic_year_id', null);
                            $set('campus_id', null);
                            $set('admission_id', null);
                            $set('student_id', null);
                        }),

                    Select::make('academic_year_id')
                        ->label('Academic Year')
                        ->options(fn (Get $get) => AcademicYear::query()
                            ->where('institution_id', $get('institution_id'))
                            ->where('is_active', true)
                            ->orderByDesc('start_date')
                            ->pluck('name', 'id'))
                        ->searchable()
                        ->live()
                        ->required()
                        ->disabled(fn (Get $get) => blank($get('institution_id')))
                        ->afterStateUpdated(function (Set $set) {
                            $set('admission_id', null);
                            $set('student_id', null);
                        }),

                    Select::make('campus_id')
                        ->label('Campus')
                        ->options(fn (Get $get) => Campus::query()
                            ->where('institution_id', $get('institution_id'))
                            ->where('is_active', true)
                            ->pluck('name', 'id'))
                        ->searchable()
                        ->required()
                        ->disabled(fn (Get $get) => blank($get('institution_id'))),

                    Select::make('admission_id')
                        ->label('Approved Admission / Existing Student')
                        ->helperText('Select an existing admitted student. Previous academic information is shown for reference.')
                        ->options(function (Get $get) {
                            $institutionId = $get('institution_id');
                            $academicYearId = $get('academic_year_id');

                            if (! $institutionId || ! $academicYearId) {
                                return [];
                            }

                            $selectedYear = AcademicYear::find($academicYearId);

                            if (! $selectedYear) {
                                return [];
                            }

                            return Admission::query()
                                ->with('student')
                                ->where('institution_id', $institutionId)
                                ->where('status', 'approved')
                                ->where(function (Builder $query) use ($get) {
                                    $query->whereDoesntHave(
                                        'studentEnrolments',
                                        fn (Builder $enrolmentQuery) => $enrolmentQuery->where(
                                            'academic_year_id',
                                            $get('academic_year_id')
                                        )
                                    );

                                    // Keep the existing admission visible while editing.
                                    if ($get('admission_id')) {
                                        $query->orWhere('admissions.id', $get('admission_id'));
                                    }
                                })
                                ->get()
                                ->filter(fn (Admission $admission) => $admission->student !== null)
                                ->mapWithKeys(function (Admission $admission) use ($selectedYear) {
                                    $student = $admission->student;

                                    $studentName = $student->name_en
                                        ?: ($student->name_bn ?: 'Unnamed Student');

                                    $previousInfo = self::getPreviousEnrolmentLabel(
                                        $student->id,
                                        $admission->institution_id,
                                        $selectedYear
                                    );

                                    return [
                                        $admission->id => $admission->admission_no
                                            . ' — '
                                            . $student->student_code
                                            . ' — '
                                            . $studentName
                                            . ' | '
                                            . $previousInfo,
                                    ];
                                });
                        })
                        ->searchable()
                        ->live()
                        ->required()
                        ->disabled(fn (Get $get) =>
                            blank($get('institution_id')) ||
                            blank($get('academic_year_id'))
                        )
                        ->afterStateUpdated(function ($state, Set $set) {
                            $admission = Admission::find($state);

                            $set('student_id', $admission?->student_id);
                        }),

                    Hidden::make('student_id'),

                    DatePicker::make('enrolment_date')
                        ->label('Enrolment Date')
                        ->default(now())
                        ->native(false)
                        ->required(),

                    Select::make('status')
                        ->label('Enrolment Status')
                        ->options([
                            'active' => 'Active',
                            'completed' => 'Completed',
                            'transferred' => 'Transferred',
                            'cancelled' => 'Cancelled',
                        ])
                        ->default('active')
                        ->required(),

                    Textarea::make('remarks')
                        ->label('Remarks')
                        ->rows(3)
                        ->columnSpanFull(),

                ])
                ->columns(2),
        ]);
    }

    /**
     * Display the most recent previous academic enrolment.
     */
    protected static function getPreviousEnrolmentLabel(
        int $studentId,
        int $institutionId,
        AcademicYear $selectedYear
    ): string {
        $previousEnrolment = StudentEnrolment::query()
            ->where('student_id', $studentId)
            ->where('institution_id', $institutionId)
            ->whereHas('academicYear', function (Builder $query) use ($selectedYear) {
                $query->where('start_date', '<', $selectedYear->start_date);
            })
            ->with([
                'academicYear',
                'programmeEnrolments.educationProgramme',
                'programmeEnrolments.classEnrolments.classSection.classLevel',
            ])
            ->get()
            ->sortByDesc(fn (StudentEnrolment $enrolment) =>
                $enrolment->academicYear?->start_date
            )
            ->first();

        if (! $previousEnrolment) {
            return 'No previous enrolment';
        }

        $programmeDetails = $previousEnrolment->programmeEnrolments
            ->map(function ($programmeEnrolment) {
                $programmeName = $programmeEnrolment->educationProgramme?->name
                    ?? 'Programme';

                $classNames = $programmeEnrolment->classEnrolments
                    ->map(fn ($classEnrolment) =>
                        $classEnrolment->classSection?->classLevel?->name
                    )
                    ->filter()
                    ->unique()
                    ->implode(', ');

                return $programmeName
                    . ($classNames ? ' - ' . $classNames : '');
            })
            ->implode('; ');

        return 'Previous: '
            . ($previousEnrolment->academicYear?->name ?? 'Unknown Year')
            . ' | '
            . ($programmeDetails ?: 'No programme assigned');
    }
}
