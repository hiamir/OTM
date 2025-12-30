<?php

namespace App\Filament\User\Resources;

use App\Filament\User\Resources\WebsiteResource\Pages;
use App\Models\Department;
use App\Models\Website;
use App\Models\WebsiteType;
use App\Traits\Eloquent;
use AymanAlhattami\FilamentPageWithSidebar\FilamentPageSidebar;
use AymanAlhattami\FilamentPageWithSidebar\PageNavigationItem;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class WebsiteResource extends Resource
{
    protected static ?string $model = Website::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function sidebar(Model $record): FilamentPageSidebar
    {
        return FilamentPageSidebar::make()
            ->topbarNavigation()
            ->setNavigationItems([
                PageNavigationItem::make('View')
                    ->url(function () use ($record) {
                        return static::getUrl('view', ['record' => $record->id]);
                    })->icon('heroicon-o-eye'),
                PageNavigationItem::make('Edit')
                    ->url(function () use ($record) {
                        return static::getUrl('edit', ['record' => $record->id]);
                    })->icon('heroicon-o-pencil-square'),
                PageNavigationItem::make('Metrics')
                    ->url(function () use ($record) {
                        return static::getUrl('metrics', ['record' => $record->id]);
                    })->icon('heroicon-o-viewfinder-circle'),
                PageNavigationItem::make('Menu')
                    ->url(function () use ($record) {
                        return static::getUrl('main_menu', ['record' => $record->id]);
                    })->icon('heroicon-o-bars-3'),
                PageNavigationItem::make('Images')
                    ->url(function () use ($record) {
                        return static::getUrl('images', ['record' => $record->id]);
                    })->icon('heroicon-o-photo')
                    ->badge(function () use ($record) {
                        return $record->images->count();
                    }),
                PageNavigationItem::make('Pages')
                    ->url(function () use ($record) {
                        return static::getUrl('pages', ['record' => $record->id]);
                    })->icon('heroicon-o-document')
                    ->badge(function () use ($record) {
                        return $record->pages->count();
                    }),
                PageNavigationItem::make('Boards')
                    ->url(function () use ($record) {
                        return \App\Filament\User\Resources\BoardResource::getUrl('index', ['website_id' => $record->id]);
                    })->icon('heroicon-o-rectangle-stack')
                    ->badge(function () use ($record) {
                        return \App\Models\Board::where('website_id', $record->id)->count();
                    }),
            ]);
    }

    public static function form(Form $form): Form
    {
        \Log::info('Form context: ' . $form->getOperation());
        return $form
            ->schema([
                Forms\Components\Fieldset::make()
                    ->schema([
                        Select::make('organization_id')
                            ->label('Organization')
                            ->searchable(['name'])
                            ->options(function () {
                                return \App\Models\Organization::query()
                                    ->orderBy('name')
                                    ->pluck('name', 'id')
                                    ->toArray();
                            })
                            ->getSearchResultsUsing(function (string $search) {
                                return \App\Models\Organization::query()
                                    ->where('name', 'like', "%{$search}%")
                                    ->orderBy('name')
                                    ->limit(50)
                                    ->pluck('name', 'id')
                                    ->toArray();
                            })
                            ->getOptionLabelUsing(function ($value): ?string {
                                return \App\Models\Organization::find($value)?->name;
                            })
                            ->reactive()
                            ->afterStateUpdated(fn(callable $set) => $set('department_id', null)),

                        Forms\Components\Select::make('department_id')
                            ->label('Department')
                            ->searchable()
                            ->options(function (callable $get, ?Model $record) {
                                $organizationId = $get('organization_id');
                                if (!$organizationId) return [];

                                $takenDepartmentIds = \App\Models\Website::query()
                                    ->when($record?->department_id, function ($query, $currentDepartmentId) {
                                        return $query->where('department_id', '!=', $currentDepartmentId);
                                    })
                                    ->whereNotNull('department_id')
                                    ->pluck('department_id')
                                    ->toArray();

                                $departments = Department::where('organization_id', $organizationId)
                                    ->with('departmentData')
                                    ->where(function ($query) use ($takenDepartmentIds, $record) {
                                        $query->whereNotIn('id', $takenDepartmentIds)
                                            ->when($record?->department_id, function ($query, $currentDepartmentId) {
                                                $query->orWhere('id', $currentDepartmentId);
                                            });
                                    })
                                    ->orderBy('id')
                                    ->get();

                                return $departments->mapWithKeys(function ($dept) {
                                    $name = $dept->departmentData?->name ?? 'Department #' . $dept->id;
                                    return [$dept->id => $name];
                                })->toArray();
                            })
                            ->reactive()
                            ->disabled(function (callable $get) {
                                $organizationId = $get('organization_id');
                                if (!$organizationId) return true;

                                return !Department::where('organization_id', $organizationId)->exists();
                            }),

                        Forms\Components\Select::make('access_policy_id')
                            ->relationship('accessPolicy', 'name'),

                        Select::make('website_type_id')
                            ->required()
                            ->relationship('websiteTypes', 'name')
                            ->label('Types')
                            ->allowHtml()
                            ->searchable()
                            ->options(function () {
                                $websiteTypes = WebsiteType::all();
                                return $websiteTypes->mapWithKeys(function ($type) {
                                    return [$type->getKey() => static::getCleanOptionString($type)];
                                })->toArray();
                            })
                            ->getSearchResultsUsing(function (string $search) {
                                $websiteTypes = WebsiteType::where('name', 'like', "%{$search}%")->limit(50)->get();
                                return $websiteTypes->mapWithKeys(function ($type) {
                                    return [$type->getKey() => static::getCleanOptionString($type)];
                                })->toArray();
                            })
                            ->getOptionLabelUsing(function ($value): string {
                                $type = WebsiteType::find($value);
                                return static::getCleanOptionString($type);
                            })
                            ->columnSpanFull()
                    ])
            ]);
    }

    public static function getCleanOptionString(Model $model): string
    {
        return
            view('forms.components.website-select')
                ->with('icon', $model?->icon)
                ->with('name', $model?->name)
                ->with('description', $model?->description)
                ->render();
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\Layout\Stack::make([
                    Tables\Columns\Layout\Split::make([
                        SpatieMediaLibraryImageColumn::make('images.identifier')
                            ->collection('logos')
                            ->grow(false)
                            ->filterMediaUsing(
                                function (Collection $media): Collection {
                                    return $media->where('model_id', Eloquent::get_website_image_id_from_identifier('company_logo_dark'));
                                }
                            ),
                        Tables\Columns\TextColumn::make('organization.name')
                            ->description(function ($record) {
                                $description = ($record->accessPolicy !== null) ? $record->accessPolicy->name : null;
                                if ($record->department !== null && $record->department->departmentData !== null) {
                                    $description .= ($description ? ' | ' : '') . $record->department->departmentData->name;
                                }
                                return $description;
                            })
                            ->searchable(),
                        Tables\Columns\TextColumn::make('created_at')
                            ->dateTime()
                            ->sortable()
                            ->toggleable(isToggledHiddenByDefault: true),
                        Tables\Columns\TextColumn::make('updated_at')
                            ->dateTime()
                            ->sortable()
                            ->toggleable(isToggledHiddenByDefault: true),
                    ])
                ]),
            ])
            ->filters([
                //
            ])
            ->actions([

                Tables\Actions\Action::make('boards')
                    ->label('Boards')
                    ->button()
                    ->icon('heroicon-o-rectangle-stack')
                    ->url(function ($record) {
                        return \App\Filament\User\Resources\BoardResource::getUrl('index', ['website_id' => $record->id]);
                    })
                    ->badge(function ($record) {
                        return \App\Models\Board::where('website_id', $record->id)->count();
                    }),
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                ]),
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWebsites::route('/'),
            'create' => Pages\CreateWebsite::route('/create'),
            'view' => Pages\ViewWebsite::route('/{record}'),
            'edit' => Pages\EditWebsite::route('/{record}/edit'),
            'metrics' => Pages\Metrics::route('/{record}/metrics'),
            'main_menu' => Pages\MainMenu::route('/{record}/main-menu'),
            'images' => Pages\Images::route('/{record}/images'),
            'pages' => Pages\Pages::route('/{record}/pages'),
            'sections' => Pages\PageSection::route('/{record}/sections/{page}'),
            'content' => Pages\PageSectionContent::route('/{record}/sections/{page}/contents/{section}')
        ];
    }
}
