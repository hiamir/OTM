<?php

namespace App\Traits;

use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;

trait Sharing
{
	public static function personForm(Form $form): Form
	{
		return $form
			->schema([
				Section::make([
					Grid::make(1)->schema([
						HasFormComponent::getAvatarFormComponent()->alignCenter()->extraAttributes(['class' => 'mb-1']),
						Placeholder::make('roles')
							->hiddenLabel()
							->content(function ($record) {
								if ($record !== null) {
									$html = new HtmlString();
									foreach ($record->roles as $role) {
										$html = $html . '<div class="flex text-xs te rounded px-2 py-1 mx-1 border border-primary-500 dark:bg-primary-600">' . $role->name . '</div>';
									}
									return new HtmlString('<div class="flex flex-row justify-center mb-4">' . $html . '</div><hr class="border-gray-600 my-4">');
								} else {
									return new HtmlString('<div class="flex flex-row justify-center mb-4"><div class="flex text-xs te rounded px-2 py-1 mx-1 border border-primary-500 dark:bg-primary-600">No Roles</div></div><hr class="border-gray-600 my-4">');
								}
							})

					])->columnSpanFull(),

					HasFormComponent::getUserNameFormComponent()->columnSpan(1),
					HasFormComponent::getEmailFormComponent()->columnSpan(1),
				])->columns(['md' => '1', 'lg' => 2]),
				Section::make([
					HasFormComponent::getHonorificFormComponent()->columnSpan(1),
					HasFormComponent::getFirstNameFormComponent()->columnSpan(1),
					HasFormComponent::getLastNameFormComponent()->columnSpan(1),
					HasFormComponent::selectCountryFormComponent()->columnSpan(1),
				])->columns(['md' => '1', 'lg' => 2]),


			]);
	}

	public static function personTableColumns(): Split
	{
		return Split::make(
			[
				ImageColumn::make('avatar')
					->label('photo')
					->circular()
					->getStateUsing(
						fn(Model $record
						) => ($record->avatar_url !== null)
							? (tenant()->getTenantKeyName() !== null) ? tenant_asset($record->avatar_url) : $record->avatar_url
							: Helper::GenerateUiAvatar(
								str_replace(
									' ', '+',
									$record->first_name . ' ' . $record->last_name
								)
							)
					)
					->extraImgAttributes(['img' => 'src'])
					->grow(false),
				Stack::make([


					TextColumn::make('first_name')
						->formatStateUsing(fn($record) => Eloquent::get_honorific_abbreviation_from_id($record->honorific_id) . ' ' . $record->first_name . ' ' . $record->last_name)
						->size('xl')
						->searchable(),
					TextColumn::make('email')
						->icon('heroicon-m-envelope')
						->color(fn($record) => ($record->email_verified_at !== null) ? 'gray' : 'danger')

				]),
				Split::make(
					[
						TextColumn::make('roles.name')
                            ->formatStateUsing(fn($state)=>($state === 'Guest')?'No Roles':$state)
                            ->color(fn($state)=>($state === 'Guest')?'danger':'primary')
							->badge()->alignRight(),
					]
				),

			]
		);
	}
}
