<?php

namespace App\Filament\Resources\AttendanceSessions\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class AttendanceSessionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('institution_id')
                    ->label(__('app.institution'))
                    ->relationship('institution', 'name')
                    ->required()
                    ->searchable()
                    ->preload(),

                TextInput::make('code')
                    ->label(__('app.code'))
                    ->required()
                    ->maxLength(50)
                    ->unique(ignoreRecord: true),

                TextInput::make('name')
                    ->label(__('app.name'))
                    ->required()
                    ->maxLength(100),

                TimePicker::make('start_time')
                    ->label(__('app.start_time'))
                    ->seconds(false),

                TimePicker::make('end_time')
                    ->label(__('app.end_time'))
                    ->seconds(false),

                TextInput::make('sort_order')
                    ->label(__('app.sort_order'))
                    ->numeric()
                    ->integer()
                    ->default(0)
                    ->required(),

                Toggle::make('is_active')
                    ->label(__('app.active'))
                    ->default(true),
            ]);
    }
}