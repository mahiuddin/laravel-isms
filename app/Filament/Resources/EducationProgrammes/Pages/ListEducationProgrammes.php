<?php

namespace App\Filament\Resources\EducationProgrammes\Pages;

use App\Filament\Resources\EducationProgrammes\EducationProgrammeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListEducationProgrammes extends ListRecords
{
    protected static string $resource = EducationProgrammeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
