<?php

namespace App\Filament\Resources\Teachers\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class TeachersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('photo_path')
                    ->label('Photo')
                    ->disk('public')
                    ->circular(),

                TextColumn::make('teacher_code')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('name_en')
                    ->label('Teacher Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('name_bn')
                    ->label('Bangla Name')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('institution.name')
                    ->label('Institution')
                    ->sortable(),

                TextColumn::make('phone')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('designation')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('employment_type')
                    ->badge(),

                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),

                TextColumn::make('joining_date')
                    ->date()
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('institution')
                    ->relationship('institution', 'name'),

                SelectFilter::make('employment_type')
                    ->options([
                        'permanent' => 'Permanent',
                        'temporary' => 'Temporary',
                        'contractual' => 'Contractual',
                        'part_time' => 'Part-time',
                    ]),

                TernaryFilter::make('is_active')
                    ->label('Active Status'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->defaultSort('teacher_code');
    }
}