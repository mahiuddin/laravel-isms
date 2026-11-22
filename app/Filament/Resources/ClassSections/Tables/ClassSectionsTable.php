<?php

namespace App\Filament\Resources\ClassSections\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ClassSectionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('institution.name')
                    ->label('Institution')
                    ->searchable(),

                TextColumn::make('campus.name')
                    ->label('Campus')
                    ->searchable(),

                TextColumn::make('academicYear.name')
                    ->label('Academic Year')
                    ->sortable(),

                TextColumn::make('classLevel.name')
                    ->label('Class Level')
                    ->searchable(),

                TextColumn::make('name')
                    ->label('Section')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('code')
                    ->badge(),

                TextColumn::make('capacity')
                    ->label('Capacity')
                    ->numeric(),

                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('campus')
                    ->relationship('campus', 'name'),

                SelectFilter::make('academicYear')
                    ->relationship('academicYear', 'name'),

                SelectFilter::make('classLevel')
                    ->relationship('classLevel', 'name'),

                TernaryFilter::make('is_active')
                    ->label('Active Status'),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}