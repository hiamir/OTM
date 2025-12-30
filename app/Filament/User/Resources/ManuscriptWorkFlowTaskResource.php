<?php

namespace App\Filament\User\Resources;

use App\Filament\User\Resources\ManuscriptWorkFlowTaskResource\Pages;
use App\Filament\User\Resources\ManuscriptWorkFlowTaskResource\RelationManagers;
use App\Models\ManuscriptProgressSchema;
use App\Models\ManuscriptProgressTypeCategoryGroup;
use App\Models\ManuscriptWorkFlow;
use App\Models\ManuscriptWorkFlowTask;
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
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;

class ManuscriptWorkFlowTaskResource extends Resource
{
    protected static ?string $model = ManuscriptWorkFlowTask::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make([
//                    Fieldset::make('Group')
//                        ->schema([
//
//                            Select::make('category_group_id')->name('Phase')
//                                ->placeholder('Select the phase')
//                                ->options(function () {
//
//
//                                   return self::phases();
//
//                                })
//                                ->default((array_key_first(self::phases())))
//                                ->required()
//                        ])
//
//                        ->columns(1),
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

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Stack::make([
                    IconColumn::make('status_id')
                        ->icon(fn (string $state): string => match (TaskStatus::find($state)->slug) {
                            'new' => 'heroicon-o-sun',
                            'in-progress' => 'heroicon-o-clock',
                            'done' => 'heroicon-o-check-circle',
                        })
                        ->color(fn (string $state): string => match (TaskStatus::find($state)->slug) {
                            'new' => 'info',
                            'in-progress' => 'warning',
                            'done' => 'success',
                            default => 'gray',
                        })->alignCenter()->size('2xl'),
//                    IconColumn::make('isCompleted')->label('')
//                        ->boolean(),
                    Tables\Columns\TextColumn::make('category_group.name')
                        ->label('Phase')
                        ->formatStateUsing(fn($state)=>new HtmlString('
                                <span class="flex text-xs uppercase mt-2 tracking-widest font-light">'.$state.'</span>
                        '))
                        ->sortable()->alignCenter(),
                ]),
            ])
            ->contentGrid([
                'md' => 2,
                'xl' => 3,
            ])


            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make()->url(fn($record): string => Data::TaskUrl('edit',$record)),
                ])
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
//                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    protected static function phases(){
        $workflow = ManuscriptWorkFlow::with('tasks')->where('id', '=', Data::getParameter('workflowID'))->first();

        $currentGroups = ($workflow->tasks);

//        dd(ManuscriptProgressTypeCategoryGroup::orderBy('order', 'asc')->pluck('name','id')->toArray());
//        $groups = ManuscriptProgressTypeCategoryGroup::orderBy('order', 'asc')->get()->toArray();
        if (count($currentGroups) === 0) {
            return ManuscriptProgressTypeCategoryGroup::where('order', '=', '1')->pluck('name', 'id')->toArray();
        } else {
            $workflow=ManuscriptWorkFlow::find(Data::getParameter('workflowID'));
//dd(ManuscriptProgressSchema::find($workflow->manuscript_schema_id)->progress);
//            dd($workflow->manuscript_schema_id);


//            dd($currentGroups->pluck('category_group_id')->toArray());
        }
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListManuscriptWorkFlowTasks::route('/'),
            'tasks' => Pages\ListManuscriptWorkFlowTasks::route('/{workflowID}'),
            'create' => Pages\CreateManuscriptWorkFlowTask::route('/{workflowID}/create'),
            'edit' => Pages\EditManuscriptWorkFlowTask::route('/{workflowID}/{record}/edit'),

        ];
    }
}
