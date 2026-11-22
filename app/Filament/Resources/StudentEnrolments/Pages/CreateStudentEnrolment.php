<?php

namespace App\Filament\Resources\StudentEnrolments\Pages;

use App\Filament\Resources\StudentEnrolments\StudentEnrolmentResource;
use Filament\Resources\Pages\CreateRecord;

class CreateStudentEnrolment extends CreateRecord
{
    protected static string $resource = StudentEnrolmentResource::class;
}
