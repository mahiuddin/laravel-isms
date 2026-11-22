<?php

namespace App\Filament\Resources\Institutions\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class InstitutionsTable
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

                TextColumn::make('email')
                    ->label(__('app.email')),

                TextColumn::make('phone')
                    ->label(__('app.phone')),

                TextColumn::make('currency')
                    ->label(__('app.currency')),

                IconColumn::make('is_active')
                    ->label(__('app.active'))
                    ->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}