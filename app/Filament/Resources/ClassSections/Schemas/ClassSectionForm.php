<?php

namespace App\Filament\Resources\ClassSections\Schemas;

use App\Models\AcademicYear;
use App\Models\Campus;
use App\Models\ClassLevel;
use App\Models\Institution;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Unique;

class ClassSectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Class Section Information')
                ->schema([
                    Select::make('institution_id')
                        ->label('Institution')
                        ->options(fn () => Institution::where('is_active', true)->pluck('name', 'id'))
                        ->searchable()
                        ->required()
                        ->live()
                        ->afterStateUpdated(function (Set $set) {
                            $set('campus_id', null);
                            $set('academic_year_id', null);
                            $set('class_level_id', null);
                        }),

                    Select::make('campus_id')
                        ->label('Campus')
                        ->options(fn (Get $get) => Campus::query()
                            ->where('institution_id', $get('institution_id'))
                            ->where('is_active', true)
                            ->pluck('name', 'id'))
                        ->searchable()
                        ->required()
                        ->disabled(fn (Get $get) => blank($get('institution_id'))),

                    Select::make('academic_year_id')
                        ->label('Academic Year')
                        ->options(fn (Get $get) => AcademicYear::query()
                            ->where('institution_id', $get('institution_id'))
                            ->where('is_active', true)
                            ->orderByDesc('start_date')
                            ->pluck('name', 'id'))
                        ->searchable()
                        ->required()
                        ->disabled(fn (Get $get) => blank($get('institution_id'))),

                    Select::make('class_level_id')
                        ->label('Class Level')
                        ->options(fn (Get $get) => ClassLevel::query()
                            ->where('institution_id', $get('institution_id'))
                            ->where('is_active', true)
                            ->orderBy('sort_order')
                            ->pluck('name', 'id'))
                        ->searchable()
                        ->required()
                        ->disabled(fn (Get $get) => blank($get('institution_id'))),

                    TextInput::make('name')
                        ->label('Section Name')
                        ->required()
                        ->maxLength(100)
                        ->placeholder('Section A'),

                    TextInput::make('code')
                        ->label('Section Code')
                        ->required()
                        ->maxLength(30)
                        ->alphaDash()
                        ->placeholder('A')
                        ->unique(
                            table: 'class_sections',
                            column: 'code',
                            ignoreRecord: true,
                            modifyRuleUsing: function (Unique $rule, Get $get): Unique {
                                return $rule
                                    ->where('campus_id', $get('campus_id'))
                                    ->where('academic_year_id', $get('academic_year_id'))
                                    ->where('class_level_id', $get('class_level_id'));
                            }
                        )
                        ->validationMessages([
                            'unique' => 'This section code already exists for the selected campus, academic year and class level.',
                        ]),

                    TextInput::make('capacity')
                        ->label('Student Capacity')
                        ->numeric()
                        ->integer()
                        ->minValue(1)
                        ->nullable(),

                    Toggle::make('is_active')
                        ->label('Active')
                        ->default(true),
                ])
                ->columns(2),
        ]);
    }
}