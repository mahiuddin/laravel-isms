<?php

namespace App\Filament\Resources\AcademicYears\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class AcademicYearForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('institution_id')
                ->label('Institution')
                ->relationship('institution', 'name')
                ->searchable()
                ->preload()
                ->required(),

            TextInput::make('name')
                ->label('Academic Year Name')
                ->placeholder('2026 Academic Year')
                ->required()
                ->maxLength(100),

            TextInput::make('code')
                ->label('Academic Year Code')
                ->placeholder('AY-2026')
                ->required()
                ->maxLength(30),

            DatePicker::make('start_date')
                ->label('Start Date')
                ->required()
                ->native(false),

            DatePicker::make('end_date')
                ->label('End Date')
                ->required()
                ->native(false)
                ->afterOrEqual('start_date'),

            Toggle::make('is_current')
                ->label('Current Academic Year')
                ->default(false)
                ->helperText('Only one academic year can be current per institution.'),

            Toggle::make('is_active')
                ->label('Active')
                ->default(true),
        ]);
    }
}
