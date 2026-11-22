<?php

namespace App\Filament\Resources\Campuses\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CampusForm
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
                    ->maxLength(255),

                TextInput::make('phone')
                    ->label(__('app.phone'))
                    ->tel(),

                TextInput::make('email')
                    ->label(__('app.email'))
                    ->email(),

                Textarea::make('address')
                    ->label(__('app.address'))
                    ->rows(3)
                    ->columnSpanFull(),

                Toggle::make('is_main')
                    ->label(__('app.is_main')),

                Toggle::make('is_active')
                    ->label(__('app.active'))
                    ->default(true),
            ]);
    }
}