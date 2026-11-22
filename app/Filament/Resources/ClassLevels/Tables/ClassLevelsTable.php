<?php

namespace App\Filament\Resources\ClassLevels\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ClassLevelsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('institution.name')
                    ->label('Institution')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('educationProgramme.name')
                    ->label('Education Programme')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('name')
                    ->label('Class Level')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('code')
                    ->searchable()
                    ->badge(),

                TextColumn::make('sort_order')
                    ->label('Order')
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('institution')
                    ->relationship('institution', 'name'),

                SelectFilter::make('education_programme')
                    ->relationship('educationProgramme', 'name'),

                TernaryFilter::make('is_active')
                    ->label('Active Status'),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}