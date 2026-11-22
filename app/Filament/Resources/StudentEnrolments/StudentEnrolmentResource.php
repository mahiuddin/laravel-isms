<?php

namespace App\Filament\Resources\StudentEnrolments;

use App\Filament\Resources\StudentEnrolments\Pages\CreateStudentEnrolment;
use App\Filament\Resources\StudentEnrolments\Pages\EditStudentEnrolment;
use App\Filament\Resources\StudentEnrolments\Pages\ListStudentEnrolments;
use App\Filament\Resources\StudentEnrolments\Schemas\StudentEnrolmentForm;
use App\Filament\Resources\StudentEnrolments\Tables\StudentEnrolmentsTable;
use App\Models\StudentEnrolment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class StudentEnrolmentResource extends Resource
{
    protected static ?string $model = StudentEnrolment::class;

    protected static string | UnitEnum | null $navigationGroup = 'Admission Management';

    protected static ?int $navigationSort = 2;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $recordTitleAttribute = 'Student Enrolment';

    public static function form(Schema $schema): Schema
    {
        return StudentEnrolmentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StudentEnrolmentsTable::configure($table);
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
            'index' => ListStudentEnrolments::route('/'),
            'create' => CreateStudentEnrolment::route('/create'),
            'edit' => EditStudentEnrolment::route('/{record}/edit'),
        ];
    }
}
