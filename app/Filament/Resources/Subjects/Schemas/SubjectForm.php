<?php

namespace App\Filament\Resources\Subjects\Schemas;

use App\Models\EducationProgramme;
use App\Models\Institution;
use App\Models\Subject;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Unique;

class SubjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Subject Information')
                ->schema([
                    Select::make('institution_id')
                        ->label('Institution')
                        ->options(fn () => Institution::query()
                            ->where('is_active', true)
                            ->pluck('name', 'id'))
                        ->searchable()
                        ->required()
                        ->live()
                        ->afterStateUpdated(function ($set) {
                            $set('education_programme_id', null);
                        }),

                    Select::make('education_programme_id')
                        ->label('Education Programme')
                        ->options(fn (Get $get) => EducationProgramme::query()
                            ->where('institution_id', $get('institution_id'))
                            ->where('is_active', true)
                            ->pluck('name', 'id'))
                        ->searchable()
                        ->required()
                        ->live()
                        ->disabled(fn (Get $get) => blank($get('institution_id'))),

                    TextInput::make('name')
                        ->label('Subject Name')
                        ->required()
                        ->maxLength(150),

                    TextInput::make('name_bn')
                        ->label('Subject Name (Bangla)')
                        ->maxLength(150),

                    TextInput::make('code')
                        ->label('Subject Code')
                        ->required()
                        ->maxLength(30)
                        ->alphaDash()
                        ->unique(
                            table: 'subjects',
                            column: 'code',
                            ignoreRecord: true,
                            modifyRuleUsing: function (
                                Unique $rule,
                                Get $get
                            ): Unique {
                                return $rule
                                    ->where('institution_id', $get('institution_id'))
                                    ->where(
                                        'education_programme_id',
                                        $get('education_programme_id')
                                    );
                            }
                        )
                        ->validationMessages([
                            'unique' => 'This subject code already exists for the selected institution and programme.',
                        ]),

                    TextInput::make('sort_order')
                        ->label('Display Order')
                        ->numeric()
                        ->integer()
                        ->default(0)
                        ->required(),

                    Textarea::make('description')
                        ->label('Description')
                        ->rows(3)
                        ->columnSpanFull(),

                    Toggle::make('is_active')
                        ->label('Active')
                        ->default(true),
                ])
                ->columns(2),
        ]);
    }
}
