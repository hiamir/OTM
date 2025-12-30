<?php

namespace App\Traits;

use App\Mail\PasswordMail;
use App\Models\Admin;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Filament\Events\Auth\Registered;
use Filament\Facades\Filament;
use Filament\Notifications\Auth\VerifyEmail;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;

trait Run
{
	protected Model $user;

	public function createUser($model, $data, $role = null, $randomPassword = null): Model
	{
        $randomNumber = Helper::generateRandomNumber();

// Function to generate a unique username
        $generateUniqueUsername = function ($prefix, $model) use (&$randomNumber) {
            $username = $prefix . $randomNumber;
            // Check if username exists in the model's table
            while ($model::where('user_name', $username)->exists()) {
                $randomNumber = Helper::generateRandomNumber();
                $username = $prefix . $randomNumber;
            }
            return $username;
        };
        if ($model instanceof Admin) {
            if ($role === null) {
                $role = 'Moderator';
            }
            if (!array_key_exists('user_name', $data)) {
                $data['user_name'] = $generateUniqueUsername('admin-', $model);
            } elseif (array_key_exists('user_name', $data)) {
                // If user_name is provided, ensure it's unique
                $data['user_name'] = $generateUniqueUsername('admin-', $model);
            }
        } elseif ($model instanceof User) {
            if ($role === null) {
                $role = 'Guest';
            }
            if (array_key_exists('user_name', $data)) {
                $data['user_name'] = $generateUniqueUsername('user-', $model);
            }
        }

		try {
			DB::transaction(
				function () use ($model, $data, $randomPassword, $role, $randomNumber) {
                    $data['password'] =	($randomPassword !== null) ?  Hash::make($randomPassword): Hash::make(Helper::random_password());


					$data['identifier'] = $randomNumber;
					$data['user_name'] = strtolower($data['user_name']);
					$data['first_name'] = ucwords($data['first_name']);
					$data['last_name'] = ucwords($data['last_name']);

					$this->user = $model::create($data);
					$this->user->assignRole($role);
					event(new Registered($this->user));

//					$this->sendEmailVerificationNotification($this->user);

//						Mail::to($this->email)->send(new PasswordMail($this->user, $randomPassword));

					if (!Auth::check()) {
						Filament::auth()->login($this->user);
						session()->regenerate();
					}

				});

		} catch (\Exception $e) {
			DB::rollBack();
			dd($e->getMessage());
			Helper::errorNotification($e->getMessage());
		}
		return $this->user;
	}

	/**
	 * @throws Exception
	 */
	protected function sendEmailVerificationNotification(Model $user)
	{
		if (!$user instanceof MustVerifyEmail) {
			return;
		}

		if ($user->hasVerifiedEmail()) {
			return;
		}

		if (!method_exists($user, 'notify')) {
			$userClass = $user::class;

			throw new Exception("Model [{$userClass}] does not have a [notify()] method.");
		}
		$panel = Filament::getPanel('user');
		Filament::setCurrentPanel($panel);
		$notification = new VerifyEmail();
		$notification->url = Filament::getVerifyEmailUrl($user);
		$user->notify($notification);
	}



}
