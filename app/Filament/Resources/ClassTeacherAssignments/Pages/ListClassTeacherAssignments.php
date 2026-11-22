<?php

namespace App\Filament\Resources\ClassTeacherAssignments\Pages;

use App\Filament\Resources\ClassTeacherAssignments\ClassTeacherAssignmentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListClassTeacherAssignments extends ListRecords
{
    protected static string $resource = ClassTeacherAssignmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}