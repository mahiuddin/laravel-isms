<?php

namespace App\Filament\Resources\StudentEnrolments\Pages;

use App\Filament\Resources\StudentEnrolments\StudentEnrolmentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListStudentEnrolments extends ListRecords
{
    protected static string $resource = StudentEnrolmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
