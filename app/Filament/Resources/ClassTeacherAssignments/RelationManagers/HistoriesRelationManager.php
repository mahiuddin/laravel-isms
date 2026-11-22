<?php

namespace App\Filament\Resources\ClassTeacherAssignments\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class HistoriesRelationManager extends RelationManager
{
    protected static string $relationship = 'histories';

    protected static ?string $title = 'Class Teacher Assignment History';

    public function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('teacher.name_en')
                    ->label('Previous Class Teacher')
                    ->searchable(),

                TextColumn::make('classSection.classLevel.name')
                    ->label('Class'),

                TextColumn::make('classSection.name')
                    ->label('Section'),

                TextColumn::make('assigned_date')
                    ->label('Assigned Date')
                    ->date()
                    ->placeholder('Not specified'),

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
