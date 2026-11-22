<?php

namespace App\Filament\Resources\TeachingAssignments\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;

class HistoriesRelationManager extends RelationManager
{
    protected static string $relationship = 'histories';

    protected static ?string $title = 'Teaching Assignment History';

    public function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('teacher.name_en')
                    ->label('Previous Teacher')
                    ->searchable(),

                TextColumn::make('classSection.classLevel.name')
                    ->label('Class'),

                TextColumn::make('classSection.name')
                    ->label('Section'),

                TextColumn::make('subject.name')
                    ->label('Subject'),

                TextColumn::make('assigned_date')
                    ->label('Assigned Date')
                    ->date(),

                TextColumn::make('end_date')
                    ->label('End Date')
                    ->date()
                    ->placeholder('Not specified'),

                IconColumn::make('is_active')
                    ->label('Was Active')
                    ->boolean(),

                TextColumn::make('changedBy.name')
                    ->label('Changed By')
                    ->placeholder('System'),

                TextColumn::make('changed_at')
                    ->label('Changed At')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),
            ])
            ->defaultSort('changed_at', 'desc')
            ->recordActions([])
            ->toolbarActions([]);
    }
}
