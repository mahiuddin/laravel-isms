<?php

namespace App\Filament\Resources\Teachers\Schemas;

use App\Models\Institution;
use App\Models\Teacher;
use App\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Unique;

class TeacherForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(2)
                ->schema([
                    // LEFT COLUMN
                    Grid::make(1)
                        ->schema([
                            Section::make('Institution & Identification')
                                ->columns(2)
                                ->schema([
                                    Select::make('institution_id')
                                        ->label('Institution')
                                        ->options(fn () => Institution::where('is_active', true)->pluck('name', 'id'))
                                        ->searchable()
                                        ->preload()
                                        ->required()
                                        ->live(),

                                    TextInput::make('teacher_code')
                                        ->label('Teacher Code')
                                        ->required()
                                        ->maxLength(50)
                                        ->alphaDash()
                                        ->unique(
                                            table: 'teachers',
                                            column: 'teacher_code',
                                            ignoreRecord: true,
                                            modifyRuleUsing: fn (Unique $rule, Get $get) =>
                                                $rule->where('institution_id', $get('institution_id')),
                                        ),

                                    Select::make('user_id')
                                        ->label('System User Account')
                                        ->helperText('Optional. Link an existing user account to this teacher.')
                                        ->options(function (?Teacher $record): array {
                                            return User::query()
                                                ->where(function ($query) use ($record) {
                                                    $query->whereDoesntHave('teacher');

                                                    if ($record?->user_id) {
                                                        $query->orWhere('users.id', $record->user_id);
                                                    }
                                                })
                                                ->orderBy('name')
                                                ->pluck('name', 'id')
                                                ->all();
                                        })
                                        ->searchable()
                                        ->preload()
                                        ->nullable()
                                        ->unique(
                                            table: 'teachers',
                                            column: 'user_id',
                                            ignoreRecord: true,
                                        ),
                                ]),

                            Section::make('Employment Information')
                                ->columns(2)
                                ->schema([
                                    TextInput::make('designation')
                                        ->maxLength(150),

                                    Select::make('employment_type')
                                        ->options([
                                            'permanent' => 'Permanent',
                                            'temporary' => 'Temporary',
                                            'contractual' => 'Contractual',
                                            'part_time' => 'Part-time',
                                        ])
                                        ->default('permanent')
                                        ->required()
                                        ->native(false),

                                    DatePicker::make('joining_date'),

                                    DatePicker::make('leaving_date')
                                        ->afterOrEqual('joining_date'),

                                    Toggle::make('is_active')
                                        ->label('Active'),

                                    Textarea::make('qualification')
                                        ->label('Educational Qualification')
                                        ->placeholder('Describe degrees, institutions, certifications and other qualifications...')
                                        ->rows(4)
                                        ->columnSpanFull(),

                                    Textarea::make('experience')
                                        ->label('Teaching / Professional Experience')
                                        ->placeholder('Describe previous institutions, teaching positions, subjects and years of experience...')
                                        ->rows(5)
                                        ->columnSpanFull(),

                                    Textarea::make('remarks')
                                        ->rows(3)
                                        ->columnSpanFull(),
                                ]),
                        ])
                        ->columnSpan(1),

                    // RIGHT COLUMN
                    Section::make('Personal Information')
                        ->columns(2)
                        ->schema([
                            TextInput::make('name_en')
                                ->label('Name (English)')
                                ->required()
                                ->maxLength(150),

                            TextInput::make('name_bn')
                                ->label('Name (Bangla)')
                                ->maxLength(150),

                            TextInput::make('father_name')
                                ->label("Father's Name")
                                ->maxLength(150),

                            TextInput::make('mother_name')
                                ->label("Mother's Name")
                                ->maxLength(150),

                            Select::make('blood_group')
                                ->label('Blood Group')
                                ->options([
                                    'A+' => 'A+',
                                    'A-' => 'A-',
                                    'B+' => 'B+',
                                    'B-' => 'B-',
                                    'AB+' => 'AB+',
                                    'AB-' => 'AB-',
                                    'O+' => 'O+',
                                    'O-' => 'O-',
                                ])
                                ->searchable()
                                ->native(false),

                            Select::make('gender')
                                ->options([
                                    'male' => 'Male',
                                    'female' => 'Female',
                                    'other' => 'Other',
                                ])
                                ->native(false),

                            DatePicker::make('date_of_birth')
                                ->label('Date of Birth')
                                ->maxDate(now()),

                            TextInput::make('phone')
                                ->tel()
                                ->maxLength(30),

                            TextInput::make('email')
                                ->email()
                                ->maxLength(255),

                            TextInput::make('emergency_contact_name')
                                ->maxLength(150),

                            TextInput::make('emergency_contact_phone')
                                ->tel()
                                ->maxLength(30),

                            Textarea::make('present_address')
                                ->rows(3)
                                ->columnSpanFull(),

                            Textarea::make('permanent_address')
                                ->rows(3)
                                ->columnSpanFull(),

                            FileUpload::make('photo_path')
                                ->label('Teacher Photo')
                                ->image()
                                ->disk('public')
                                ->directory('teachers')
                                ->imageEditor()
                                ->columnSpanFull(),

                            FileUpload::make('cv_path')
                                ->label('CV / Resume')
                                ->disk('local')
                                ->directory('teacher-cvs')
                                ->visibility('private')
                                ->acceptedFileTypes([
                                    'application/pdf',
                                    'application/msword',
                                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                    'image/jpeg',
                                ])
                                ->maxSize(5120)
                                ->downloadable()
                                ->columnSpanFull(),
                        ])
                        ->columnSpan(1),
                ])
                ->columnSpanFull(),
        ]);
    }
}
