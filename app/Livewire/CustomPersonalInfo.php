<?php

namespace App\Livewire;

use App\Models\Tenant;
use App\Traits\HasFormComponent;
use Filament\Facades\Filament;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Group;
use Jeffgreco13\FilamentBreezy\Livewire\PersonalInfo;

class CustomPersonalInfo extends PersonalInfo
{
    public array $only = ['user_name', 'honorific_id', 'first_name', 'last_name', 'email', 'country_id'];

    public function mount()
    {
        $this->user = Filament::getCurrentPanel()->auth()->user();
        $this->userClass = get_class($this->user);
        $this->hasAvatars = filament('filament-breezy')->hasAvatars();


        if ($this->hasAvatars) {
            $this->only[] = filament('filament-breezy')->getAvatarUploadComponent()->getStatePath(false);
        }
        $this->form->fill($this->user->only($this->only));
    }

    public function submit(): void
    {
        $data = collect($this->form->getState())->only($this->only)->all();
        $data['user_name'] = strtolower($data['user_name']);
        $data['first_name'] = ucwords($data['first_name']);
        $data['last_name'] = ucwords($data['last_name']);
        $data['email'] = strtolower($data['email']);
        $this->user->update($data);
        $this->sendNotification();
    }

    protected function getProfileFormSchema()
    {

        $groupFields = Group::make([
            HasFormComponent::getUserNameFormComponent(),
            HasFormComponent::getEmailFormComponent(),
            HasFormComponent::getHonorificFormComponent(),
            HasFormComponent::getFirstNameFormComponent(),
            HasFormComponent::getLastNameFormComponent(),
            HasFormComponent::selectCountryFormComponent(),
        ])->columnSpan(2);

        return ($this->hasAvatars)
            ? [filament('filament-breezy')->getAvatarUploadComponent(), $groupFields]
            : [$groupFields];
    }
}
