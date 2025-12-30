<?php

namespace App\Filament\Central\Resources;

use App\Filament\Central\Resources\TenantResource\Pages;
use App\Filament\Central\Resources\TenantResource\RelationManagers;
use App\Models\Country;
use App\Models\Tenant;
use App\Traits\Helper;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class TenantResource extends Resource
{
    protected static ?string $model = Tenant::class;

//    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('id')
                    ->label('Tenant name')
                    ->required()
                    ->alphaDash()
                    ->placeholder('Enter unique ID')
                    ->columnSpanFull(),
                TextInput::make('first_name')
                    ->label('Owner first name')
                    ->alpha()
                    ->autocapitalize()
                    ->hiddenOn('edit')
                    ->reactive()
                    ->required()
                    ->placeholder('Enter owner first name')
                    ->columnSpanFull(),
                TextInput::make('last_name')
                    ->label('Owner last name')
                    ->alpha()
                    ->autocapitalize()
                    ->hiddenOn('edit')
                    ->reactive()
                    ->required()
                    ->placeholder('Enter owner last name')
                    ->columnSpanFull(),
                TextInput::make('email')
                    ->email()
                    ->hiddenOn('edit')
                    ->reactive()
                    ->required()
                    ->placeholder('Enter email address')
                    ->columnSpanFull(),
                Select::make('country_id')
                    ->reactive()
                    ->required()
                    ->label('Country')
                    ->options(Country::pluck('name', 'id'))
                    ->columnSpanFull(),
//	            TextInput::make('data')->required()->columnSpanFull(),
//	            Repeater::make('data')
//		            ->schema([
//			            TextInput::make('tenancy_db_name')->required(),
//			            TextInput::make('created_at')->required(),
//			            TextInput::make('updated_at')->required(),
//		            ])->hiddenLabel()->reorderable(false),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->searchable(),
                Tables\Columns\TextColumn::make('domains.domain')
                    ->label('Domain'),
                Tables\Columns\TextColumn::make('domains.owner')
                    ->label('Owner')
                    ->searchable(),
                Tables\Columns\TextColumn::make('tenancy_db_name')
                    ->label('Database'),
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
                Tables\Actions\EditAction::make()->action(function ($record, $data) {
                    if (strcmp($data['id'], $record->id) !== 0) {
                        try {
                            DB::transaction(
                                function () use ($record, $data) {
                                    $tenantName = strtolower($data['id']);
                                    $record->update(['id' => $tenantName]);
                                    $record->domains()->update(['domain' => $tenantName . '.localhost']);
                                    Helper::successNotification('Tenant name changed', 'Tenant ' . $record->id . ' was changed to ' . $data['id']);
                                });
                        } catch (\Exception $e) {
                            DB::rollBack();
                            Helper::errorNotification($e->getMessage());
                        }
                    } else {
                        Helper::warningNotification('No Change', 'No data was altered');
                    }
                })
                    ->modalWidth('md')
                    ->closeModalByClickingAway(false),
                Tables\Actions\DeleteAction::make()
                    ->modalHeading(fn($record) => 'Delete Tenant "' . $record->id . '" ?')
                    ->modalDescription('Warning! All data will be deleted!, Are you sure you want to do this?')
                    ->modalIcon('heroicon-s-trash')
                    ->closeModalByClickingAway(false)
                    ->before(function ($record) {
                        $tenant = Tenant::find($record->id);
                        tenancy()->initialize($tenant);
                        $tenant->run(function ($tenant) {
                            $storage_path = storage_path();
                            Session::put(['tenant_folder' => $storage_path]);
                        });
                    })
                    ->after(function () {
                        if (file_exists(Session::get('tenant_folder'))) {
                            Helper::deleteDirectory(Session::get('tenant_folder'));
                        }

                    })
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageTenants::route('/'),
        ];
    }
}
