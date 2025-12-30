<?php

namespace App\Filament\User\Pages;

use App\Mail\PasswordMail;
use App\Models\Admin;
use App\Models\User;
use App\Traits\HasFormComponent;

use App\Traits\Helper;
use App\Traits\Run;
use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;
use Filament\Events\Auth\Registered;
use Filament\Facades\Filament;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Http\Responses\Auth\Contracts\RegistrationResponse;
use Filament\Notifications\Notification;
use Filament\Support\Enums\MaxWidth;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class UserRegistration extends \Filament\Pages\Auth\Register
{
//    use Run;
	protected static ?string $navigationIcon = 'heroicon-o-document-text';

	protected static string $view = 'filament.user.pages.user-registration';

	public $user;

	public function getMaxWidth(): MaxWidth|string|null
	{
		return MaxWidth::Full;
	}

	public function getMaxContentWidth(): MaxWidth|string|null
	{
		return MaxWidth::Full;
	}


	/**
	 * @throws \Exception
	 */
	public function register(): ?RegistrationResponse
	{
		$this->validate();
		try {
			$this->rateLimit(2);
		} catch (TooManyRequestsException $exception) {
			Notification::make()
				->title(__('filament-panels::pages/auth/register.notifications.throttled.title', [
					'seconds' => $exception->secondsUntilAvailable,
					'minutes' => ceil($exception->secondsUntilAvailable / 60),
				]))
				->body(array_key_exists('body', __('filament-panels::pages/auth/register.notifications.throttled') ?: []) ? __('filament-panels::pages/auth/register.notifications.throttled.body', [
					'seconds' => $exception->secondsUntilAvailable,
					'minutes' => ceil($exception->secondsUntilAvailable / 60),
				]) : null)
				->danger()
				->send();

			return null;
		}

        try {
            DB::transaction(
                function () {
                    $generatedPassword=null;
                    $data = $this->form->getState();


                    if ($data['password'] === null) {
                        $generatedPassword=Helper::random_password();
                        $data['password'] = Hash::make($generatedPassword);
                    }




                    $data['identifier'] = Helper::generateRandomNumber();;
                    $data['user_name'] = strtolower($data['user_name']);
                    $data['first_name'] = ucwords($data['first_name']);
                    $data['last_name'] = ucwords($data['last_name']);

                    $this->user = User::create($data);
                    $this->user->assignRole('Author');
                    event(new Registered($this->user));

                    app()->bind(  \Illuminate\Auth\Listeners\SendEmailVerificationNotification::class, );

                    $this->sendEmailVerificationNotification($this->user);
                    Mail::to($data['email'])->send(new PasswordMail($this->user, $generatedPassword));

                    if (!Auth::check()) {
                        Filament::auth()->login($this->user);
                        session()->regenerate();
                    }

                });

        } catch (\Exception $e) {
            DB::rollBack();
            Helper::errorNotification($e->getMessage());
        }


//		$this->CreateUser();

		return app(RegistrationResponse::class);
	}


	/**
	 * @return array<int | string, string | Form>
	 */
	protected function getForms(): array
	{
		return [
			'form' => $this->form(
				$this->makeForm()
					->schema([
						Section::make([
							HasFormComponent::getUserNameFormComponent(),
							HasFormComponent::getEmailFormComponent(),
						]),
						Section::make([
							HasFormComponent::getPasswordFormComponent(),
							HasFormComponent::getPasswordConfirmationFormComponent(),
						]),
						Section::make([
							HasFormComponent::getHonorificFormComponent(),
							HasFormComponent::getFirstNameFormComponent(),
							HasFormComponent::getLastNameFormComponent(),
							HasFormComponent::selectCountryFormComponent(),
						])


					])
					->statePath('data'),
			),
		];
	}


}
