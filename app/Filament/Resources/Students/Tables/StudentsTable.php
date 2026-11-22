<?php

namespace App\Filament\Resources\Students\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class StudentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('photo_path')
                    ->label(__('app.photo'))
                    ->circular(),

                TextColumn::make('student_code')
                    ->label(__('app.student_code'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('name_en')
                    ->label(__('app.name_en'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('name_bn')
                    ->label(__('app.name_bn'))
                    ->searchable(),

                TextColumn::make('institution.name')
                    ->label(__('app.institution'))
                    ->sortable(),

                TextColumn::make('phone')
                    ->label(__('app.phone'))
                    ->searchable(),

                TextColumn::make('gender')
                    ->label(__('app.gender'))
                    ->badge(),

                TextColumn::make('date_of_birth')
                    ->label(__('app.date_of_birth'))
                    ->date()
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label(__('app.active'))
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('institution')
                    ->relationship('institution', 'name')
                    ->label(__('app.institution')),

                SelectFilter::make('gender')
                    ->options([
                        'male' => __('app.male'),
                        'female' => __('app.female'),
                        'other' => __('app.other'),
                    ]),

                TernaryFilter::make('is_active')
                    ->label(__('app.status')),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('id', 'desc');
    }
}
