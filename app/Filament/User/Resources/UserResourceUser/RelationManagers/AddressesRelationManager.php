<?php

namespace App\Filament\User\Resources\UserResourceUser\RelationManagers;

use App\Models\City;
use App\Models\Country;
use App\Models\Organization;
use App\Models\State;
use App\Models\User;
use App\Traits\HasFormComponent;
use App\Traits\Helper;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Grid;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Table;

class AddressesRelationManager extends RelationManager
{
    protected static string $relationship = 'addresses';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Fieldset::make('Place')->schema([

                    HasFormComponent::getOrganizationFormComponent()
                        ->afterStateHydrated(function (Set $set, $state, $context) {
                            if ($context == 'edit') {
                                $organization = Organization::find($state);
                                $set('country_id', $organization->country_id);
                                $set('state_id', $organization->state_id);
                                $set('city_id', $organization->city_id);
                            }
                        })
                        ->afterStateUpdated(function (Set $set, $state) {
                            $organization = Organization::find($state);
                            $set('country_id', $organization->country_id);
                            $set('state_id', $organization->state_id);
                            $set('city_id', $organization->city_id);
                        })
                        ->relationship(name: 'organization', titleAttribute: 'name')
                        ->createOptionForm([
//                            HasFormComponent::selectDepartmentData(),

                            Fieldset::make()->label('Organization')->schema([Grid::make(2)->schema([HasFormComponent::selectOrganizationTypeComponent(), HasFormComponent::textName()])]),
                            Fieldset::make()->label('Place')->schema([Grid::make(3)->schema([HasFormComponent::selectCountryFormComponent(), HasFormComponent::selectStateFormComponent(), HasFormComponent::selectCityFormComponent()])]),
                            Fieldset::make()->label('Domains')->schema([Grid::make(1)->schema([HasFormComponent::repeaterDomains()->grid(['sm' => 1, 'md' => 2, 'lg' => 3, 'xl'])])]),
                            Fieldset::make()->label('Websites')->schema([Grid::make(1)->schema([HasFormComponent::repeaterWebsites()->grid(['sm' => 1, 'md' => 2, 'lg' => 3, 'xl' => 4])])]),
                        ]),

                    HasFormComponent::selectCountryFormComponent()
                        ->disabled()
                        ->options(fn(Get $get) => ($get('organization_id') !== null) ? Country::where('id', Organization::find($get('organization_id'))->country_id)->pluck('name', 'id') : null)
                        ->required(fn(Get $get): bool => Country::where('id', Organization::find($get('organization_id')))->count() > 0),


                    HasFormComponent::selectStateFormComponent()
                        ->disabled()
                        ->options(fn(Get $get) => ($get('country_id') !== null) ? State::where('id', Organization::find($get('organization_id'))->state_id)->pluck('name', 'id') : null)
                        ->required(fn(Get $get): bool => $get('organization_id') !== null && State::where('id', Organization::find($get('organization_id'))->state_id)->count() > 0),

                    HasFormComponent::selectCityFormComponent()
                        ->disabled()
                        ->options(fn(Get $get) => ($get('state_id') !== null) ? City::where('id', Organization::find($get('organization_id'))->city_id)->pluck('name', 'id') : null)
                        ->required(fn(Get $get): bool => $get('organization_id') !== null && City::where('id', Organization::find($get('organization_id'))->city_id)->count() > 0),
                ]),
                Fieldset::make('Department')
                    ->schema(fn(Get $get) => [
                        HasFormComponent::selectDepartmentData('department_id', $get('organization_id'))
                            ->columnSpanFull()]),
                Checkbox::make('is_current')
                    ->label('This is current active address')
                    ->formatStateUsing(function ($record, $context, $livewire) {
                    $user = $livewire->getOwnerRecord();
                    if ($context == 'create') {
                        return ($user->addresses->count() === 0) ? true : false;
                    }
                    return $record->current_address->first()->id === $record->id;
                })
                    ->disabled(fn($record, $context, $livewire)=>$livewire->getOwnerRecord()->addresses->count()===0)
                    ->inline()
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
//                IconColumn::make('current_address.id')
//                    ->boolean(fn($record,$state)=>(strval($record->id)==strval($state))?true:false)
//                    ->trueColor('info')
//                    ->falseColor('warning'),
                Tables\Columns\Layout\Stack::make([
                    Tables\Columns\Layout\Split::make([
                        Tables\Columns\TextColumn::make('id')->label(fn($livewire) => 'Avaliable addresses for ' . User::find($this->getOwnerRecord()->getKey())->full_name)->formatStateUsing(fn($record) => Helper::getAddressWithDepartment($record->organization_id, $record->department_id))->grow(false),
                        Tables\Columns\TextColumn::make('current_address.id')->formatStateUsing(fn($record, $state) => (strval($record->id) == strval($state)) ? 'Active' : '')->badge()->grow(false),
                    ])
                ])
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->after(function ($record, $data) {
                        if ($data['is_current'] === true) {

                            $record->current_address()->detach();
                            $record->current_address()->attach($record->id);
                        }
                    }),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make()
                        ->after(function ($record, $data, $livewire) {
                            if ($data['is_current'] === true) {
                                $userID = ($livewire->getOwnerRecord()->id);
                                $record->current_address()->detach($userID);
                                $record->current_address()->sync($record->id);
                            }
                        }),
                    Tables\Actions\DeleteAction::make()->before(function (DeleteAction $action, $record) {
                        $activeAddressID = ($record->current_address->first()->id);
                        if ($activeAddressID === $record->id) {
                            Helper::dangerNotification('This is the current active address, Cannot delete');
                            $action->cancel();
                        }


                    }),
                ])

            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
