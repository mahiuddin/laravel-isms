<?php

namespace App\Filament\Resources\ClassLevels\Schemas;

use App\Models\EducationProgramme;
use App\Models\Institution;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use App\Models\ClassLevel;
use Illuminate\Validation\Rules\Unique;

class ClassLevelForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Class Level Information')
                ->schema([
                    Select::make('institution_id')
                        ->label('Institution')
                        ->options(fn () => Institution::where('is_active', true)->pluck('name', 'id'))
                        ->searchable()
                        ->required()
                        ->live(),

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
                        ->label('Class Level Name')
                        ->required()
                        ->maxLength(100),

                    TextInput::make('code')
                        ->label('Class Level Code')
                        ->required()
                        ->maxLength(30)
                        ->alphaDash()
                        ->unique(
                            table: 'class_levels',
                            column: 'code',
                            ignoreRecord: true,
                            modifyRuleUsing: function (Unique $rule, Get $get): Unique {
                                return $rule
                                    ->where('institution_id', $get('institution_id'))
                                    ->where('education_programme_id', $get('education_programme_id'));
                            }
                        )
                        ->validationMessages([
                            'unique' => 'This class level code already exists for the selected institution and education programme.',
                        ]),

                    TextInput::make('sort_order')
                        ->numeric()
                        ->integer()
                        ->default(0)
                        ->required(),

                    Toggle::make('is_active')
                        ->label('Active')
                        ->default(true),
                ])
                ->columns(2),
        ]);
    }
}