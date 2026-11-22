<?php

namespace App\Filament\Resources\Guardians\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GuardianForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('app.guardian_information'))
                ->columns(2)
                ->schema([
                    Select::make('institution_id')
                        ->label(__('app.institution'))
                        ->relationship('institution', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),

                    TextInput::make('name_en')
                        ->label(__('app.name_en'))
                        ->required()
                        ->maxLength(150),

                    TextInput::make('name_bn')
                        ->label(__('app.name_bn'))
                        ->maxLength(150),

                    TextInput::make('phone')
                        ->label(__('app.phone'))
                        ->tel()
                        ->maxLength(30),

                    TextInput::make('alternate_phone')
                        ->label(__('app.alternate_phone'))
                        ->tel()
                        ->maxLength(30),

                    TextInput::make('email')
                        ->label(__('app.email'))
                        ->email()
                        ->maxLength(255),

                    TextInput::make('occupation')
                        ->label(__('app.occupation'))
                        ->maxLength(150),

                    Textarea::make('address')
                        ->label(__('app.address'))
                        ->rows(3)
                        ->columnSpanFull(),
                ]),
        ]);
    }
}
