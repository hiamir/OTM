<?php

namespace App\Filament\User\Resources;

use App\Filament\Actions\SubAction;
use App\Filament\User\Resources\ManuscriptWorkFlowResource\Pages;
use App\Filament\User\Resources\ManuscriptWorkFlowResource\RelationManagers;
use App\Models\Manuscript;
use App\Models\ManuscriptProgressSchema;
use App\Models\ManuscriptWorkFlow;
use App\Models\TaskStatus;
use App\Traits\Data;
use App\Traits\Eloquent;
use Carbon\Carbon;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Support\Colors\Color;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ManuscriptWorkFlowResource extends Resource
{
    protected static ?string $model = ManuscriptWorkFlow::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make([
                    Fieldset::make('Manuscript')
                        ->schema([
                            Select::make('manuscript_id')
                                ->name('Title')
                                ->placeholder(function ($context) {
                                    return ((count(self::getManuscripts($context)) > 0) ? 'Select a manuscript' : 'No manuscripts available');
                                })
                                ->options(function ($context) {
                                    return self::getManuscripts($context);
                                })
                                ->disabled(function ($context) {
                                    return !((count(self::getManuscripts($context)) > 0));
                                })
                                ->searchable()->required(),
                            Select::make('manuscript_schema_id')->name('Schema')->placeholder('Select a manuscript schema')->options(ManuscriptProgressSchema::all()->pluck('name', 'id'))->searchable()->required(),
                        ])->columns(1),
                    Fieldset::make('Duration')
                        ->schema([

                            DatePicker::make('planned_start_date')
                                ->required()
                                ->reactive()
                                ->native(false)
                                ->prefixIcon('heroicon-o-calendar')
                                ->closeOnDateSelection()
                                ->afterStateUpdated(function (Set $set) {
                                    $set('planned_end_date', null);
                                })
                                ->minDate(Carbon::now()->subDay())
                                ->afterOrEqual(Carbon::now()->subDay())
//                                ->hint(fn($state)=>$state)
                                ->disabledDates([Carbon::now()->subDay()])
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
//                                ->hint(fn($state)=>$state)
                                ->disabled(fn(Get $get) => $get('planned_start_date') === null)
                                ->placeholder(fn(Get $get) => ($get('planned_start_date') === null) ? 'Please select "Planned Start Date" first' : 'Select "Planned End Date"')
                                ->native(false)
                                ->prefixIcon('heroicon-o-calendar')
                                ->after('planned_start_date')
                                ->closeOnDateSelection()
                                ->firstDayOfWeek(7)
                                ->weekStartsOnSunday()
                                ->minDate(fn(Get $get) => Carbon::parse($get('planned_start_date'))->addDay())
                                ->maxDate(fn(Get $get) => Carbon::parse($get('planned_start_date'))->addDay()->year(Carbon::now()->year + 10)),


                            Textarea::make('notes')->columnSpanFull(),

                        ])->columns(2),
                    Fieldset::make('Status')
                        ->schema([
                            Select::make('status_id')
                                ->required()
                                ->label('Current status')
                                ->options(fn() => Eloquent::get_task_status())
                                ->reactive()
                                ->afterStateUpdated(fn(Get $get, Set $set, $state) => (TaskStatus::find($get('status_id'))->slug !== 'done') ? $set('isCompleted', false) : $set('isCompleted', true))
                                ->searchable(),
                            Checkbox::make('isCompleted')
                                ->name('Finalize')
                                ->reactive()
                                ->visible(fn(Get $get) => TaskStatus::find($get('status_id'))->slug === 'done')
                                ->inline()
                        ])->visibleOn('edit')
                        ->columns(1)

                ]),
            ]);
    }

    protected static function getManuscripts($context): array
    {
        $manuscriptIds = ManuscriptWorkFlow::all()->pluck('manuscript_id')->toArray();
        return ($context === 'create') ?
            Manuscript::whereNotIn('id', $manuscriptIds)->get()->pluck('title', 'id')->toArray()
            : Manuscript::all()->pluck('title', 'id')->toArray();
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                IconColumn::make('isCompleted')->label('')
                    ->boolean(),
                Tables\Columns\TextColumn::make('manuscript.title')
                    ->label('Manuscript')
                    ->numeric()
                    ->sortable(),

//                TextColumn::make('status.name')->label('')
//                    ->badge()
//                    ->color(fn(string $state): string => match ($state) {
//                        'New' => 'gray',
//                        'In-Progress' => 'warning',
//                        'Done' => 'success',
//                    }),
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
                Tables\Actions\Action::make('Tasks')
                    ->icon('heroicon-o-light-bulb')
//                    ->button()->size('xs')
                    ->color(Color::Amber)
                    ->url(fn($record) => ManuscriptWorkFlowTaskResource::getUrl('tasks', ['workflowID' => $record])),
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make(),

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
            'index' => Pages\ListManuscriptWorkFlows::route('/'),
            'create' => Pages\CreateManuscriptWorkFlow::route('/create'),
            'edit' => Pages\EditManuscriptWorkFlow::route('/{record}/edit'),
        ];
    }
}
