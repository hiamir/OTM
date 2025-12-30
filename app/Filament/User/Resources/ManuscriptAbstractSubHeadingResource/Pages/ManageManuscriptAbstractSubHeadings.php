<?php

namespace App\Filament\User\Resources\ManuscriptAbstractSubHeadingResource\Pages;

use App\Filament\User\Resources\ManuscriptAbstractSubHeadingResource;

use App\Filament\User\Resources\ManuscriptAbstractSubHeadingTypeResource;
use App\Filament\User\Resources\ManuscriptTypeResource;
use App\Models\Department;
use App\Models\ManuscriptAbstractSubHeading;
use App\Models\ManuscriptType;
use App\Traits\Data;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Pages\Actions;
use Filament\Resources\Pages\ManageRecords;
use Filament\Support\Colors\Color;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;

class ManageManuscriptAbstractSubHeadings extends ManageRecords
{
    protected static string $resource = ManuscriptAbstractSubHeadingResource::class;

    public ?int $manuscriptID=null;

    public function mount():void{
        $this->manuscriptID=request('record');
    }

    public function getSubheading()
    : string|Htmlable|null
    {
        $manuscriptType=ManuscriptType::find(Data::getParameter('record'));
        return 'Listing sub-headings for '.$manuscriptType->name;
    }

    protected function getActions(): array
    {
        return [
            CreateAction::make()->label('Create')->mutateFormDataUsing(function(array $data){
                $data['manuscript_type_id']=$this->manuscriptID;
                return $data;
            }),

            Action::make('Back')->action('redirectBack')->color(Color::Slate),
        ];
    }

    public function redirectBack()
    {
        return redirect(ManuscriptTypeResource::getUrl('index'));
    }
}
