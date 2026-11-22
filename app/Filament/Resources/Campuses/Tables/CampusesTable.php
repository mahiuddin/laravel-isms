<?php

namespace App\Filament\Resources\Campuses\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CampusesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')
                    ->label(__('app.code'))
                    ->searchable(),

                TextColumn::make('name')
                    ->label(__('app.name'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('institution.name')
                    ->label(__('app.institution')),

                TextColumn::make('phone')
                    ->label(__('app.phone')),

                IconColumn::make('is_main')
                    ->label(__('app.main_campus'))
                    ->boolean(),

                IconColumn::make('is_active')
                    ->label(__('app.active'))
                    ->boolean(),
            ])
            ->defaultSort('name')
            ->recordActions([
                EditAction::make(),
            ]);
    }
}