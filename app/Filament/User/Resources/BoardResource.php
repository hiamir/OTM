<?php

namespace App\Filament\User\Resources;

use App\Filament\User\Resources\BoardResource\Pages;
use App\Filament\User\Resources\BoardResource\RelationManagers;
use App\Models\Board;
use App\Models\Role;
use App\Models\Website;
use App\Models\Department;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Pages\SubNavigationPosition;
use Filament\Resources\Pages\Page;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BoardResource extends Resource
{
    protected static ?string $model = Board::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';



    protected static SubNavigationPosition $subNavigationPosition = SubNavigationPosition::Top;

    public static function form(Form $form): Form
    {
        \Log::info('BoardResource form context: ' . $form->getOperation() . ', Record ID: ' . ($form->getRecord()?->id ?? 'null'));
        return $form
            ->schema([
                Forms\Components\Group::make([
                    Select::make('website_id')
                        ->label('Website')
                        ->required()
                        ->relationship('website', 'id')
                        ->getOptionLabelFromRecordUsing(function ($record) {
                            $label = $record->organization->name;
                            if ($record->department && $record->department->departmentData) {
                                $label .= ' (' . $record->department->departmentData->name . ')';
                            }
                            return $label;
                        })
                        ->searchable()
                        ->preload()
                        ->reactive()
                        ->afterStateUpdated(function (callable $set, $state) {
                            $set('department_id', null);
                        })
                        ->hint('Select the associated website (e.g., Organization Name (Department))')
                        ->loadingMessage('Loading websites...'),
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

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function ($query) {
                if ($websiteId = request()->query('website_id')) {
                    $query->where('website_id', $websiteId);
                }
                return $query;
            })
            ->columns([
                TextColumn::make('website.organization.name')
                    ->label('Organization')
                    ->description(function ($record) {
                        $description = $record->website && $record->website->department && $record->website->department->departmentData
                            ? $record->website->department->departmentData->name
                            : null;
                        return $description;
                    })
                    ->sortable()
                    ->searchable(),
                TextColumn::make('name')
                    ->description(fn($record) => $record->description),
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
                Tables\Actions\ViewAction::make()
                    ->url(function ($record) {
                        $url = static::getUrl('view', ['record' => $record->id]);
                        if ($websiteId = request()->query('website_id')) {
                            $url .= '?website_id=' . $websiteId;
                        }
                        return $url;
                    }),
                Tables\Actions\EditAction::make(),
            ])
            ->headerActions([
                Tables\Actions\Action::make('back_to_websites')
                    ->label('Back to Websites')
                    ->icon('heroicon-o-arrow-left')
                    ->url(function () {
                        if ($websiteId = request()->query('website_id')) {
                            return \App\Filament\User\Resources\WebsiteResource::getUrl('view', ['record' => $websiteId]);
                        }
                        return \App\Filament\User\Resources\WebsiteResource::getUrl('index');
                    })
                    ->visible(function () {
                        return request()->query('website_id') !== null;
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRecordSubNavigation(Page $page): array
    {
        return $page->generateNavigationItems([
            Pages\ViewBoard::class,
            Pages\EditBoard::class,
            Pages\BoardGroup::class,
            Pages\BoardGroupMember::class,
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBoards::route('/'),
            'create' => Pages\CreateBoard::route('/create'),
            'view' => Pages\ViewBoard::route('/{record}'),
            'edit' => Pages\EditBoard::route('/{record}/edit'),
            'group' => Pages\BoardGroup::route('/{record}/group'),
            'sub-group' => Pages\BoardSubGroup::route('/{record}/group/{boardGroupRecord}/sub-group'),
            'members' => Pages\BoardGroupMember::route('/{record}/members'),
        ];
    }
}
