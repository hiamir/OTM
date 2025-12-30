<?php

namespace App\Filament\User\Resources;

use App\Filament\User\Resources\ManuscriptProgressTypeLabelResource\Pages;
use App\Filament\User\Resources\ManuscriptProgressTypeLabelResource\RelationManagers;
use App\Models\ManuscriptProgressTypeLabel;
use App\Models\Role;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ManuscriptProgressTypeLabelResource extends Resource
{
    protected static ?string $model = ManuscriptProgressTypeLabel::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $slug = 'manuscript-progress-types/labels/';

    protected static bool $shouldRegisterNavigation = false;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('role_id')->label('Role')
                    ->options(Role::where('guard_name', 'web')
                        ->orderBy('name', 'ASC')->get()
                        ->pluck('name', 'id')
                        ->toArray())
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('name')
                    ->required() ->columnSpanFull()
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('role.name')->badge()->color('primary'),

                Tables\Columns\TextColumn::make('name'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ManageManuscriptProgressTypeLabels::route('/'),
            'labels' => Pages\ManageManuscriptProgressTypeLabels::route('/{categoryID}'),
        ];
    }
}
