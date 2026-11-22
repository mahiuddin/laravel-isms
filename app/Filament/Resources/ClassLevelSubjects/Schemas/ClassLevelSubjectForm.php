<?php

namespace App\Filament\Resources\ClassLevelSubjects\Schemas;

use App\Models\ClassLevel;
use App\Models\ClassLevelSubject;
use App\Models\Institution;
use App\Models\Subject;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Unique;

class ClassLevelSubjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Class Subject Assignment')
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
                            $set('class_level_id', null);
                            $set('subject_id', null);
                        }),

                    Select::make('class_level_id')
                        ->label('Class Level')
                        ->options(fn (Get $get) => ClassLevel::query()
                            ->where('institution_id', $get('institution_id'))
                            ->where('is_active', true)
                            ->with('educationProgramme')
                            ->orderBy('sort_order')
                            ->get()
                            ->mapWithKeys(fn ($level) => [
                                $level->id => $level->name . ' — ' .
                                    $level->educationProgramme->name,
                            ]))
                        ->searchable()
                        ->required()
                        ->live()
                        ->disabled(fn (Get $get) => blank($get('institution_id')))
                        ->afterStateUpdated(function ($set) {
                            $set('subject_id', null);
                        }),

                    Select::make('subject_id')
                        ->label('Subject')
                        ->options(function (Get $get) {
                            $classLevel = ClassLevel::find(
                                $get('class_level_id')
                            );

                            if (! $classLevel) {
                                return [];
                            }

                            return Subject::query()
                                ->where('institution_id', $classLevel->institution_id)
                                ->where(
                                    'education_programme_id',
                                    $classLevel->education_programme_id
                                )
                                ->where('is_active', true)
                                ->orderBy('sort_order')
                                ->pluck('name', 'id');
                        })
                        ->searchable()
                        ->required()
                        ->disabled(fn (Get $get) => blank($get('class_level_id')))
                        ->unique(
                            table: 'class_level_subjects',
                            column: 'subject_id',
                            ignoreRecord: true,
                            modifyRuleUsing: function (
                                Unique $rule,
                                Get $get
                            ): Unique {
                                return $rule->where(
                                    'class_level_id',
                                    $get('class_level_id')
                                );
                            }
                        )
                        ->validationMessages([
                            'unique' => 'This subject is already assigned to the selected class level.',
                        ]),

                    TextInput::make('sort_order')
                        ->label('Display Order')
                        ->numeric()
                        ->integer()
                        ->default(0)
                        ->required(),

                    Toggle::make('is_compulsory')
                        ->label('Compulsory Subject')
                        ->default(true),

                    Toggle::make('is_active')
                        ->label('Active')
                        ->default(true),
                ])
                ->columns(2),
        ]);
    }
}
