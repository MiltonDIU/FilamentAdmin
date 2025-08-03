<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Rmsramos\Activitylog\RelationManagers\ActivitylogRelationManager;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';
    public static function getNavigationBadge(): ?string
    {
        return (string) User::count();
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()->schema([
                    TextInput::make('name')->required(),
                    TextInput::make('email')->required()->email(),
                    Forms\Components\Select::make('roles')
                        ->relationship('roles', 'name')
                        ->multiple()
                        ->preload()
                        ->searchable(),
                    TextInput::make('password')->password(),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id'),
                TextColumn::make('name')->searchable(),
                TextColumn::make('email')
                    ->copyable()
                    ->copyMessage('Email copied to clipboard')
                    ->searchable(),
                TextColumn::make('roles.name')->label('Roles')->searchable(),
            ])
            ->filters([
                Tables\Filters\TrashedFilter::make(), // Show soft-deleted filter
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\ForceDeleteAction::make(), // Permanently delete
                Tables\Actions\RestoreAction::make(), // Restore soft-deleted
                Tables\Actions\ReplicateAction::make(), // Duplicate user
                Tables\Actions\ReplicateAction::make()
                    ->form([
                        Forms\Components\TextInput::make('email')
                            ->label('New Email')
                            ->email()
                            ->required()
                            ->unique(User::class, 'email'),
                    ])
                    ->beforeReplicaSaved(function (\Illuminate\Database\Eloquent\Model $replica, array $data): void {
                        $replica->email = $data['email'];
                    }),



            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                ]),
            ])
            // 🔥 Add reorder functionality
            ->reorderable('sort_order') // Column name (if using Spatie)
            ->defaultSort('sort_order') // Optional: Default sorting

            ->modifyQueryUsing(fn (Builder $query) => $query->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]));
    }

    public static function getRelations(): array
    {
        return [
            ActivitylogRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
