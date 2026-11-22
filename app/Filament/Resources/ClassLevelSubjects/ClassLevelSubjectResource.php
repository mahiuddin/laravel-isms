<?php

namespace App\Filament\Resources\ClassLevelSubjects;

use App\Filament\Resources\ClassLevelSubjects\Pages;
use App\Filament\Resources\ClassLevelSubjects\Schemas\ClassLevelSubjectForm;
use App\Filament\Resources\ClassLevelSubjects\Tables\ClassLevelSubjectsTable;
use App\Models\ClassLevelSubject;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class ClassLevelSubjectResource extends Resource
{
    protected static ?string $model = ClassLevelSubject::class;

    protected static string | \UnitEnum | null $navigationGroup = 'Academic Setup';
    protected static ?int $navigationSort = 4;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationLabel = 'Class Subjects';

    protected static ?string $modelLabel = 'Class Subject';

    protected static ?string $pluralModelLabel = 'Class Subjects';

    public static function form(Schema $schema): Schema
    {
        return ClassLevelSubjectForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ClassLevelSubjectsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListClassLevelSubjects::route('/'),
            'create' => Pages\CreateClassLevelSubject::route('/create'),
            'edit' => Pages\EditClassLevelSubject::route('/{record}/edit'),
        ];
    }
}
