<?php

namespace App\Filament\Resources\Students\RelationManagers;

use Filament\Actions\AttachAction;
use Filament\Actions\DetachAction;
use Filament\Actions\DetachBulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class GuardiansRelationManager extends RelationManager
{
    protected static string $relationship = 'guardians';

    protected static ?string $title = 'Guardians';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name_en')
            ->columns([
                TextColumn::make('name_en')
                    ->label(__('app.guardian'))
                    ->searchable(),

                TextColumn::make('phone')
                    ->label(__('app.phone')),

                TextColumn::make('relationship')
                    ->label(__('app.relationship'))
                    ->badge(),

                IconColumn::make('is_primary')
                    ->label(__('app.primary_guardian'))
                    ->boolean(),

                IconColumn::make('is_emergency_contact')
                    ->label(__('app.emergency_contact'))
                    ->boolean(),

                IconColumn::make('is_financially_responsible')
                    ->label(__('app.financially_responsible'))
                    ->boolean(),

                IconColumn::make('can_pickup')
                    ->label(__('app.can_pickup'))
                    ->boolean(),
            ])

            ->headerActions([
                AttachAction::make()
                    ->label('Link Guardian')

                    ->recordSelectSearchColumns([
                        'name_en',
                        'name_bn',
                        'phone',
                    ])

                    // Only show guardians from the same institution.
                    ->recordSelectOptionsQuery(
                        fn (Builder $query) => $query->where(
                            'institution_id',
                            $this->getOwnerRecord()->institution_id
                        )
                    )

                    ->form(fn (AttachAction $action): array => [
                        $action->getRecordSelect(),

                        Select::make('relationship')
                            ->label(__('app.relationship'))
                            ->options([
                                'father' => __('app.father'),
                                'mother' => __('app.mother'),
                                'brother' => __('app.brother'),
                                'sister' => __('app.sister'),
                                'uncle' => __('app.uncle'),
                                'aunt' => __('app.aunt'),
                                'grandfather' => __('app.grandfather'),
                                'grandmother' => __('app.grandmother'),
                                'other' => __('app.other'),
                            ])
                            ->required(),

                        Toggle::make('is_primary')
                            ->label(__('app.primary_guardian')),

                        Toggle::make('is_emergency_contact')
                            ->label(__('app.emergency_contact')),

                        Toggle::make('is_financially_responsible')
                            ->label(__('app.financially_responsible')),

                        Toggle::make('can_pickup')
                            ->label(__('app.can_pickup')),
                    ]),
            ])

            ->recordActions([
                DetachAction::make(),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DetachBulkAction::make(),
                ]),
            ]);
    }
}
