<?php

    namespace App\Filament\User\Resources\ManuscriptAbstractSubHeadingTypeResource\Pages;

    use App\Filament\User\Resources\ManuscriptAbstractSubHeadingTypeResource;
    use App\Filament\User\Resources\ManuscriptTypeResource;
    use App\Traits\Helper;
    use Filament\Actions\Action;
    use Filament\Actions\CreateAction;
    use Filament\Resources\Pages\ManageRecords;
    use Filament\Support\Colors\Color;
    use Illuminate\Database\Eloquent\Model;

    class ManageManuscriptAbstractSubHeadingTypes extends ManageRecords
    {
        protected static string $resource = ManuscriptAbstractSubHeadingTypeResource::class;

        protected function getHeaderActions(): array
        {
            return [
                CreateAction::make()->label('Create'),
                Action::make('Manuscript Types')->url(ManuscriptTypeResource::getUrl())->color(Color::Slate),
            ];
        }
    }
