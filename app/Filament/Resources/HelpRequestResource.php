<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HelpRequestResource\Pages;
use App\Filament\Resources\HelpRequestResource\RelationManagers;
use App\Models\HelpRequest;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Models\Task;
use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextareaColumn;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Rmsramos\Activitylog\RelationManagers\ActivitylogRelationManager;

class HelpRequestResource extends Resource
{
    protected static ?string $model = HelpRequest::class;
    protected static ?string $navigationIcon = 'heroicon-o-question-mark-circle';
    protected static ?string $navigationGroup = 'Project Management';
    protected static ?int $navigationSort = 5;

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Select::make('task_id')
                ->label('Task')
                ->relationship('task', 'title')
                ->searchable()
                ->required(),

            Select::make('requested_by')
                ->label('Requested By')
                ->relationship('requester', 'name')
                ->searchable()
                ->required(),

            Select::make('assigned_to')
                ->label('Assigned To')
                ->relationship('requestee', 'name')
                ->searchable(),

            Select::make('status')
                ->options([
                    'pending' => 'Pending',
                    'in_progress' => 'In Progress',
                    'resolved' => 'Resolved',
                    'rejected' => 'Rejected',
                ])
                ->default('pending')
                ->required(),

            Textarea::make('message')
                ->label('Request Message')
                ->required()
                ->autosize(),

            Textarea::make('response')
                ->label('Response')
                ->nullable()
                ->autosize(),
        ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table->columns([
            TextColumn::make('task.title')->label('Task')->sortable()->searchable(),
            TextColumn::make('task.project.name')
                ->label('Project')
                ->sortable()
                ->searchable(),

            TextColumn::make('requester.name')->label('Requested By')->sortable()->searchable(),
            TextColumn::make('assignee.name')->label('Assigned To')->sortable()->searchable(),
            BadgeColumn::make('status')
                ->colors([
                    'pending' => 'gray',
                    'in_progress' => 'warning',
                    'resolved' => 'success',
                    'rejected' => 'danger',
                ])
                ->label('Status'),
            TextColumn::make('created_at')->since()->label('Requested At'),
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
            // You can define a RelationManager for Task if needed
            ActivitylogRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHelpRequests::route('/'),
            'create' => Pages\CreateHelpRequest::route('/create'),
            'edit' => Pages\EditHelpRequest::route('/{record}/edit'),
        ];
    }
}
