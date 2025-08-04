<?php

namespace App\Filament\Resources\TaskNoteResource\Pages;

use App\Filament\Resources\TaskNoteResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTaskNotes extends ListRecords
{
    protected static string $resource = TaskNoteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
