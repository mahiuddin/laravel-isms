<?php

namespace App\Filament\Resources\ClassTeacherAssignments\Schemas;

use App\Models\ClassSection;
use App\Models\Institution;
use App\Models\Teacher;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Unique;

class ClassTeacherAssignmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Class Teacher Details')
                ->columns(2)
                ->schema([
                    Select::make('institution_id')
                        ->label('Institution')
                        ->options(fn () => Institution::where('is_active', true)->pluck('name', 'id'))
                        ->required()
                        ->searchable()
                        ->preload()
                        ->live()
                        ->afterStateUpdated(function ($set) {
                            $set('teacher_id', null);
                            $set('class_section_id', null);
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
                        ->disabled(fn (Get $get) => ! $get('institution_id')),

                    Select::make('class_section_id')
                        ->label('Class Section')
                        ->options(fn (Get $get) => ClassSection::query()
                            ->with('classLevel.educationProgramme')
                            ->where('institution_id', $get('institution_id'))
                            ->where('is_active', true)
                            ->orderBy('academic_year_id')
                            ->get()
                            ->mapWithKeys(fn ($section) => [
                                $section->id => $section->classLevel->name
                                    . ' — ' . $section->classLevel->educationProgramme->name
                                    . ' — Section ' . $section->name,
                            ]))
                        ->searchable()
                        ->preload()
                        ->required()
                        ->disabled(fn (Get $get) => ! $get('institution_id'))
                        ->unique(
                            table: 'class_teacher_assignments',
                            column: 'class_section_id',
                            ignoreRecord: true,
                            modifyRuleUsing: fn (Unique $rule) => $rule,
                        ),

                    DatePicker::make('assigned_date')
                        ->label('Assigned Date')
                        ->default(now()),

                    Textarea::make('remarks')
                        ->rows(3)
                        ->columnSpanFull(),
                ]),
        ]);
    }
}