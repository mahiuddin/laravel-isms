<?php

namespace App\Filament\Resources\ClassLevelSubjects\Pages;

use App\Filament\Resources\ClassLevelSubjects\ClassLevelSubjectResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditClassLevelSubject extends EditRecord
{
    protected static string $resource = ClassLevelSubjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}