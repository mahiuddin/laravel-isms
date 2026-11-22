<?php

namespace App\Filament\Resources\Subjects\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class SubjectsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('institution.name')
                    ->label('Institution')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('educationProgramme.name')
                    ->label('Programme')
                    ->sortable(),

                TextColumn::make('name')
                    ->label('Subject')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('name_bn')
                    ->label('Bangla Name')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('code')
                    ->badge()
                    ->searchable()
                    ->sortable(),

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

                SelectFilter::make('educationProgramme')
                    ->relationship('educationProgramme', 'name')
                    ->label('Education Programme'),

                TernaryFilter::make('is_active')
                    ->label('Active Status'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('sort_order');
    }
}
