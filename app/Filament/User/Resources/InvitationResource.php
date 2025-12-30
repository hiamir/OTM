<?php

namespace App\Filament\User\Resources;

use App\Filament\User\Resources\InvitationResource\Pages;
use App\Filament\User\Resources\InvitationResource\RelationManagers;
use App\Mail\InvitationMail;
use App\Models\Invitation;
use App\Models\Role;
use App\Traits\Helper;
use App\Traits\SpatieAccess;
use Carbon\Carbon;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;

class InvitationResource extends Resource
{
    protected static ?string $model = Invitation::class;

//    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';



    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Fieldset::make('Email')
                    ->schema([
                        TextInput::make('email')
                            ->hiddenLabel()
                            ->email()
                            ->unique(Invitation::class, ignoreRecord: true)
                                ->validationMessages([
                                        'unique'=>'Invitation already sent to this email',
                                        'required'=>'Email is required'
                                                     ])
                            ->required()
                            ->autofocus()
                            ->autocomplete(false)
                            ->columnSpanFull(),
                    ]),

                Fieldset::make('Assign Role')
                    ->schema([
                        Radio::make('role_id')
                            ->hiddenLabel()
                            ->options(Role::pluck('name', 'id'))
                            ->required()
                                ->validationMessages([
                                                             'required'=>'Select a role'
                                                     ])
                            ->columns([
                                'sm' => 2,
                                'md' => 3,
                                'lg' => 3,
                                'xl' => 3,
                            ])->columnSpanFull(),
                    ])
            ]);


    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\Layout\Split::make([
                    Tables\Columns\Layout\Stack::make([
                        Tables\Columns\TextColumn::make('email')
                            ->color(fn($record)=>($record->accepted)?'primary':'danger')
                            ->searchable(),
                        TextColumn::make('role.name')
                            ->badge()
                            ->alignLeft()
                            ->color(fn($record)=>($record->accepted)?'primary':'danger')
                            ->searchable(),


                    ])->space(1),
                    TextColumn::make('accepted_at')
                        ->badge()
                        ->formatStateUsing(fn($state) => ($state !== null) ? 'Accepted ' . Carbon::make($state)->diffForHumans() : 'NA')
                        ->color('success')
                        ->alignRight()->alignEnd(),
                    TextColumn::make('created_at')
                        ->badge()
                        ->formatStateUsing(fn($state) => ($state !== null) ? 'Created ' . Carbon::make($state)->diffForHumans() : 'NA')
                        ->color('gray')
                        ->hidden(fn($record) => ($record !==null)?$record->accepted:false)
                        ->alignRight()->alignEnd()->grow(false),
                ])

            ])
            ->filters([
                              TernaryFilter::make('accepted_at')
                                           ->label('Invitation accepted')
                                           ->nullable()
                                           ->placeholder('All users')
                                           ->trueLabel('Accepted users')
                                           ->falseLabel('Pending users')
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\Action::make('resend')
                        ->label('Resend invitation link')
                        ->icon('heroicon-o-inbox-stack')
                        ->requiresConfirmation()
                        ->modalIcon('heroicon-o-inbox-stack')
                        ->modalHeading('Resend Invitation')
                        ->modalSubmitActionLabel('Resend Now')
                        ->action(function (Model $record) {

                            Mail::to($record->email)->send(new InvitationMail($record));
                            Helper::successNotification('Invitation has been successfully sent to the recipient.');
                        })
                        ->hidden(fn($record) => $record->accepted),
                    Tables\Actions\EditAction::make()->hidden(fn($record) => $record->accepted),
                    Tables\Actions\DeleteAction::make()->hidden(fn($record) => $record->accepted),
                ])

//                Tables\Actions\Action::make('accepted_at')
//                    ->label(fn($record)=>'Accepted on '.$record->accepted_at)
//                ->disabled()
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
            'index' => Pages\ManageInvitations::route('/'),
        ];
    }
}
