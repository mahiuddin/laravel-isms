<?php

namespace App\Filament\Resources\Guardians;

use App\Filament\Resources\Guardians\Pages;
use App\Filament\Resources\Guardians\Schemas\GuardianForm;
use App\Filament\Resources\Guardians\Tables\GuardiansTable;
use App\Models\Guardian;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class GuardianResource extends Resource
{
    protected static ?string $model = Guardian::class;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-user-group';

    //protected static string | UnitEnum | null $navigationGroup = 'Student Management';
    public static function getNavigationGroup(): ?string
    {
        return __('app.student_management');
    }

    public static function getNavigationLabel(): string
    {
        return __('app.guardians');
    }

    public static function getModelLabel(): string
    {
        return __('app.guardian');
    }

    public static function getPluralModelLabel(): string
    {
        return __('app.guardians');
    }

    public static function form(Schema $schema): Schema
    {
        return GuardianForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GuardiansTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGuardians::route('/'),
            'create' => Pages\CreateGuardian::route('/create'),
            'edit' => Pages\EditGuardian::route('/{record}/edit'),
        ];
    }
}
