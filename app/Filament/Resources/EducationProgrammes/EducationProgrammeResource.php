<?php

namespace App\Filament\Resources\EducationProgrammes;

use App\Filament\Resources\EducationProgrammes\Pages\CreateEducationProgramme;
use App\Filament\Resources\EducationProgrammes\Pages\EditEducationProgramme;
use App\Filament\Resources\EducationProgrammes\Pages\ListEducationProgrammes;
use App\Filament\Resources\EducationProgrammes\Schemas\EducationProgrammeForm;
use App\Filament\Resources\EducationProgrammes\Tables\EducationProgrammesTable;
use App\Models\EducationProgramme;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class EducationProgrammeResource extends Resource
{
    protected static ?string $model = EducationProgramme::class;

    protected static ?string $recordTitleAttribute = 'Education Program';
    protected static ?string $navigationLabel = 'Education Program';
    protected static ?int $navigationSort = 3;
    protected static string | UnitEnum | null $navigationGroup = 'Institution Setup';
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-building-library';

    public static function getNavigationLabel(): string
    {
        return __('app.education_programmes');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('app.institution_setup');
    }

    public static function form(Schema $schema): Schema
    {
        return EducationProgrammeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EducationProgrammesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEducationProgrammes::route('/'),
            'create' => CreateEducationProgramme::route('/create'),
            'edit' => EditEducationProgramme::route('/{record}/edit'),
        ];
    }
}
