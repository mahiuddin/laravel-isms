<?php

namespace App\Filament\Resources\Admissions\Schemas;

use App\Models\Student;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\DateTimePicker;
use App\Models\Admission;

class AdmissionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('institution_id')
                ->label('Institution')
                ->relationship('institution', 'name')
                ->searchable()
                ->preload()
                ->required()
                ->disabled(fn (string $operation) => $operation === 'edit'),

            Select::make('campus_id')
                ->label('Campus')
                ->relationship('campus', 'name')
                ->searchable()
                ->preload()
                ->required(),

            Select::make('student_id')
                ->label('Student')
                ->relationship(
                    'student',
                    'student_code',
                    modifyQueryUsing: function (
                        Builder $query,
                        ?Admission $record
                    ): Builder {
                        return $query->where(function (Builder $query) use ($record) {
                            $query->whereDoesntHave('admission');

                            if ($record) {
                                $query->orWhere('students.id', $record->student_id);
                            }
                        });
                    }
                )
                ->getOptionLabelFromRecordUsing(
                    fn (Student $record): string =>
                        $record->student_code . ' — ' .
                        ($record->name_en ?? $record->name_bn ?? 'Unnamed Student')
                )
                ->searchable(['student_code', 'name_en', 'name_bn'])
                ->preload()
                ->required()
                ->disabled(fn (string $operation) => $operation === 'edit')
                ->helperText(
                    'New admissions can only be created for students without an existing admission.'
                ),

            Select::make('academic_year_id')
                ->label('Admission Academic Year')
                ->relationship('academicYear', 'name')
                ->searchable()
                ->preload()
                ->required(),

            DatePicker::make('application_date')
                ->label('Application Date')
                ->native(false)
                ->required(),

            DatePicker::make('admission_date')
                ->label('Admission Date')
                ->native(false)
                ->afterOrEqual('application_date'),

            Select::make('admission_type')
                ->label('Admission Type')
                ->options([
                    'new' => 'New Admission',
                    'transfer' => 'Transfer Admission',
                ])
                ->default('new')
                ->required(),

            Select::make('status')
                ->label('Admission Status')
                ->options([
                    'pending' => 'Pending',
                    'approved' => 'Approved',
                    'rejected' => 'Rejected',
                    'cancelled' => 'Cancelled',
                ])
                ->required()
                ->default('pending'),

            Select::make('approved_by')
                ->label('Approval User')
                ->relationship('approver', 'name')
                ->searchable()
                ->preload()
                ->nullable(),

            DateTimePicker::make('approved_at')
                ->label('Approval Date & Time')
                ->native(false)
                ->seconds(false)
                ->nullable(),    

            Textarea::make('remarks')
                ->label('Remarks')
                ->rows(4)
                ->columnSpanFull(),
        ]);
    }
}
