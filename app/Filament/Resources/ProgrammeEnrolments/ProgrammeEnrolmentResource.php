<?php

namespace App\Filament\Resources\ProgrammeEnrolments;

use App\Filament\Resources\ProgrammeEnrolments\Pages;
use App\Filament\Resources\ProgrammeEnrolments\Schemas\ProgrammeEnrolmentForm;
use App\Filament\Resources\ProgrammeEnrolments\Tables\ProgrammeEnrolmentsTable;
use App\Models\ProgrammeEnrolment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class ProgrammeEnrolmentResource extends Resource
{
    protected static ?string $model = ProgrammeEnrolment::class;

    protected static string | UnitEnum | null $navigationGroup = 'Admission Management';
    protected static ?int $navigationSort = 3;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationLabel = 'Programme Enrolments';

    protected static ?string $modelLabel = 'Programme Enrolment';

    protected static ?string $pluralModelLabel = 'Programme Enrolments';

    public static function form(Schema $schema): Schema
    {
        return ProgrammeEnrolmentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProgrammeEnrolmentsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProgrammeEnrolments::route('/'),
            'create' => Pages\CreateProgrammeEnrolment::route('/create'),
            'edit' => Pages\EditProgrammeEnrolment::route('/{record}/edit'),
        ];
    }
}
