<?php

namespace App\Filament\Resources\TeachingAssignments\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class TeachingAssignmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('teacher.teacher_code')
                    ->label('Teacher Code')
                    ->searchable(),

                TextColumn::make('teacher.name_en')
                    ->label('Teacher')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('classSection.classLevel.name')
                    ->label('Class')
                    ->sortable(),

                TextColumn::make('classSection.name')
                    ->label('Section'),

                TextColumn::make('subject.name')
                    ->label('Subject')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('assigned_date')
                    ->date()
                    ->sortable(),

                TextColumn::make('end_date')
                    ->date()
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('institution')
                    ->relationship('institution', 'name'),

                SelectFilter::make('teacher')
                    ->relationship('teacher', 'name_en')
                    ->searchable(),

                TernaryFilter::make('is_active')
                    ->label('Active Assignment'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }
}