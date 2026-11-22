<?php

namespace App\Filament\Resources\ClassEnrolments\Pages;

use App\Filament\Resources\ClassEnrolments\ClassEnrolmentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListClassEnrolments extends ListRecords
{
    protected static string $resource = ClassEnrolmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}