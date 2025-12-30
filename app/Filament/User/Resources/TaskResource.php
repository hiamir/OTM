<?php

namespace App\Filament\User\Resources;

use App\Filament\User\Resources\TaskResource\Pages;
use App\Filament\User\Resources\TaskResource\RelationManagers;
use App\Models\Manuscript;
use App\Models\ManuscriptProgressTypeCategoryGroup;
use App\Models\Task;
use App\Models\User;
use App\Traits\Eloquent;
use App\Traits\SpatieAccess;
use Carbon\Carbon;
use Coolsam\FilamentFlatpickr\Forms\Components\Flatpickr;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class TaskResource extends Resource
{
    protected static ?string $model = Task::class;



//    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make([
                    TextInput::make('title')->required(),
                    TextInput::make('description')->required(),
                    Select::make('manuscript_id')->options(Manuscript::all()->pluck('title','id'))->searchable()->required(),
                    DatePicker::make('planned_start_date')
                        ->required()
                        ->live()
                        ->native(false)
                        ->prefixIcon('heroicon-o-calendar')
                        ->closeOnDateSelection()
                        ->minDate(now())
                        ->maxDate(Carbon::now()->year(Carbon::now()->year + 10))
//                        ->disabledDates(function () {
//                            $start = Carbon::now()->startOfYear();
//                            $end = $start->copy()->year(Carbon::now()->year+10);
//                            $period = CarbonPeriod::create($start, $end);
//
//                            $weekends = [];
//                            foreach ($period as $date) {
//                                if ($date->isFriday() || $date->isSaturday()) {
//                                    $weekends[] = $date->format('Y-m-d');
//                                }
//                            }
//
//                            return $weekends;
//                        })
                        ->firstDayOfWeek(7),
                    DatePicker::make('planned_end_date')->required()
                        ->required()
                        ->disabled(fn(Get $get) => $get('planned_start_date') === null)
                        ->placeholder(fn(Get $get) => ($get('planned_start_date') === null) ? 'Please select "Planned Start Date" first' : 'Select "Planned End Date"')
                        ->native(false)
                        ->prefixIcon('heroicon-o-calendar')
                        ->closeOnDateSelection()
                        ->firstDayOfWeek(7)
                        ->minDate(fn(Get $get) => $get('planned_start_date'))
                        ->maxDate(fn(Get $get) => Carbon::parse($get('planned_start_date'))->year(Carbon::now()->year + 10)),
                    Textarea::make('content'),

                    Select::make('user_id')
                        ->required()
                        ->label('Assign to')
                        ->options(fn()=> Eloquent::get_users_for_task())
                        ->searchable(),

                    Select::make('status_id')
                        ->required()
                        ->label('Current status')
                        ->options(fn()=> Eloquent::get_task_status())
                        ->searchable(),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title'),
                Tables\Columns\TextColumn::make('planned_start_date')->date(),
                Tables\Columns\TextColumn::make('planned_end_date')->date()->color(fn($state) => (Carbon::parse($state) < now() ? 'danger' : 'secondary'))
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                ])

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
            'index' => Pages\ListTasks::route('/'),
            'create' => Pages\CreateTask::route('/create'),
            'edit' => Pages\EditTask::route('/{record}/edit'),
        ];
    }
}
