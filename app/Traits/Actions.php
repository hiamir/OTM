<?php

namespace App\Traits;

use App\Mail\PasswordMail;
use App\Models\Address;
use App\Models\Admin;
use App\Models\City;
use App\Models\Country;
use App\Models\DepartmentData;
use App\Models\Organization;
use App\Models\Role;
use App\Models\State;
use App\Models\User;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\Layout\Panel;
use Filament\Tables\Columns\Layout\Split;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

trait Actions
{
public User $person;
    public static function ResetPassword(): Action
    {
        return Action::make('ResetPassword')
            ->icon('heroicon-s-key')
            ->action(function ($record) {
                // Determine if we're resetting an Admin or User
                $resetableType = get_class($record);
                $isAdmin = $resetableType === 'App\Models\Admin';

                // Email validation
                if (empty($record->email) || !filter_var($record->email, FILTER_VALIDATE_EMAIL)) {
                    Log::error('Password reset failed: Invalid email', [
                        'type' => $resetableType,
                        'id' => $record->id
                    ]);
                    Helper::successNotification('Invalid email address');
                    return;
                }

                // Rate limiting
                try {
                    if (!self::canResetPassword($record)) {
                        Helper::successNotification('Please wait before requesting another reset');
                        return;
                    }
                } catch (\Exception $e) {
                    Log::error('Rate limit check failed', [
                        'type' => $resetableType,
                        'error' => $e->getMessage()
                    ]);
                }

                // Password generation (16 character random string)
                $randomPassword = bin2hex(random_bytes(8));
                if (!$randomPassword) {
                    Helper::successNotification('Password generation failed');
                    return;
                }

                // Process reset
                try {
                    DB::transaction(function () use ($record, $randomPassword, $resetableType) {
                        $record->password = Hash::make($randomPassword);
                        $record->save();

                        if (Schema::hasTable('password_reset_logs')) {
                            $authUser = auth()->user();

                         DB::table('password_reset_logs')->insert([
                                'resetable_type' => $resetableType,
                                'resetable_id' => $record->id,
                                'reset_at' => now(),
                                'ip_address' => request()->ip(),
                                'initiator_type' => $authUser ? get_class($authUser) : null,
                                'initiator_id' => $authUser ? $authUser->id : null,
                                'created_at' => now(),
                                'updated_at' => now()
                            ]);
                        }
                    });

                    // Send appropriate email based on type
//                    $mailClass = $isAdmin ? PasswordMail::class : PasswordMail::class;
                    Mail::to($record->email)->send(new PasswordMail($record, $randomPassword));

                    Log::info('Password reset processed', [
                        'type' => $resetableType,
                        'id' => $record->id
                    ]);
                    Helper::successNotification('Password has been reset and emailed');

                } catch (\Exception $e) {
                    Log::error('Password reset failed', [
                        'type' => $resetableType,
                        'error' => $e->getMessage(),
                        'trace' => substr($e->getTraceAsString(), 0, 300)
                    ]);
                    Helper::successNotification($e->getMessage());
                }
            })
            ->requiresConfirmation()
            ->modalDescription(fn($record) => new HtmlString(
                'Reset password for <strong>'.e($record->full_name).'</strong>?'))
            ->modalSubmitActionLabel('Confirm Reset');
    }

    protected static function canResetPassword($record): bool
    {
        $resetableType = get_class($record);
        $cacheKey = 'pwd_reset_'.md5($resetableType.$record->id.$record->email);

        // 1. Try cache first
        try {
            if (Cache::has($cacheKey)) {
                return false;
            }
            Cache::put($cacheKey, true, now()->addMinutes(1));
            return true;
        } catch (\Exception $e) {
            Log::warning('Cache failed, falling back to database', [
                'type' => $resetableType,
                'error' => $e->getMessage()
            ]);
        }

        // 2. Fallback to database check using the new table structure
        if (Schema::hasTable('password_reset_logs')) {
            try {
                $recentReset = DB::table('password_reset_logs')
                    ->where('resetable_type', $resetableType)
                    ->where('resetable_id', $record->id)
                    ->where('reset_at', '>', now()->subMinutes(1))
                    ->exists();

                return !$recentReset;
            } catch (\Exception $e) {
                Log::error('Database rate limit check failed', [
                    'type' => $resetableType,
                    'error' => $e->getMessage()
                ]);
            }
        }

        // 3. If all checks fail, allow the reset
        return true;
    }

    public static function personAddress(): Action|null
    {
        return Action::make('address')
            ->icon('heroicon-o-shield-check')
            ->closeModalByClickingAway(false)
            ->form([
                Placeholder::make('address')->columnSpanFull()
                    ->live()
                    ->label(fn(Get $get) => ($get('organization_id') !== null && $get('department_data_id') !== null)
                        ?
                        new HtmlString
                        ('
                                <div class="flex text-md text-white px-2.5 py-2 bg-primary-600   justify-center items-center"><span class="flex">'. Helper::getAddressWithDepartment($get('organization_id'),$get('department_data_id')) .'</span></div>
                        ')
                        :
                        new HtmlString
                        ('
                                <div class="flex text-md text-white px-2.5 py-2 bg-red-600/[0.5]  justify-center items-center"><span class="flex">Select Department and Organization...</span></div>
                        '))
                        ->columnSpanFull(),
                Group::make([

                    Fieldset::make('Place')->schema([

                        HasFormComponent::getOrganizationFormComponent()
                            ->afterStateUpdated(function (Set $set, $state) {
                                $organization = Organization::find($state);
                                $set('country_id', $organization->country_id);
                                $set('state_id', $organization->state_id);
                                $set('city_id', $organization->city_id);
                            })
                            ->relationship(name: 'organizations', titleAttribute: 'name')
                            ->createOptionForm([
                                HasFormComponent::selectDepartmentData(),

                                Fieldset::make()->label('Organization')->schema([Grid::make(2)->schema([HasFormComponent::selectOrganizationTypeComponent(), HasFormComponent::textName()])]),
                                Fieldset::make()->label('Place')->schema([Grid::make(3)->schema([HasFormComponent::selectCountryFormComponent(), HasFormComponent::selectStateFormComponent(), HasFormComponent::selectCityFormComponent()])]),
                                Fieldset::make()->label('Domains')->schema([Grid::make(1)->schema([HasFormComponent::repeaterDomains()->grid(['sm' => 1, 'md' => 2, 'lg' => 3, 'xl'])])]),
                                Fieldset::make()->label('Websites')->schema([Grid::make(1)->schema([HasFormComponent::repeaterWebsites()->grid(['sm' => 1, 'md' => 2, 'lg' => 3])])]),
                            ]),

                        HasFormComponent::selectCountryFormComponent()
                            ->disabled()
                            ->options(fn(Get $get) => ($get('organization_id') !== null) ? Country::where('id', Organization::find($get('organization_id'))->country_id)->pluck('name', 'id') : null)
                            ->required(fn(Get $get): bool => Country::where('id', Organization::find($get('organization_id')))->count() > 0),


                        HasFormComponent::selectStateFormComponent()
                            ->disabled()
                            ->options(fn(Get $get) => ($get('country_id') !== null) ? State::where('id', Organization::find($get('organization_id'))->state_id)->pluck('name', 'id') : null)
                            ->required(fn(Get $get): bool => $get('organization_id') !== null && State::where('id', Organization::find($get('organization_id'))->state_id)->count() > 0),

                        HasFormComponent::selectCityFormComponent()
                            ->disabled()
                            ->options(fn(Get $get) => ($get('state_id') !== null) ? City::where('id', Organization::find($get('organization_id'))->city_id)->pluck('name', 'id') : null)
                            ->required(fn(Get $get): bool => $get('organization_id') !== null && City::where('id', Organization::find($get('organization_id'))->city_id)->count() > 0),
                    ]),


                ])->columns(['sm' => 1, 'xl' => 1, '2xl' => 1]),
                Fieldset::make('Department')->schema(fn(Get $get)=>[HasFormComponent::selectDepartmentData($get('organization_id'))->reactive()
//                    ->options(fn(Get $get)=>departmentData::where('organization_id','=',null)->orWhere('organization_id','=',$get('organization_id'))->pluck('name','id'))
                    ->columnSpanFull()]),


            ])
            ->action(function ($data,$record) {
                $address = new Address();
                $address->organization_id=$data['organization_id'];
                $address->department_id=$data['department_data_id'];
                $record->addresses()->save($address);
            });
    }


    /**
     * Generates a Filament Action for assigning roles to a user or admin, with a highly interactive, multi-select component.
     * This Person Roles Action offers a polished UI with a solid dropdown, unique role icons, alphabetical grouping, and enhanced feedback.
     * Key features:
     * - Conditionally renders based on the provided slug ('admin' or 'user') to determine the guard and role set.
     * - Displays a searchable, multi-select dropdown with a white background, rounded corners, and no focus ring.
     * - Groups roles alphabetically (e.g., A, B) with non-selectable headers for better organization.
     * - Uses a disabled-like shade (fully opaque) for the input, with hover effects, animations, and styled pills.
     * - Tailwind CSS styling for a modern, cohesive appearance, consistent with other form components (e.g., username).
     * - Enhanced accessibility with ARIA attributes, keyboard navigation, and screen reader support.
     * - Includes loading feedback, error animations, success animations, and notifications after role updates.
     */
    public static function personRoles($slug): Action|null
    {
        $name = null;
        $guard = null;
        if (strtolower($slug) === 'admin') {
            $name = 'adminRoles';
            $guard = 'admin';
        } elseif (strtolower($slug) === 'user') {
            $name = 'userRoles';
            $guard = 'web';
        } else {
            $name = 'rolesUnknown';
            $guard = 'null';
        }

        return ($name !== null && $guard !== null) ? Action::make($name)
            ->icon('heroicon-o-shield-check')
            ->closeModalByClickingAway(false)
            ->form(
                ($guard !== 'null') ?
                    [
                        Select::make('roles')
                            ->preload()
                            ->reactive()
                            ->multiple()
                            ->searchable()
                            ->label('Roles')
                            ->options(function () use ($guard) {
                                // Fetch and group roles by first letter
                                $roles = ($guard === 'admin' || $guard === 'web')
                                    ? Role::query()
                                        ->where('guard_name', $guard)
                                        ->where('name', '<>', 'Guest')
                                        ->orderBy('name')
                                        ->get()
                                    : collect([]);

                                $grouped = $roles->groupBy(function ($role) {
                                    return strtoupper(substr($role->name, 0, 1));
                                })->sortKeys();

                                $options = [];
                                foreach ($grouped as $letter => $group) {
                                    $options[$letter] = $group->pluck('name', 'id')->toArray();
                                }

                                \Log::debug('Grouped roles', ['options' => $options]);
                                return $options;
                            })
                            ->getOptionLabelFromRecordUsing(function ($record) {
                                // Map role names to unique user-related emojis with accessibility
                                $icon = match (strtolower($record->name)) {
                                    'editor' => '<span aria-hidden="true" class="mr-2 text-base">🧑‍💼</span>',
                                    'admin' => '<span aria-hidden="true" class="mr-2 text-base">🛡️</span>',
                                    'manager' => '<span aria-hidden="true" class="mr-2 text-base">👑</span>',
                                    'moderator' => '<span aria-hidden="true" class="mr-2 text-base">⚖️</span>',
                                    default => '<span aria-hidden="true" class="mr-2 text-base">👤</span>',
                                };
                                \Log::debug('Role option: ' . $record->name . ' with icon');
                                return $icon . $record->name;
                            })
                            ->placeholder('Search roles...')
                            ->disabled(
                                fn() => Role::query()->where('guard_name', $guard)->count() === 0
                            )
                            ->default(
                                fn($record) => $record->roles->where('name', '!==', 'Guest')->pluck('name')->toArray()
                            )
                            ->required()
                            ->extraAttributes([
                                'class' => 'form-select bg-gray-100 opacity-100 border-gray-300 text-gray-700 rounded-lg shadow-sm hover:bg-gray-200 focus:ring-0 !focus:ring-0 focus:ring-offset-0 !focus:ring-offset-0 focus:shadow-none !focus:shadow-none focus:outline-none !focus:outline-none focus:border-gray-300 !focus:border-gray-300 outline-none !outline-none focus:before:content-none focus:after:content-none focus-visible:none transition-all duration-300 pr-12',
                                'class:disabled' => 'cursor-not-allowed opacity-50',
                                'class:error' => 'border-red-500 animate-shake',
                                'aria-describedby' => 'roles-error',
                                'aria-label' => 'Select roles for the user',
                                'aria-multiselectable' => 'true',
                                'aria-live' => 'polite',
                                'x-data' => '{
                                init() {
                                    this.$el.addEventListener("search-failed", () => {
                                        try {
                                            $tooltip("No roles found", { timeout: 1500 });
                                        } catch (e) {
                                            alert("No roles found");
                                        }
                                    });
                                    this.$el.addEventListener("change", (e) => {
                                        try {
                                            $tooltip(e.detail.added ? "Role added" : "Role removed", { timeout: 1000 });
                                        } catch (e) {
                                            console.log(e.detail.added ? "Role added" : "Role removed");
                                        }
                                    });
                                    this.$el.addEventListener("loading", () => {
                                        this.$el.classList.add("animate-pulse");
                                    });
                                    this.$el.addEventListener("loaded", () => {
                                        this.$el.classList.remove("animate-pulse");
                                    });
                                }
                            }',
                                // Style the dropdown panel
                                'x-bind:class' => '{ \"bg-white border-gray-300 shadow-lg rounded-lg max-h-64 overflow-y-auto transition-all duration-300 ease-in-out transform scale-95 origin-top\": true }',
                            ])
                            ->validationMessages([
                                'required' => 'At least one role is required.',
                            ])
                            ->hint('e.g., Editor, Manager')
                            ->helperText('Select one or more roles. Type to search or use arrow keys.')
                            ->loadingMessage('Loading roles...'),
                    ] : null
            )
            ->disabled(fn() => $guard === 'null')
            ->action(function (array $data, $record): void {
                $roleGuest = Role::where('name', 'Guest')->where('guard_name', 'web')->first();
                if (count($data['roles']) === 1) {
                    if (in_array('Guest', $data['roles'])) {
                        $data['roles'][0] = $roleGuest->id;
                    }
                } else {
                    $roleData = array_diff($data['roles'], ['Guest']);
                    $roleData = array_diff($roleData, [$roleGuest->id]);
                    $data['roles'] = $roleData;
                }

                try {
                    $record->syncRoles($data['roles']);
                    \Log::debug('Roles synced for record ID: ' . $record->id, ['roles' => $data['roles']]);
                } catch (\Exception $e) {
                    \Log::error('Failed to sync roles: ' . $e->getMessage());
                    throw $e;
                }
            })
            ->after(function () {
                \Filament\Notifications\Notification::make()
                    ->title('Roles Updated')
                    ->success()
                    ->icon('heroicon-o-check-circle')
                    ->body('<span class="animate-bounce inline-block mr-1">✔</span> Roles successfully updated.')
                    ->send();
            }) :
            null;
    }
}
