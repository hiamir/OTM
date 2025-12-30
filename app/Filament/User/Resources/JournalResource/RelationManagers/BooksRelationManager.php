<?php

namespace App\Filament\User\Resources\JournalResource\RelationManagers;

use App\Models\JournalBook;
use App\Models\JournalIssue;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class BooksRelationManager extends RelationManager
{
    protected static string $relationship = 'books';

    protected static ?string $recordTitleAttribute = 'name';

    protected ?string $referenceID = null;

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(2)
                    ->schema([
                        TextInput::make('name')
                            ->disabled()
                            ->label('Reference ID')
                            ->unique(ignoreRecord: true)
                            ->columnSpan(2)
                            ->required()
                            ->maxLength(45),

                        TextInput::make('volume')
                            ->columnSpan(1)
                            ->integer()
                            ->minValue(1)
                            ->reactive()
                            ->afterStateUpdated(function (RelationManager $livewire, callable $set, callable $get, $state) {
                                $this->referenceID = self::generateManuscriptID(ownerRecord: $livewire->ownerRecord, issueID: $get('issue_id'), volume: $get('volume'));
                                $set('name', $this->referenceID);
                            })
                            ->required()
                            ->maxLength(45),
                        Select::make('issue_id')
                            ->columnSpan(1)
                            ->required()
                            ->searchable()
                            ->preload()
                            
                            ->reactive()
                            ->options(function(string $operation,$record){
                                $ignoreIssues=JournalBook::select('issue_id')->pluck('issue_id')->toArray();
                                if($operation==='edit'){
                                    $currentIssue=[$record->issue_id];
                                    $ignoreIssues=JournalBook::select('issue_id')->whereNotIn('id',$currentIssue)->pluck('issue_id')->toArray();
                                }

                             return ( JournalIssue::whereNotIn('id',$ignoreIssues)->pluck('name', 'id'));
                            })
                            ->afterStateUpdated(function (RelationManager $livewire, callable $set, callable $get, $state) {
                                $this->referenceID = self::generateManuscriptID(ownerRecord: $livewire->ownerRecord, issueID: $get('issue_id'), volume: $get('volume'));
                                $set('name', $this->referenceID);
                            }),
                    ])

            ]);
    }

    protected static function generateManuscriptID($ownerRecord, $issueID, $volume): string
    {

        $issueRecord = JournalIssue::find($issueID);
        $journalName = $ownerRecord->name;
        $issueYear = (isset($issueRecord)) ? ($issueRecord->issue_month) ? date('Y', strtotime($issueRecord->issue_month)) : null : null;
        $issue = (isset($issueRecord)) ? $issueRecord->number : null;

        return $journalName . ' [' . $issueYear . ']' . ', Vol. ' . $volume . ', No. ' . $issue;
    }

    /**
     * @throws \Exception
     */
    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('ID'),
                Tables\Columns\TextColumn::make('name')->label('Reference ID'),
            ])
            ->filters([
//                    SelectFilter::make('volume')->label('Year')
//                    ->options(JournalBook::with('issues')->get()->pluck('issues.year', 'volume'))
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->mutateFormDataUsing(function ($data, $livewire) {
                        $journalIssue = JournalIssue::find($data['issue_id']);
                        $data['name'] = self::generateManuscriptID(ownerRecord: $livewire->ownerRecord, issueID: $journalIssue->id, volume: $data['volume']);
                        return $data;
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->mutateFormDataUsing(function ($data, $livewire) {
                        $journalIssue = JournalIssue::find($data['issue_id']);
                        $data['name'] = self::generateManuscriptID(ownerRecord: $livewire->ownerRecord, issueID: $journalIssue->id, volume: $data['volume']);
                        return $data;
                    }),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }
}
