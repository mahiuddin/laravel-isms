<?php

namespace App\Filament\Resources\ClassEnrolments\Pages;

use App\Filament\Resources\ClassEnrolments\ClassEnrolmentResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditClassEnrolment extends EditRecord
{
    protected static string $resource = ClassEnrolmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}