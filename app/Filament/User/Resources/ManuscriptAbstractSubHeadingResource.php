<?php

    namespace App\Filament\User\Resources;

    use App\Filament\User\Resources\ManuscriptAbstractSubHeadingResource\RelationManagers;
    use App\Filament\User\Resources\ManuscriptAbstractSubHeadingResource\Pages\ManageManuscriptAbstractSubHeadings;
    use App\Filament\User\Resources\ManuscriptAbstractSubHeadingTypeResource\Pages\ManageManuscriptAbstractSubHeadingTypes;
    use App\Models\ManuscriptAbstractSubHeading;
    use App\Models\ManuscriptAbstractSubHeadingType;
    use App\Traits\Data;
    use App\Traits\SpatieAccess;
    use Filament\Forms;
    use Filament\Forms\Components\Select;
    use Filament\Resources\Resource;

    use Filament\Forms\Form;

    use Filament\Tables;
    use Filament\Tables\Columns\TextColumn;
    use Filament\Tables\Table;
    use Illuminate\Database\Eloquent\Builder;
    use Illuminate\Database\Eloquent\Model;

    class ManuscriptAbstractSubHeadingResource extends Resource
    {
        public static $manuscriptAbstractSubHeadings;

        protected static ?string $model = ManuscriptAbstractSubHeading::class;

        protected static ?string $slug = 'manuscript-types/manuscript-abstract-sub-heading/';

        protected static bool $shouldRegisterNavigation = false;

        protected static ?string $navigationIcon = 'heroicon-o-collection';






        public static function form(Form $form): Form
        {

            self::$manuscriptAbstractSubHeadings = self::getSubHeadingIds(Data::getParameter('record'));

            return $form
                ->schema([
                    Forms\Components\Grid::make(2)
                                         ->schema([
                                             Select::make('manuscript_abstract_sub_heading_id')
                                                   ->label('Abstract Sub-Heading')->reactive()
                                                   ->options(function($state) {
                                                       $arr=[$state];
                                                       self::$manuscriptAbstractSubHeadings=  array_diff(self::$manuscriptAbstractSubHeadings,$arr);
                                                   return    ManuscriptAbstractSubHeadingType::whereNotIn('id', self::$manuscriptAbstractSubHeadings)->pluck('name', 'id');
                                                   })
                                                   ->required()->columnSpan(2),


                                         ])

                ]);
        }

        protected static function getSubHeadingIds($id)
        {
            return ManuscriptAbstractSubHeading::where('manuscript_type_id', $id)->get()
                                                       ->pluck('manuscript_abstract_sub_heading_id')->toArray();
        }

        public static function table(Table $table): Table
        {
            return $table
                ->columns([
                    TextColumn::make('sub_heading_type.name'),
                ])
                ->filters([
                    //
                ])
                ->actions([
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                ])
                ->bulkActions([
                    Tables\Actions\DeleteBulkAction::make(),
                ]);
        }

        public static function getPages()
        : array
        {
            return [
                'index'        => ManageManuscriptAbstractSubHeadings::route('/'),
                'sub_headings' => ManageManuscriptAbstractSubHeadings::route('/{record}'),
            ];
        }

        public static function getEloquentQuery()
        : Builder
        {
            return parent::getEloquentQuery()->where('manuscript_type_id', Data::getParameter('record'));
        }
    }
