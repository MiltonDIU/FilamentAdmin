<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TaskNoteResource\Pages;
use App\Filament\Resources\TaskNoteResource\RelationManagers;
use App\Models\TaskNote;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Models\Task;
use App\Models\User;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextareaColumn;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Rmsramos\Activitylog\RelationManagers\ActivitylogRelationManager;

class TaskNoteResource extends Resource
{
    protected static ?string $model = TaskNote::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationGroup = 'Project Management';
    protected static ?int $navigationSort = 4;
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        // Show only files uploaded by the currently logged-in user
        if (!auth()->user()->hasRole('super_admin')) {
            $query->where('user_id', auth()->id());
        }
        return $query;
    }
    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Select::make('task_id')
                ->label('Task')
                ->relationship('task', 'title')
                ->searchable()
                ->required(),

            Select::make('user_id')
                ->label('User')
                ->relationship('user', 'name')
                ->searchable()->disabled(fn (Forms\Get $get) => filled($get('id')))
                ->required(),

            Textarea::make('note')
                ->required()
                ->rows(5)
                ->maxLength(2000)
                ->autosize(),
        ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table->columns([
            TextColumn::make('task.title')->label('Task')->sortable()->searchable(),
            // ✅ Show Project Name via task.project.name
            TextColumn::make('task.project.name')
                ->label('Project')
                ->sortable()
                ->searchable(),

            TextColumn::make('user.name')->label('Author')->sortable()->searchable(),
            TextColumn::make('note')->limit(50)->wrap()->label('Note'),
            TextColumn::make('created_at')->since()->sortable(),
        ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            // Optional: Add relation managers if needed

            ActivitylogRelationManager::class,

        ];
    }


    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTaskNotes::route('/'),
            'create' => Pages\CreateTaskNote::route('/create'),
            'edit' => Pages\EditTaskNote::route('/{record}/edit'),
        ];
    }
}
