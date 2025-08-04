<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TaskResource\Pages;
use App\Filament\Resources\TaskResource\RelationManagers;
use App\Models\Task;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Get;
use Rmsramos\Activitylog\RelationManagers\ActivitylogRelationManager;
use Filament\Forms\ComponentContainer;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\TagsColumn;
class TaskResource extends Resource
{
    protected static ?string $model = Task::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Project Management';
    protected static ?int $navigationSort = 3;
    public static function form(Form $form): Form
    {
        return $form->schema([
            Select::make('project_id')
                ->relationship('project', 'name')
                ->searchable()
                ->required()
                ->disabled(fn (Get $get) => filled($get('id')))
                ->reactive(), // Add reactive to trigger updates

            TextInput::make('title')
                ->required()
                ->maxLength(255),

            Textarea::make('description'),

            Select::make('status')
                ->options([
                    'todo' => 'Todo',
                    'in_progress' => 'In Progress',
                    'review' => 'Review',
                    'done' => 'Done',
                ])
                ->required(),

            Select::make('priority')
                ->options([
                    'low' => 'Low',
                    'medium' => 'Medium',
                    'high' => 'High',
                ])
                ->required(),

            DatePicker::make('due_date')->required(),

            Select::make('main_assignee_id')
                ->relationship('mainAssignee', 'name')
                ->searchable()
                ->required(),

            // Hide created_by field for new tasks, show for editing
            Select::make('created_by')
                ->relationship('creator', 'name')
                ->searchable()
                ->required()
                ->hiddenOn('create')
                ->disabled(fn (Get $get) => filled($get('id')))
                ->hidden(fn (Get $get) => empty($get('id'))), // Hide when creating new task

            Select::make('dependencies')
                ->label('Depends on Tasks')
                ->relationship(
                    name: 'dependencies',
                    titleAttribute: 'title',
                    modifyQueryUsing: function ($query, Get $get) use ($form) {
                        $projectId = $get('project_id');
                        $currentTaskId = optional($form->getRecord())->id;

                        return $query
                            ->where('tasks.project_id', $projectId)
                            ->when($currentTaskId, fn ($q) => $q->where('tasks.id', '!=', $currentTaskId));
                    }
                )
                ->multiple()
                ->searchable()
                ->preload()
                ->reactive()
                ->hint('Select tasks this task depends on')
                // Fix: Use empty() instead of strict null comparison
                ->disabled(fn (Get $get) => empty($get('project_id'))),
        ]);
    }
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('project.name')
                    ->label('Project')
                    ->sortable(),

                TextColumn::make('status')
                    ->badge(),

                TextColumn::make('priority'),

                TextColumn::make('due_date')
                    ->date(),

                TextColumn::make('mainAssignee.name')
                    ->label('Main Assignee'),

                // ✅ Dependencies shown as tags, toggleable and hidden by default
                TagsColumn::make('dependencies.title')
                    ->label('Depends On')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                // Add filters if needed
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\HelpRequestsRelationManager::class,
            RelationManagers\NotesRelationManager::class,
            RelationManagers\DependenciesRelationManager::class,
            RelationManagers\TeamsRelationManager::class,
            RelationManagers\UsersRelationManager::class,
            ActivitylogRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTasks::route('/'),
            'create' => Pages\CreateTask::route('/create'),
            'edit' => Pages\EditTask::route('/{record}/edit'),
        ];
    }
}
