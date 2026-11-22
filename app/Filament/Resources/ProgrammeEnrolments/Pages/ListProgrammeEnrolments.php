<?php

namespace App\Filament\Resources\ProgrammeEnrolments\Pages;

use App\Filament\Resources\ProgrammeEnrolments\ProgrammeEnrolmentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListProgrammeEnrolments extends ListRecords
{
    protected static string $resource = ProgrammeEnrolmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}