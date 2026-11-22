<?php

namespace App\Filament\Resources\Institutions\Schemas;

use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Toggle;

class InstitutionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('app.institution_information'))
                    ->schema([
                        TextInput::make('code')
                            ->label(__('app.code'))
                            ->required()
                            ->maxLength(50)
                            ->unique(ignoreRecord: true)
                            ->disabledOn('edit'),

                        TextInput::make('name')
                            ->label(__('app.name'))
                            ->required()
                            ->maxLength(255),

                        TextInput::make('short_name')
                            ->label(__('app.short_name'))
                            ->maxLength(100),

                        FileUpload::make('logo_path')
                            ->label(__('app.logo'))
                            ->image()
                            ->disk('public')
                            ->directory('institutions/logos')
                            ->imageEditor(),

                    ])->columns(2),

                Section::make(__('app.contact_information'))
                    ->schema([
                        TextInput::make('email')    
                            ->email()
                            ->maxLength(255)
                            ->label(__('app.email')),

                        TextInput::make('phone')
                            ->tel()
                            ->maxLength(30)
                            ->label(__('app.phone')),

                        TextInput::make('website')
                            ->url()
                            ->maxLength(255)
                            ->label(__('app.website')),

                        Textarea::make('address')
                            ->rows(3)
                            ->columnSpanFull()
                            ->label(__('app.address')),
                    ])->columns(2),

                Section::make(__('app.regional_settings'))
                    ->schema([
                        Select::make(__('app.timezone'))
                            ->options([
                                'Asia/Dhaka' => 'Bangladesh (Asia/Dhaka)',
                                'Europe/Rome' => 'Italy (Europe/Rome)',
                                'UTC' => 'UTC',
                            ])
                            ->required(),

                        Select::make(__('app.currency'))
                            ->options([
                                'BDT' => 'BDT - Bangladeshi Taka',
                                'EUR' => 'EUR - Euro',
                                'USD' => 'USD - US Dollar',
                            ])
                            ->required(),

                        Select::make(__('app.default_language'))
                            ->options([
                                'en' => 'English',
                                'bn' => 'বাংলা',
                            ])
                            ->required(),

                        CheckboxList::make('supported_languages')
                            ->label(__('app.supported_languages'))
                            ->options([
                                'en' => 'English',
                                'bn' => 'বাংলা',
                            ])
                            ->columns(2)
                            ->required(),

                        Toggle::make('is_active')
                            ->default(true),
                    ])->columns(2),
            ]);
    }
}