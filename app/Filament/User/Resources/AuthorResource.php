<?php

namespace App\Filament\User\Resources;

use App\Filament\User\Resources\AuthorResource\Pages;

use App\Models\Author;
use App\Models\User;
use App\Traits\Actions;
use App\Traits\Sharing;
use App\Traits\SpatieAccess;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Table;
use Illuminate\Auth\Access\Response;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuthorResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $slug = 'authors';

    protected static ?string $modelLabel = 'Author';

    protected static ?int $navigationSort = 1;

    public Model $User;



    public static function form(Form $form): Form
    {
        return Sharing::personForm($form);
    }


    public static function table(Table $table): Table
    {
        return $table
            ->columns(
                [
                    Sharing::personTableColumns()
                ]
            )
            ->filters(
                [
                    Tables\Filters\TrashedFilter::make(),
                ]
            )
            ->actions(
                [
                    ActionGroup::make(
                        [
                            Tables\Actions\EditAction::make(),


                            Actions::ResetPassword(),


                            Tables\Actions\DeleteAction::make(),
                            Tables\Actions\ForceDeleteAction::make(),
                            Tables\Actions\RestoreAction::make(),
                        ]
                    ),
                ]
            )
            ->bulkActions(
                [
                    Tables\Actions\BulkActionGroup::make(
                        [
                            Tables\Actions\DeleteBulkAction::make(),
                            Tables\Actions\ForceDeleteBulkAction::make(),
                            Tables\Actions\RestoreBulkAction::make(),
                        ]
                    ),
                ]
            );
    }


    public static function getRelations(): array
    {
        return [
//            TeamsRelationManager::class
        ];
    }


    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAuthors::route('/'),
            'create' => Pages\CreateAuthor::route('/create'),
            'edit' => Pages\EditAuthor::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereNot('id', Auth::id());

    }

}
