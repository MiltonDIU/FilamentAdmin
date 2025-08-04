<?php

namespace App\Filament\Resources\TaskNoteResource\Pages;

use App\Filament\Resources\TaskNoteResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTaskNote extends EditRecord
{
    protected static string $resource = TaskNoteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
