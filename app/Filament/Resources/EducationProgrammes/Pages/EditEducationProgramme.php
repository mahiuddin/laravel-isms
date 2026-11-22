<?php

namespace App\Filament\Resources\EducationProgrammes\Pages;

use App\Filament\Resources\EducationProgrammes\EducationProgrammeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditEducationProgramme extends EditRecord
{
    protected static string $resource = EducationProgrammeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
