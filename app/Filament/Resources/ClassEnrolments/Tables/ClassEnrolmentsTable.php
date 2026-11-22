<?php

namespace App\Filament\Resources\ClassEnrolments\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ClassEnrolmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('programmeEnrolment.studentEnrolment.student.student_code')
                    ->label('Student ID')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('programmeEnrolment.studentEnrolment.student.name_en')
                    ->label('Student Name')
                    ->searchable(),

                TextColumn::make('programmeEnrolment.educationProgramme.name')
                    ->label('Programme')
                    ->badge(),

                TextColumn::make('classSection.classLevel.name')
                    ->label('Class Level'),

                TextColumn::make('classSection.name')
                    ->label('Section'),

                TextColumn::make('roll_number')
                    ->label('Roll Number')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('assigned_date')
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
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'active' => 'Active',
                        'completed' => 'Completed',
                        'transferred' => 'Transferred',
                        'cancelled' => 'Cancelled',
                    ]),

                SelectFilter::make('class_section')
                    ->relationship('classSection', 'name'),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}