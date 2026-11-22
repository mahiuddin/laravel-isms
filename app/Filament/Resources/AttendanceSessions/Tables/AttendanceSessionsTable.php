<?php

namespace App\Filament\Resources\AttendanceSessions\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AttendanceSessionsTable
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

                TextColumn::make('start_time')
                    ->label(__('app.start_time'))
                    ->time('h:i A'),

                TextColumn::make('end_time')
                    ->label(__('app.end_time'))
                    ->time('h:i A'),

                TextColumn::make('sort_order')
                    ->label(__('app.sort_order'))
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label(__('app.active'))
                    ->boolean(),
            ])
            ->defaultSort('sort_order')
            ->recordActions([
                EditAction::make(),
            ]);
    }
}