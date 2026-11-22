<?php

namespace App\Filament\Resources\StudentEnrolments\Pages;

use App\Filament\Resources\StudentEnrolments\StudentEnrolmentResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditStudentEnrolment extends EditRecord
{
    protected static string $resource = StudentEnrolmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
