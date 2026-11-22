<?php

namespace App\Filament\Resources\ClassTeacherAssignments;

use App\Filament\Resources\ClassTeacherAssignments\Pages;
use App\Filament\Resources\ClassTeacherAssignments\Schemas\ClassTeacherAssignmentForm;
use App\Filament\Resources\ClassTeacherAssignments\Tables\ClassTeacherAssignmentsTable;
use App\Filament\Resources\ClassTeacherAssignments\RelationManagers\HistoriesRelationManager;
use App\Models\ClassTeacherAssignment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class ClassTeacherAssignmentResource extends Resource
{
    protected static ?string $model = ClassTeacherAssignment::class;

    protected static string | UnitEnum | null $navigationGroup = 'Staff Management';

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationLabel = 'Class Teacher Assignments';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return ClassTeacherAssignmentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ClassTeacherAssignmentsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListClassTeacherAssignments::route('/'),
            'create' => Pages\CreateClassTeacherAssignment::route('/create'),
            'edit' => Pages\EditClassTeacherAssignment::route('/{record}/edit'),
        ];
    }

    public static function getRelations(): array
    {
        return [
            HistoriesRelationManager::class,
        ];
    }
}