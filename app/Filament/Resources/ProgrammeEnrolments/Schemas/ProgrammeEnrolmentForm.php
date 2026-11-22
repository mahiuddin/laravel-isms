<?php

namespace App\Filament\Resources\ProgrammeEnrolments\Schemas;

use App\Models\EducationProgramme;
use App\Models\ProgrammeEnrolment;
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
use Illuminate\Validation\Rule;

class ProgrammeEnrolmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Programme Enrolment Information')
                ->schema([
                    Hidden::make('institution_id')
                        ->required(),

                    Select::make('student_enrolment_id')
                        ->label('Student Enrolment')
                        ->options(function (
                            Get $get,
                            ?ProgrammeEnrolment $record
                        ) {
                            return StudentEnrolment::query()
                                ->with([
                                    'student',
                                    'academicYear',
                                ])
                                ->where(function (Builder $query) use ($record) {
                                    $query->where('status', 'active');

                                    if ($record) {
                                        $query->orWhere(
                                            'id',
                                            $record->student_enrolment_id
                                        );
                                    }
                                })
                                ->get()
                                ->mapWithKeys(fn (StudentEnrolment $enrolment) => [
                                    $enrolment->id =>
                                        $enrolment->enrolment_no
                                        . ' — '
                                        . ($enrolment->student?->student_code ?? '')
                                        . ' — '
                                        . (
                                            $enrolment->student?->name_en
                                            ?? $enrolment->student?->name_bn
                                            ?? 'Unnamed Student'
                                        )
                                        . ' — '
                                        . ($enrolment->academicYear?->name ?? ''),
                                ]);
                        })
                        ->searchable()
                        ->live()
                        ->required()
                        ->afterStateUpdated(function ($state, Set $set) {
                            $studentEnrolment = StudentEnrolment::find($state);

                            $set(
                                'institution_id',
                                $studentEnrolment?->institution_id
                            );

                            // Reset programme when student enrolment changes.
                            $set('education_programme_id', null);
                        }),

                    Select::make('education_programme_id')
                        ->label('Education Programme')
                        ->options(fn (Get $get) => EducationProgramme::query()
                            ->where('institution_id', $get('institution_id'))
                            ->where('is_active', true)
                            ->pluck('name', 'id'))
                        ->searchable()
                        ->live()
                        ->required()
                        ->disabled(fn (Get $get) =>
                            blank($get('institution_id'))
                        )
                        ->helperText(fn (Get $get) => self::getOtherAcademicYearInfo(
                            $get('student_enrolment_id'),
                            $get('education_programme_id')
                        ))
                        ->rules(fn (
                            Get $get,
                            ?ProgrammeEnrolment $record
                        ): array => [
                            Rule::unique(
                                'programme_enrolments',
                                'education_programme_id'
                            )
                                ->where(
                                    'student_enrolment_id',
                                    $get('student_enrolment_id')
                                )
                                ->ignore($record?->getKey()),
                        ])
                        ->validationMessages([
                            'unique' =>
                                'This student is already enrolled in this programme for the selected academic year.',
                        ]),

                    DatePicker::make('enrolment_date')
                        ->label('Programme Enrolment Date')
                        ->default(now())
                        ->native(false)
                        ->required(),

                    Select::make('status')
                        ->label('Programme Status')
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
     * Show an existing record for the same student and programme
     * in another academic year, if one exists.
     */
    private static function getOtherAcademicYearInfo(
        mixed $studentEnrolmentId,
        mixed $programmeId
    ): ?string {
        if (blank($studentEnrolmentId) || blank($programmeId)) {
            return null;
        }

        $currentEnrolment = StudentEnrolment::query()
            ->with('academicYear')
            ->find($studentEnrolmentId);

        if (! $currentEnrolment?->academicYear) {
            return null;
        }

        $otherEnrolment = ProgrammeEnrolment::query()
            ->with([
                'studentEnrolment.academicYear',
            ])
            ->where('education_programme_id', $programmeId)
            ->whereHas('studentEnrolment', function (Builder $query) use (
                $currentEnrolment
            ) {
                $query
                    ->where('student_id', $currentEnrolment->student_id)
                    ->where('institution_id', $currentEnrolment->institution_id)
                    ->where('id', '!=', $currentEnrolment->id);
            })
            ->get()
            ->sortByDesc(
                fn (ProgrammeEnrolment $enrolment) =>
                    $enrolment->studentEnrolment?->academicYear?->start_date
                        ?->format('Y-m-d') ?? ''
            )
            ->first();

        if (! $otherEnrolment) {
            return 'No other academic-year enrolment found for this programme.';
        }

        $yearName = $otherEnrolment->studentEnrolment
            ?->academicYear
            ?->name ?? 'Unknown academic year';

        return 'Existing programme record in another academic year: '
            . $yearName
            . ' — '
            . ucfirst($otherEnrolment->status)
            . '.';
    }
}
