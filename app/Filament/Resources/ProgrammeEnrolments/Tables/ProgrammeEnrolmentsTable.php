<?php

namespace App\Filament\Resources\ProgrammeEnrolments\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ProgrammeEnrolmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('programme_enrolment_no')
                    ->label('Programme Enrolment No.')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('studentEnrolment.student.student_code')
                    ->label('Student ID')
                    ->searchable(),

                TextColumn::make('studentEnrolment.student.name_en')
                    ->label('Student Name')
                    ->searchable(),

                TextColumn::make('studentEnrolment.academicYear.name')
                    ->label('Academic Year')
                    ->sortable(),

                TextColumn::make('educationProgramme.name')
                    ->label('Education Programme')
                    ->badge()
                    ->sortable(),

                TextColumn::make('enrolment_date')
                    ->label('Enrolment Date')
                    ->date()
                    ->sortable(),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'completed' => 'info',
                        'transferred' => 'warning',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('education_programme_id')
                    ->relationship('educationProgramme', 'name')
                    ->label('Education Programme'),

                SelectFilter::make('status')
                    ->options([
                        'active' => 'Active',
                        'completed' => 'Completed',
                        'transferred' => 'Transferred',
                        'cancelled' => 'Cancelled',
                    ]),

                SelectFilter::make('student_enrolment.academic_year_id')
                    ->label('Academic Year')
                    ->options(
                        \App\Models\AcademicYear::query()
                            ->orderByDesc('start_date')
                            ->pluck('name', 'id')
                    ),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
