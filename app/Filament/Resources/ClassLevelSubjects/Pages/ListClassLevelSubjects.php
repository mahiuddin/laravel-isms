<?php

namespace App\Filament\Resources\ClassLevelSubjects\Pages;

use App\Filament\Resources\ClassLevelSubjects\ClassLevelSubjectResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListClassLevelSubjects extends ListRecords
{
    protected static string $resource = ClassLevelSubjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}