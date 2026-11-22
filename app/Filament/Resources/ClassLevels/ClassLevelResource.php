<?php

namespace App\Filament\Resources\ClassLevels;

use App\Filament\Resources\ClassLevels\Pages\CreateClassLevel;
use App\Filament\Resources\ClassLevels\Pages\EditClassLevel;
use App\Filament\Resources\ClassLevels\Pages\ListClassLevels;
use App\Filament\Resources\ClassLevels\Schemas\ClassLevelForm;
use App\Filament\Resources\ClassLevels\Tables\ClassLevelsTable;
use App\Models\ClassLevel;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class ClassLevelResource extends Resource
{
    protected static ?string $model = ClassLevel::class;

    protected static string | UnitEnum | null $navigationGroup = 'Academic Setup';

    protected static ?int $navigationSort = 3;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationLabel = 'Class Levels';

    protected static ?string $modelLabel = 'Class Level';

    protected static ?string $pluralModelLabel = 'Class Levels';

    public static function form(Schema $schema): Schema
    {
        return ClassLevelForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ClassLevelsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListClassLevels::route('/'),
            'create' => CreateClassLevel::route('/create'),
            'edit' => EditClassLevel::route('/{record}/edit'),
        ];
    }
}