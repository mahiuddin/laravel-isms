<?php

namespace App\Filament\Resources\ClassEnrolments;

use App\Filament\Resources\ClassEnrolments\Pages\CreateClassEnrolment;
use App\Filament\Resources\ClassEnrolments\Pages\EditClassEnrolment;
use App\Filament\Resources\ClassEnrolments\Pages\ListClassEnrolments;
use App\Filament\Resources\ClassEnrolments\Schemas\ClassEnrolmentForm;
use App\Filament\Resources\ClassEnrolments\Tables\ClassEnrolmentsTable;
use App\Models\ClassEnrolment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class ClassEnrolmentResource extends Resource
{
    protected static ?string $model = ClassEnrolment::class;

    protected static string | UnitEnum | null $navigationGroup = 'Admission Management';

    protected static ?int $navigationSort = 4;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationLabel = 'Class Enrolments';

    protected static ?string $modelLabel = 'Class Enrolment';

    protected static ?string $pluralModelLabel = 'Class Enrolments';

    public static function form(Schema $schema): Schema
    {
        return ClassEnrolmentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ClassEnrolmentsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListClassEnrolments::route('/'),
            'create' => CreateClassEnrolment::route('/create'),
            'edit' => EditClassEnrolment::route('/{record}/edit'),
        ];
    }
}