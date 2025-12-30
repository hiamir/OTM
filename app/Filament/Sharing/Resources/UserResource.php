<?php

namespace App\Filament\Sharing\Resources;

use App\Filament\Sharing\Resources\UserResource\Pages;
use App\Filament\Sharing\Resources\UserResource\RelationManagers\UserTeamsRelationManager;
use App\Filament\User\Resources\UserResourceUser\RelationManagers\AddressesRelationManager;
use App\Models\User;
use App\Traits\Actions;
use App\Traits\Helper;
use App\Traits\Sharing;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Support\Colors\Color;
use Filament\Tables;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Columns\Layout\Panel;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $slug = 'user';

    protected static ?string $modelLabel = 'User';

    protected static ?int $navigationSort = 1;

    public Model $User;


//    public static function canAccess(): bool
//    {
//        return false;
//    }

//public static function can(string $action, ?Model $record = null): bool
//{
//  return auth()->user()->checkPermissionTo('view-any User');
//}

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
                    Sharing::personTableColumns(),
                    Panel::make([
                        Split::make([
                            Tables\Columns\TextColumn::make('addresses')
                                ->placeholder('No text.')

                                ->formatStateUsing(fn($state,$record) =>(Helper::getAddressWithDepartment($state->organization_id, $state->department_id)))
                                ->color(fn($state,$record) =>($state->id===$state->current_address->first()->id) ?Color::Fuchsia : 'primary')
                                ->badge()
                        ])
                            ->from('md'),
                    ])->collapsed(true)
                ]
            )->recordUrl(null)
            ->filters(
                [
                    Tables\Filters\TrashedFilter::make()->visible(auth()->user()->hasRole([__('auth.roles.super_user.name'), __('auth.roles.super_admin.name')])),
                    Tables\Filters\SelectFilter::make('roles')
                        ->label('Filter by Role')
                        ->options(
                            fn () => \Spatie\Permission\Models\Role::distinct()->pluck('name')->unique()->values()->mapWithKeys(fn($name) => [$name => $name])->toArray()
                        )
                        ->multiple()
                        ->searchable()
                        ->preload()
                        ->query(function ($query, array $data) {
                            \Log::info('Filter roles data:', ['values' => $data['values'] ?? []]);
                            if (!empty($data['values'])) {
                                $query->whereHas('roles', fn ($q) => $q->whereIn('name', (array) $data['values']));
                            }
                            \Log::info('Query SQL:', ['sql' => $query->toSql(), 'bindings' => $query->getBindings()]);
                        }),
                ]
            )
            ->actions(
                [
                    ActionGroup::make(
                        [
                            Tables\Actions\EditAction::make(),

                            Actions::personRoles(self::$slug),

                            Actions::personAddress(),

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
//        	TeamsRelationManager::class
        AddressesRelationManager::class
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

    public static function getEloquentQuery(): Builder
    {
        $userRoles = auth()->user()->roles->pluck('name')->toArray();
        $acceptedUsers = (array_intersect(['Super User'], $userRoles));
        return (in_array('Super User', $acceptedUsers)) ? parent::getEloquentQuery() : Parent::getEloquentQuery();

    }

    protected static function goTo(string $link, string $title, ?string $tooltip)
    {


        return new HtmlString(Blade::render('filament::components.link', [
            'color' => 'primary',
            'tooltip' => $tooltip,
//            'href' => ,
            'wire.click' => EditAction::make('sdsd')->form([])->action(fn($state) => dd($state)),
            'target' => '_blank',
            'slot' => $title,
            'icon' => 'heroicon-o-globe-alt',
        ]));
    }

    public function editAddressModal(): Action
    {
        return Action::make('edit_address_modal')
            ->modalContent('dadas');
    }

}
