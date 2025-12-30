<?php

namespace App\Filament\User\Resources\JournalResource\RelationManagers;

use App\Forms\Components\CalenderPicker;
use App\Models\JournalIssue;
use Carbon\Carbon;
use Closure;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class IssuesRelationManager extends RelationManager
{
    public static array $disableDates
        = ['2023-05-10',
            '2023-05-11'];
    protected static string $relationship = 'issues';
    protected static ?string $recordTitleAttribute = 'name';

    public function form(Form $form): Form
    {
        return $form
            ->schema([

                TextInput::make('issue_month')
                    ->type('month')
                    ->required()
                    ->reactive()
                    ->prefixIcon('heroicon-o-calendar')
                    ->afterStateHydrated(function (Set $set, $state) {

                        if ($state !== null) {
                            $issueMonth = Carbon::parse($state);
                            $set('issue_month', ($issueMonth->format('Y-m')));
                        }
                    })
                    ->afterStateUpdated(function (callable $set, Get $get, $state) {
                        $this->store($get, $set);

                    }),
                TextInput::make('number')
                    ->integer()
                    ->live()
                    ->rules([
                        fn(Get $get): Closure => function (string $attribute, $value, Closure $fail) use ($get) {
                            if ($get('number') < 1) {
                                $fail("Number must be greater than 0");
                            }
                            $issue_month=Carbon::parse($get('issue_month'));
                            $year=$issue_month->year;
                           $journal_issue_number=JournalIssue::where('year',$year)->get()->pluck('number')->toArray();
                           if(in_array($get('number'),$journal_issue_number)){
                               $fail("Issue number already exists!");
                           }

                        },
                    ])
                    ->afterStateUpdated(function (callable $set, Get $get, $state) {
                        $this->store($get, $set);

                    })
                    ->required(),
                TextInput::make('year')->disabled(),

                TextInput::make('name')
                    ->unique(ignoreRecord: true)
                    ->validationAttribute(fn($state)=>$state)
                    ->validationMessages(['unique'=>'":attribute" name already exists'])
                    ->disabled(true)
                    ->required()
                    ->maxLength(45),


            ]);
    }

    protected function store($get, $set)
    {
        try {
            Carbon::parse($get('issue_month'));
            $month = date('M', strtotime($get('issue_month')));
            $year = date('Y', strtotime($get('issue_month')));
            $set('year', $year);
            $set('name', trim(preg_replace('/[\t\n\r\s]+/', ' ', $this->makeFormatName($month, $year, $get('number')))));

        } catch (\Carbon\Exceptions\InvalidFormatException $e) {
            $set('name', null);
        }
    }

    protected function makeFormatName($month, $year, $number): string
    {
        $name = $month . ' ' . $year . ', Issue: ' . $number;
        return trim(preg_replace('/[\t\n\r\s]+/', ' ', $name));
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->size('sm')
                    ->searchable()->sortable(),

            ])
            ->filters([
                SelectFilter::make('year')->label('Year')

                    ->options(JournalIssue::pluck('year', 'year'))
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Add Issue')
                    ->mutateFormDataUsing(function ($data) {
                        return $this->data($data);
                    })
                    ->closeModalByClickingAway(false)
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([

                    Tables\Actions\EditAction::make()
                        ->label('Edit')
                        ->mutateFormDataUsing(function ($data) {
                            return $this->data($data);
                        })
                        ->closeModalByClickingAway(false),
                    Tables\Actions\DeleteAction::make()->closeModalByClickingAway('false'),
                ])
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    protected function data($data)
    {
        $issueMonth = Carbon::parse($data['issue_month']);
        $data['issue_month'] = ($issueMonth);
        $data['year'] = $issueMonth->year;
        $data['name'] = $this->makeFormatName($issueMonth->format('M'), $issueMonth->year, $data['number']);

        return $data;
    }


}
