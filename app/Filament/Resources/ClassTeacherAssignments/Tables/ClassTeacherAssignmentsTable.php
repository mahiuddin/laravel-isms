<?php

namespace App\Filament\Resources\ClassTeacherAssignments\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Actions\DeleteAction;

class ClassTeacherAssignmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('teacher.teacher_code')
                    ->label('Teacher Code')
                    ->searchable(),

                TextColumn::make('teacher.name_en')
                    ->label('Class Teacher')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('classSection.classLevel.name')
                    ->label('Class')
                    ->sortable(),

                TextColumn::make('classSection.name')
                    ->label('Section'),

                TextColumn::make('classSection.academicYear.name')
                    ->label('Academic Year')
                    ->sortable(),

                TextColumn::make('assigned_date')
                    ->date()
                    ->sortable(),

                TextColumn::make('institution.name')
                    ->label('Institution')
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('institution')
                    ->relationship('institution', 'name'),

                SelectFilter::make('teacher')
                    ->relationship('teacher', 'name_en')
                    ->searchable(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }
}