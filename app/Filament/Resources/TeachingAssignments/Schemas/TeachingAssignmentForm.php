<?php

namespace App\Filament\Resources\TeachingAssignments\Schemas;

use App\Models\ClassLevelSubject;
use App\Models\ClassSection;
use App\Models\Institution;
use App\Models\Subject;
use App\Models\Teacher;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Unique;

class TeachingAssignmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Assignment Details')
                ->columns(2)
                ->schema([
                    Select::make('institution_id')
                        ->label('Institution')
                        ->options(fn () => Institution::where('is_active', true)->pluck('name', 'id'))
                        ->required()
                        ->searchable()
                        ->preload()
                        ->live()
                        ->afterStateUpdated(function (Set $set) {
                            $set('teacher_id', null);
                            $set('class_section_id', null);
                            $set('subject_id', null);
                        }),

                    Select::make('teacher_id')
                        ->label('Teacher')
                        ->options(fn (Get $get) => Teacher::query()
                            ->where('institution_id', $get('institution_id'))
                            ->where('is_active', true)
                            ->orderBy('name_en')
                            ->pluck('name_en', 'id'))
                        ->searchable()
                        ->preload()
                        ->required()
                        ->live()
                        ->disabled(fn (Get $get) => ! $get('institution_id')),

                    Select::make('class_section_id')
                        ->label('Class Section')
                        ->options(fn (Get $get) => ClassSection::query()
                            ->with('classLevel.educationProgramme')
                            ->where('institution_id', $get('institution_id'))
                            ->where('is_active', true)
                            ->get()
                            ->mapWithKeys(fn ($section) => [
                                $section->id => $section->classLevel->name
                                    . ' — ' . $section->classLevel->educationProgramme->name
                                    . ' — Section ' . $section->name,
                            ]))
                        ->searchable()
                        ->preload()
                        ->required()
                        ->live()
                        ->disabled(fn (Get $get) => ! $get('institution_id'))
                        ->afterStateUpdated(fn (Set $set) => $set('subject_id', null)),

                    Select::make('subject_id')
                        ->label('Subject')
                        ->options(function (Get $get): array {
                            $sectionId = $get('class_section_id');

                            if (! $sectionId) {
                                return [];
                            }

                            $section = ClassSection::with('classLevel')->find($sectionId);

                            if (! $section) {
                                return [];
                            }

                            return Subject::query()
                                ->where('institution_id', $section->institution_id)
                                ->where('education_programme_id', $section->classLevel->education_programme_id)
                                ->whereHas('classLevelSubjects', function ($query) use ($section) {
                                    $query->where('class_level_id', $section->class_level_id)
                                        ->where('is_active', true);
                                })
                                ->orderBy('sort_order')
                                ->orderBy('name')
                                ->pluck('name', 'id')
                                ->all();
                        })
                        ->searchable()
                        ->preload()
                        ->required()
                        ->disabled(fn (Get $get) => ! $get('class_section_id'))
                        ->unique(
                            table: 'teaching_assignments',
                            column: 'subject_id',
                            ignoreRecord: true,
                            modifyRuleUsing: fn (Unique $rule, Get $get) =>
                                $rule->where('class_section_id', $get('class_section_id')),
                        ),

                    DatePicker::make('assigned_date')
                        ->label('Assigned Date'),

                    DatePicker::make('end_date')
                        ->label('End Date')
                        ->afterOrEqual('assigned_date'),

                    Toggle::make('is_active')
                        ->label('Active Assignment')
                        ->default(true),

                    Textarea::make('remarks')
                        ->rows(3)
                        ->columnSpanFull(),
                ]),
        ]);
    }
}