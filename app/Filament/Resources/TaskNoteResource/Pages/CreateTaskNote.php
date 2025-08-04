<?php

namespace App\Filament\Resources\TaskNoteResource\Pages;

use App\Filament\Resources\TaskNoteResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateTaskNote extends CreateRecord
{
    protected static string $resource = TaskNoteResource::class;
}
