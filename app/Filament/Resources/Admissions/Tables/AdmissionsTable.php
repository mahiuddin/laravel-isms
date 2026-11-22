<?php

namespace App\Filament\Resources\Admissions\Tables;

use App\Models\Admission;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AdmissionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('admission_no')
                    ->label('Admission Number')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('student.student_code')
                    ->label('Student ID')
                    ->searchable(),

                TextColumn::make('student.name_en')
                    ->label('Student Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('campus.name')
                    ->label('Campus'),

                TextColumn::make('academicYear.name')
                    ->label('Academic Year'),

                TextColumn::make('admission_type')
                    ->label('Admission Type')
                    ->badge(),

                TextColumn::make('admission_date')
                    ->label('Admission Date')
                    ->date()
                    ->sortable(),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'approved' => 'success',
                        'rejected' => 'danger',
                        'cancelled' => 'gray',
                        default => 'warning',
                    }),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                        'cancelled' => 'Cancelled',
                    ]),

                SelectFilter::make('admission_type')
                    ->options([
                        'new' => 'New Admission',
                        'transfer' => 'Transfer Admission',
                    ]),

                SelectFilter::make('academic_year_id')
                    ->label('Academic Year')
                    ->relationship('academicYear', 'name'),

                SelectFilter::make('campus_id')
                    ->relationship('campus', 'name'),
            ])
            ->recordActions([
                EditAction::make(),

                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Approve Admission')
                    ->modalDescription('Are you sure you want to approve this admission?')
                    ->visible(fn (Admission $record): bool =>
                        $record->status === 'pending'
                    )
                    ->action(fn (Admission $record) => $record->update([
                        'status' => 'approved',
                        'approved_by' => auth()->id(),
                        'approved_at' => now(),
                    ])),

                Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Reject Admission')
                    ->modalDescription('Are you sure you want to reject this admission?')
                    ->visible(fn (Admission $record): bool =>
                        $record->status === 'pending'
                    )
                    ->action(fn (Admission $record) => $record->update([
                        'status' => 'rejected',
                        'approved_by' => null,
                        'approved_at' => null,
                    ])),
            ]);
    }
}
