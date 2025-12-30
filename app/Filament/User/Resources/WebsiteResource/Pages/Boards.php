<?php

namespace App\Filament\User\Resources\WebsiteResource\Pages;

use App\Filament\User\Resources\WebsiteResource;
use App\Filament\User\Resources\WebsiteResource\RelationManagers\PageSectionsRelationManager;
use App\Models\Role;
use AymanAlhattami\FilamentPageWithSidebar\Traits\HasPageSidebar;
use Filament\Actions;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class Boards extends ManageRelatedRecords
{
    use HasPageSidebar;

    protected static string $resource = WebsiteResource::class;

    protected static string $relationship = 'boards';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public mixed $parentRecord;

    public static function getNavigationLabel(): string
    {
        return 'Boards';
    }

    public function mount(int|string $record): void
    {
        $this->parentRecord = Route::current()->parameter('record');
        parent::mount($record);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make([
                    TextInput::make('name')
                        ->required()
                        ->maxLength(255),
                    Select::make('roles')
                        ->label('Roles')
                        ->multiple()
                        ->searchable()
                        ->preload()
                        ->options(function () {
                            $roles = Role::query()
                                ->orderBy('name')
                                ->get();
                            $grouped = $roles->groupBy(function ($role) {
                                return strtoupper(substr($role->name, 0, 1));
                            })->sortKeys();
                            $options = [];
                            foreach ($grouped as $letter => $group) {
                                $options[$letter] = $group->pluck('name', 'id')->toArray();
                            }
                            Log::debug('Role options for form', [
                                'options' => $options,
                                'total_roles' => $roles->count(),
                                'grouped_letters' => array_keys($options),
                            ]);
                            return $options;
                        })
                        ->default(function ($record) {
                            if (!$record) {
                                Log::debug('No record provided for default roles', [
                                    'record' => null,
                                ]);
                                return [];
                            }
                            $roleIds = DB::table('model_has_roles')
                                ->where('model_type', 'App\Models\Board')
                                ->where('model_id', $record->id)
                                ->pluck('role_id')
                                ->toArray();
                            Log::debug('Default roles for record', [
                                'record_id' => $record->id,
                                'model_type' => 'App\Models\Board',
                                'role_ids' => $roleIds,
                                'roles_count' => count($roleIds),
                                'roles_relationship' => $record->roles->pluck('id')->toArray(),
                            ]);
                            return $roleIds;
                        })
                        ->required()
                        ->validationMessages([
                            'required' => 'At least one role is required.',
                        ])
                        ->hint('Select one or more roles. Type to search.')
                        ->loadingMessage('Loading roles...'),
                    Textarea::make('description')
                        ->rows(4)
                ])
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->description(fn($record) => $record->description),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
