<?php

namespace App\Filament\Resources\ClassEnrolments\Schemas;

use App\Models\ClassEnrolment;
use App\Models\ClassSection;
use App\Models\ProgrammeEnrolment;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rule;

class ClassEnrolmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Student Class Enrolment')
                ->schema([
                    Hidden::make('institution_id')
                        ->required(),

                    Select::make('programme_enrolment_id')
                        ->label('Student Programme Enrolment')
                        ->options(function (
                            Get $get,
                            ?ClassEnrolment $record
                        ) {
                            return ProgrammeEnrolment::query()
                                ->with([
                                    'studentEnrolment.student',
                                    'studentEnrolment.academicYear',
                                    'educationProgramme',
                                ])
                                ->where(function (Builder $query) use ($record) {
                                    $query->where('status', 'active');

                                    if ($record) {
                                        $query->orWhere(
                                            'id',
                                            $record->programme_enrolment_id
                                        );
                                    }
                                })
                                ->whereHas('studentEnrolment', function (
                                    Builder $query
                                ) {
                                    $query->where('status', 'active');
                                })
                                ->when(
                                    filled($get('institution_id')),
                                    fn (Builder $query) => $query->where(
                                        'institution_id',
                                        $get('institution_id')
                                    )
                                )
                                ->get()
                                ->mapWithKeys(function (
                                    ProgrammeEnrolment $programmeEnrolment
                                ) {
                                    $studentEnrolment =
                                        $programmeEnrolment->studentEnrolment;

                                    $student = $studentEnrolment?->student;

                                    if (! $studentEnrolment || ! $student) {
                                        return [];
                                    }

                                    return [
                                        $programmeEnrolment->id =>
                                            $student->student_code
                                            . ' — '
                                            . (
                                                $student->name_en
                                                ?? $student->name_bn
                                                ?? 'Unnamed Student'
                                            )
                                            . ' — '
                                            . (
                                                $programmeEnrolment
                                                    ->educationProgramme?->name
                                                ?? ''
                                            )
                                            . ' — '
                                            . (
                                                $studentEnrolment
                                                    ->academicYear?->name
                                                ?? ''
                                            ),
                                    ];
                                });
                        })
                        ->searchable()
                        ->required()
                        ->live()
                        ->afterStateUpdated(function ($state, Set $set) {
                            $programmeEnrolment =
                                ProgrammeEnrolment::find($state);

                            $set(
                                'institution_id',
                                $programmeEnrolment?->institution_id
                            );

                            $set('class_section_id', null);
                        })
                        ->rules(fn (?ClassEnrolment $record) => [
                            Rule::unique(
                                'class_enrolments',
                                'programme_enrolment_id'
                            )->ignore($record?->getKey()),
                        ])
                        ->validationMessages([
                            'unique' =>
                                'This student already has a class enrolment.',
                        ]),

                    Select::make('class_section_id')
                        ->label('Class Section')
                        ->options(function (Get $get) {
                            $programmeEnrolment = ProgrammeEnrolment::with('studentEnrolment')
                                ->find($get('programme_enrolment_id'));

                            if (! $programmeEnrolment?->studentEnrolment) {
                                return [];
                            }

                            $studentEnrolment = $programmeEnrolment->studentEnrolment;

                            return ClassSection::query()
                                ->with('classLevel')
                                ->where('institution_id', $programmeEnrolment->institution_id)
                                ->where('campus_id', $studentEnrolment->campus_id)
                                ->where('academic_year_id', $studentEnrolment->academic_year_id)
                                ->whereHas('classLevel', function (Builder $query) use ($programmeEnrolment) {
                                    $query->where(
                                        'education_programme_id',
                                        $programmeEnrolment->education_programme_id
                                    );
                                })
                                ->get()
                                ->mapWithKeys(function (ClassSection $section) {
                                    $label = ($section->classLevel?->name ?? 'Unknown Class')
                                        . ' — '
                                        . $section->name
                                        . ' ('
                                        . $section->code
                                        . ')';

                                    if (! $section->is_active) {
                                        $label .= ' — Inactive / Historical';
                                    }

                                    return [$section->id => $label];
                                })
                                ->all();
                        })
                        ->getOptionLabelUsing(function ($value): ?string {
                            if (blank($value)) {
                                return null;
                            }

                            $section = ClassSection::with('classLevel')->find($value);

                            if (! $section) {
                                return null;
                            }

                            $label = ($section->classLevel?->name ?? 'Unknown Class')
                                . ' — '
                                . $section->name
                                . ' ('
                                . $section->code
                                . ')';

                            if (! $section->is_active) {
                                $label .= ' — Inactive / Historical';
                            }

                            return $label;
                        })
                        ->searchable()
                        ->required()
                        ->live()
                        ->disabled(fn (Get $get) =>
                            blank($get('programme_enrolment_id'))
                        )
                        ->helperText(fn (Get $get) =>
                            self::getPreviousClassInfo($get('programme_enrolment_id'))
                            ?? "Only sections matching the student's programme, campus and academic year are displayed."
                        ),

                    TextInput::make('roll_number')
                        ->label('Roll Number')
                        ->required()
                        ->maxLength(30)
                        ->rules(fn (
                            Get $get,
                            ?ClassEnrolment $record
                        ) => [
                            Rule::unique(
                                'class_enrolments',
                                'roll_number'
                            )
                                ->where(
                                    'class_section_id',
                                    $get('class_section_id')
                                )
                                ->ignore($record?->getKey()),
                        ])
                        ->validationMessages([
                            'unique' =>
                                'This roll number is already assigned in the selected section.',
                        ]),

                    DatePicker::make('assigned_date')
                        ->label('Class Assignment Date')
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
     * Find the most recent class enrolment from an earlier academic year
     * for the same student and education programme.
     */
    private static function getPreviousClassInfo(
        mixed $programmeEnrolmentId
    ): ?string {
        if (blank($programmeEnrolmentId)) {
            return null;
        }

        $currentProgrammeEnrolment = ProgrammeEnrolment::query()
            ->with([
                'studentEnrolment.academicYear',
                'studentEnrolment.student',
                'educationProgramme',
            ])
            ->find($programmeEnrolmentId);

        $currentStudentEnrolment =
            $currentProgrammeEnrolment?->studentEnrolment;

        $currentAcademicYear =
            $currentStudentEnrolment?->academicYear;

        if (
            ! $currentProgrammeEnrolment
            || ! $currentStudentEnrolment
            || ! $currentAcademicYear
        ) {
            return null;
        }

        $previousEnrolments = ClassEnrolment::query()
            ->with([
                'classSection.classLevel',
                'programmeEnrolment.studentEnrolment.academicYear',
            ])
            ->whereHas(
                'programmeEnrolment',
                function (Builder $query) use (
                    $currentProgrammeEnrolment,
                    $currentStudentEnrolment,
                    $currentAcademicYear
                ) {
                    $query
                        ->where(
                            'education_programme_id',
                            $currentProgrammeEnrolment->education_programme_id
                        )
                        ->whereHas(
                            'studentEnrolment',
                            function (Builder $studentQuery) use (
                                $currentStudentEnrolment,
                                $currentAcademicYear
                            ) {
                                $studentQuery
                                    ->where(
                                        'student_id',
                                        $currentStudentEnrolment->student_id
                                    )
                                    ->where(
                                        'institution_id',
                                        $currentStudentEnrolment->institution_id
                                    )
                                    ->whereHas(
                                        'academicYear',
                                        fn (Builder $yearQuery) => $yearQuery
                                            ->where(
                                                'start_date',
                                                '<',
                                                $currentAcademicYear->start_date
                                            )
                                    );
                            }
                        );
                }
            )
            ->get()
            ->sortByDesc(
                fn (ClassEnrolment $enrolment) =>
                    $enrolment->programmeEnrolment
                        ?->studentEnrolment
                        ?->academicYear
                        ?->start_date
            );

        $previous = $previousEnrolments->first();

        if (! $previous) {
            return 'No previous class enrolment found for this student and programme.';
        }

        $year = $previous->programmeEnrolment
            ?->studentEnrolment
            ?->academicYear
            ?->name ?? 'Unknown year';

        $class = $previous->classSection?->classLevel?->name
            ?? 'Unknown class';

        $section = $previous->classSection?->name
            ?? 'Unknown section';

        $roll = $previous->roll_number;

        return 'Previous academic record: '
            . $year
            . ' — '
            . $class
            . ' — Section '
            . $section
            . ' — Roll '
            . $roll;
    }
}
