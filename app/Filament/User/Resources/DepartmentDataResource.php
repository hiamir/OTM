<?php

namespace App\Filament\User\Resources;

use App\Filament\User\Resources\DepartmentDataResource\Pages;
use App\Filament\User\Resources\DepartmentDataResource\RelationManagers;
use App\Models\DepartmentData;
use App\Models\DepartmentType;
use App\Models\Organization;
use App\Traits\Data;
use App\Traits\HasFormComponent;
use App\Traits\Helper;
use App\Traits\SpatieAccess;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Support\Colors\Color;
use Filament\Tables;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class DepartmentDataResource extends Resource
{
    protected static ?string $model = DepartmentData::class;

//	protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $slug = 'organizations/departments';




    public static function form(Form $form): Form
    {
        $name='name';
   $debounce = 500;
        return $form
            ->schema(
                [
                    Fieldset::make()
                        ->schema([
                            Select::make('department_type_id')
                                 ->label('Department Type')
                                 ->required()
                                 ->reactive()
                                 ->searchable()
                                 ->searchingMessage(
                                     '<span class="flex items-center gap-2">Searching department types... <svg class="animate-spin h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg></span>'
                                 )
                                 ->placeholder('Select a department type')
                                 ->selectablePlaceholder(false)
                                 ->optionsLimit(20)
                                 ->options(function () {
                                     $types = DepartmentType::orderBy('name')->take(20)->get();
                                     if ($types->isEmpty()) {
                                         \Log::warning('No department types found');
                                     }
                                     return $types
                                         ->groupBy(function ($type) {
                                             return strtoupper(substr($type->name, 0, 1));
                                         })
                                         ->mapWithKeys(function ($types, $letter) {
                                             return [$letter => $types->pluck('name', 'id')->toArray()];
                                         })
                                         ->toArray();
                                 })
                                 ->extraAttributes([
                                     'class' => 'form-select bg-white focus:ring-2 focus:ring-blue-500 transition duration-200 pr-12 text-sm',
                                     'aria-describedby' => 'department-type-error',
                                     'aria-label' => 'Select department type',
                                     'x-data' => '{
                                            init() {
                                                this.$el.addEventListener("search-failed", () => {
                                                    try {
                                                        $tooltip("No department types found", { timeout: 1500 });
                                                    } catch (e) {
                                                        alert("No department types found");
                                                    }
                                                });
                                            }
                                        }',
                                 ])
                                 ->prefixIcon('heroicon-o-user-group')
                                 ->prefixIconColor('text-gray-500')
                                 ->validationMessages([
                                     'required' => 'The department type is required.',
                                 ])
                                 ->hint('e.g., Human Resources')
                                 ->helperText('Select the department type from the list. Type to search or use the arrow keys.')
                                 ->columnSpanFull(),

                            TextInput::make('prefix')
                                //            ->required()
                                ->live()
                                ->debounce(500)
                                ->afterStateHydrated(function ($state, Set $set) {
                                    if (filled($state)) {
                                        return $set('prefix', ucfirst(Helper::filterOnlyLetter($state)));
                                    }
                                })
                                ->afterStateUpdated(function ($state, Set $set) {
                                    if (filled($state)) {
                                        return $set('prefix', ucfirst(Helper::filterOnlyLetter($state)));
                                    }
                                })
                                ->maxLength(255)->columnSpanFull(),

                            TextInput::make($name)
                                ->reactive()
                                ->debounce($debounce)
                                ->afterStateHydrated(function ($state, Set $set) use ($name) {
                                    if (filled($state)) {
                                        return $set($name, ucfirst(Helper::filterOnlyLetterAndSpaces($state)));
                                    }
                                })
                                ->afterStateUpdated(function ($state, Set $set) use ($name) {
                                    if (filled($state)) {
                                        return $set($name, ucfirst(Helper::filterOnlyLetterAndSpaces($state)));
                                    }
                                })
                                ->required()
                                ->columnSpanFull()
                                ->maxLength(255),


                ])
]);
    }


    public static function table(Table $table): Table
    {
        return $table
            ->columns(
                [
                    Tables\Columns\TextColumn::make('name')->sortable()
                        ->searchable(),
                    Tables\Columns\TextColumn::make('department_types.name')->sortable()
                        ->numeric()
                        ->sortable(),
                    Tables\Columns\TextColumn::make('organization.name')
                        ->default('All Organizations')
                        ->sortable()
                        ->searchable(),
                    Tables\Columns\TextColumn::make('created_at')
                        ->dateTime()
                        ->sortable()
                        ->toggleable(isToggledHiddenByDefault: true),
                    Tables\Columns\TextColumn::make('updated_at')
                        ->dateTime()
                        ->sortable()
                        ->toggleable(isToggledHiddenByDefault: true),
                ]
            )
            ->filters(
                [
                    Filter::make('filter_organization')
                        ->form([
                            Checkbox::make('checkbox_organization_id')
                                ->label(fn() => Organization::where('id', Data::getParameter('organizationID'))->first()->name)
                        ])
                        ->query(function (Builder $query, array $data): Builder {
                            return $query
                                ->when(
                                    $data['checkbox_organization_id'],
                                    fn(Builder $query): Builder => ($query->where('organization_id', Data::getParameter('organizationID'))),
                                )
                                ->when(
                                    !$data['checkbox_organization_id'],
                                    fn(Builder $query): Builder => ($query->whereNull('organization_id')->orWhere('organization_id', Data::getParameter('organizationID'))),
                                );
                        })
                ]
            )
            ->actions(
                [
                    EditAction::make()
//                        ->disabled(fn($record) => $record->organization_id === null)
                        ->color(fn($record) => ($record->organization_id === null) ? Color::Slate : 'primary')
                        ->modalWidth('md')
                        ->authorize(fn($record) => $record->organization_id === Data::getParameter('organizationID') ),

                    DeleteAction::make()
//                        ->visible(fn($record) => $record->organization_id !== null)
                        ->color(fn($record) => ($record->organization_id === null) ? Color::Slate : Color::Rose)
                        ->authorize(fn($record) => $record->organization_id === Data::getParameter('organizationID')),
                ]
            )
            ->bulkActions(
                [
                    Tables\Actions\BulkActionGroup::make(
                        [
                            Tables\Actions\DeleteBulkAction::make(),
                        ]
                    ),
                ]
            );
    }


    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageDepartmentData::route('/'),
            'department-data' => Pages\ManageDepartmentData::route(
                '/{organizationID}/department-data'
            ),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('department_data_specialities')
//            ->whereNull('organization_id')
            ->where('organization_id', Data::getParameter('organizationID'));
    }
}
