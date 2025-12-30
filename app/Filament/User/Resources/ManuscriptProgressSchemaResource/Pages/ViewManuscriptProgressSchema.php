<?php

namespace App\Filament\User\Resources\ManuscriptProgressSchemaResource\Pages;

use App\Filament\Actions\BackAction;
use App\Filament\User\Resources\ManuscriptProgressSchemaResource;
use App\Models\ManuscriptProgressSchema;
use App\Models\ManuscriptProgressTypeCategoryGroup;
use App\Models\Role;
use App\Traits\Data;
use App\Traits\Eloquent;
use Filament\Infolists\Components\Component;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

class ViewManuscriptProgressSchema extends ViewRecord
{
    public static $progressJson;
    protected static string $resource = ManuscriptProgressSchemaResource::class;

    public function mount(int|string $record): void
    {
        self::$progressJson = Eloquent::get_progress(\App\Traits\Data::getParameter('record'));
        parent::mount($record);
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->state(['progress' => (self::$progressJson)])
            ->schema([
                RepeatableEntry::make('progress')
                    ->schema([
                        TextEntry::make('group')
                            ->hiddenLabel()
                            ->state(function (Component $component) {
                                $progress = ($component->getContainer()->getParentComponent()->getState());
                                $id = (explode('.', $component->getStatePath())[1]);
                                return strtoupper(ManuscriptProgressTypeCategoryGroup::find($id)['name']);
                            })
                            ->formatStateUsing(function (Component $component, $state) {
                                $id = (explode('.', $component->getStatePath())[1]);
                                return new HtmlString('<div class="flex flex-col"><span class="flex text-md text-amber-500 font-bold tracking-wide"><span>' . $id . '.      </span><span class="ml-2 ">' . strtoupper(($state)) .
                                    '</span></div>');
                            })->columnSpanFull(),

                        RepeatableEntry::make('category')->hiddenLabel()
                            ->state(function (Component $component) {
                                $progress = ($component->getContainer()->getParentComponent()->getState());
                                $id = (explode('.', $component->getStatePath())[1]);
                                return ($progress[$id]);
                            })
                            ->schema([
                                Section::make('name')
                                    ->hiddenLabel()
                                    ->heading(function (Component $component) {
                                        $id = (explode('.', $component->getStatePath())[3]);
                                        $progress = ($component->getContainer()->getParentComponent()->getState());
                                        return new HtmlString('<div class="text-base">' .
                                            ucwords(Eloquent::get_manuscript_progress_type_category_name_from_id($progress[$id]['name'])
                                                . '</div>'));
                                    })->schema([
                                        TextEntry::make('role_id')
                                            ->state(function (Component $component) {
                                                $parentID = (explode('.', $component->getStatePath())[1]);
                                                $id = (explode('.', $component->getStatePath())[3]);
                                                return ($component->getContainer()->getState()['progress'][$parentID][$id]['role_id']);
                                            })
                                            ->badge()->formatStateUsing(fn($state) => (Role::findById($state)->name))->hiddenLabel()->columnSpanFull()
                                            ->label('Roles'),
                                    ]),
                            ])->grid(2),
                    ])->columnSpanFull(),
            ]);
    }


    public function getTitle(): string|Htmlable
    {
        $id = Data::getParameter('record');
        $schema = ManuscriptProgressSchema::find($id);
        return ($schema !== null) ? $schema->name : 'Schema';
    }

    protected function getHeaderActions(): array
    {
        return [
            BackAction::make('Back')->redirectUrl(name: 'Manuscript Schemas', url: ManuscriptProgressSchemaResource::getUrl())
        ];
    }
}
