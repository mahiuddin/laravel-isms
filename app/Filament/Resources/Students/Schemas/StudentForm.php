<?php

namespace App\Filament\Resources\Students\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StudentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(2)
                ->schema([
                    // LEFT COLUMN
                    Grid::make(1)
                        ->schema([
                            Section::make(__('app.student_information'))
                                ->columns(2)
                                ->schema([
                                    Select::make('institution_id')
                                        ->label(__('app.institution'))
                                        ->relationship('institution', 'name')
                                        ->searchable()
                                        ->preload()
                                        ->required(),

                                    TextInput::make('student_code')
                                        ->label(__('app.student_code'))
                                        ->required()
                                        ->maxLength(50)
                                        ->unique(ignoreRecord: true),

                                    TextInput::make('name_en')
                                        ->label(__('app.name_en'))
                                        ->maxLength(150),

                                    TextInput::make('name_bn')
                                        ->label(__('app.name_bn'))
                                        ->maxLength(150),

                                    DatePicker::make('date_of_birth')
                                        ->label(__('app.date_of_birth'))
                                        ->native(false)
                                        ->maxDate(now()),

                                    Select::make('gender')
                                        ->label(__('app.gender'))
                                        ->options([
                                            'male' => __('app.male'),
                                            'female' => __('app.female'),
                                        ]),

                                    Select::make('blood_group')
                                        ->label(__('app.blood_group'))
                                        ->options([
                                            'A+' => 'A+',
                                            'A-' => 'A-',
                                            'B+' => 'B+',
                                            'B-' => 'B-',
                                            'AB+' => 'AB+',
                                            'AB-' => 'AB-',
                                            'O+' => 'O+',
                                            'O-' => 'O-',
                                        ]),

                                    TextInput::make('birth_registration_no')
                                        ->label(__('app.birth_registration_no'))
                                        ->maxLength(50),

                                    TextInput::make('nationality')
                                        ->label(__('app.nationality'))
                                        ->default('Bangladeshi')
                                        ->maxLength(100),
                                ]),

                            Section::make(__('app.status'))
                                ->schema([
                                    Toggle::make('is_active')
                                        ->label(__('app.active'))
                                        ->default(true),
                                ]),
                        ])
                        ->columnSpan(1),

                    // RIGHT COLUMN
                    Grid::make(1)
                        ->schema([
                            Section::make(__('app.contact_information'))
                                ->columns(2)
                                ->schema([
                                    TextInput::make('phone')
                                        ->label(__('app.phone'))
                                        ->tel()
                                        ->maxLength(30),

                                    TextInput::make('email')
                                        ->label(__('app.email'))
                                        ->email()
                                        ->maxLength(255),
                                ]),

                            Section::make(__('app.address_information'))
                                ->columns(2)
                                ->schema([
                                    Textarea::make('present_address')
                                        ->label(__('app.present_address'))
                                        ->rows(3),

                                    Textarea::make('permanent_address')
                                        ->label(__('app.permanent_address'))
                                        ->rows(3),
                                ]),

                            Section::make(__('app.student_photo'))
                                ->schema([
                                    FileUpload::make('photo_path')
                                        ->label(__('app.photo'))
                                        ->image()
                                        ->disk('public')
                                        ->directory('students')
                                        ->visibility('public')
                                        ->imageEditor(),
                                ]),
                        ])
                        ->columnSpan(1),
                ])
                ->columnSpanFull(),
        ]);
    }
}
