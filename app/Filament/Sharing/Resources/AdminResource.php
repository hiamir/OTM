<?php

namespace App\Filament\Sharing\Resources;

use App\Filament\Sharing\Resources\AdminResource\Pages\CreateAdmin;
use App\Filament\Sharing\Resources\AdminResource\Pages\EditAdmin;
use App\Filament\Sharing\Resources\AdminResource\Pages\ListAdmins;
use App\Mail\PasswordMail;
use App\Models\Admin;
use App\Models\Role;
use App\Traits\Actions;
use App\Traits\Helper;
use App\Traits\Sharing;
use App\Traits\SpatieAccess;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\HtmlString;

class AdminResource extends Resource
{
	protected static ?string $model = Admin::class;

	protected static ?string $slug = 'admin';

    public static function getRoutePrefix(): string
    {
        return 'admin'; // This should match what you want in your route
    }

    public static function getRouteBaseName(?string $panel = null): string
    {
        return 'filament.admin.resources.' . static::getSlug();
    }

//    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

	protected static ?int $navigationSort = 1;




//    public static function getNavigationIcon(): string
//    {
//        return 'heroicon-o-user-group';
//    }

	public static function getNavigationGroup(): ?string
	{
		return 'Authorization';
	}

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


							Actions::personRoles(self::$slug),

							Actions::ResetPassword(),


							Tables\Actions\DeleteAction::make()->action(function($record){

							   $record->delete();
                            }),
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
		return [];
	}


	public static function getPages(): array
	{
		return [
			'index' => ListAdmins::route('/'),
			'create' => CreateAdmin::route('/create'),
			'edit' => EditAdmin::route('/{record}/edit'),
		];
	}

	public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
	{

		return parent::getEloquentQuery()
            ->whereNot('id', Auth::id());

	}

}
