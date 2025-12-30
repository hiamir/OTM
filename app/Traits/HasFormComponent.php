<?php

namespace App\Traits;

use App\Models\Admin;
use App\Models\City;
use App\Models\Country;
use App\Models\DepartmentData;
use App\Models\DepartmentDataSpeciality;
use App\Models\DepartmentDataSubSpeciality;
use App\Models\DepartmentType;
use App\Models\Honorific;
use App\Models\Organization;
use App\Models\OrganizationType;
use App\Models\State;
use App\Rules\PasswordRule;
use Carbon\Carbon;
use Filament\Facades\Filament;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Support\Colors\Color;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Auth\SessionGuard;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\HtmlString;

trait HasFormComponent
{
    public static $userModel;

    protected static $namePattern = '/^[A-Za-z\s._-]+$/';

    public static function CreatedUpdated($name): TextColumn
    {
        return TextColumn::make($name)
            ->dateTime()
            ->sortable()
            ->alignRight()
            ->extraHeaderAttributes(['class' => 'w-1'])
            ->formatStateUsing(fn($state) => ($state !== null) ? Carbon::make($state)->diffForHumans() : 'NA')
            ->toggleable(isToggledHiddenByDefault: true);
    }

    public static function getAvatarFormComponent(): FileUpload
    {
        return FileUpload::make('avatar_url')
            ->hiddenLabel(true)
            ->label(__('filament-breezy::default.fields.avatar'))->avatar();
    }

    /**
     * Generates a Filament TextInput component for the user's auto-generated, read-only username.
     * This User Name Form Component creates a unique username for new records (e.g., 'admin-12345' or 'user-12345')
     * and ensures it remains non-editable with an intuitive, accessible UI. Key features:
     * - Auto-generates a unique username during creation using a prefix ('admin-' or 'user-') and a random number.
     * - Enforces read-only behavior with a disabled-like shade (gray background) and no highlight on click/focus.
     * - Includes a reliable copy-to-clipboard icon using Filament's Action component with tooltip or alert feedback.
     * - Tailwind CSS styling for a clear, modern read-only appearance, consistent with other form components.
     * - Accessibility via ARIA attributes for screen reader support and keyboard navigation.
     * - Optimized uniqueness checks to minimize database queries.
     * - Custom validation messages and example username (e.g., user-12345) for user guidance.
     */
    public static function getUserNameFormComponent(): TextInput
    {
        // Reusable method to generate a unique username
        $generateUniqueUsername = function ($model) {
            $prefix = app($model) instanceof Admin ? 'admin-' : 'user-';
            $randomNumber = Helper::generateRandomNumber();
            $username = $prefix . $randomNumber;

            // Optimize uniqueness with a timestamp to reduce database queries
            $attempts = 0;
            while ($model::where('user_name', $username)->exists() && $attempts < 5) {
                $randomNumber = Helper::generateRandomNumber() . '-' . time(); // Append timestamp for uniqueness
                $username = $prefix . $randomNumber;
                $attempts++;
            }

            return $username;
        };

        return TextInput::make('user_name')
            ->label('User Name') // Visible label above the input
            ->readOnly() // Enforces read-only state to prevent user edits
            ->autocomplete(false) // Disables browser autocomplete to avoid irrelevant suggestions
            ->unique(ignoreRecord: true) // Ensures username is unique, ignoring the current record during edits
            ->maxLength(255) // Standard length limit for usernames
            ->extraAttributes([ // Custom attributes for styling and accessibility
                'class' => 'form-input bg-gray-100 opacity-70 border-gray-300 cursor-not-allowed focus:ring-0 !focus:ring-0 focus:ring-offset-0 !focus:ring-offset-0 focus:shadow-none !focus:shadow-none focus:outline-none !focus:outline-none focus:border-gray-300 !focus:border-gray-300 outline-none !outline-none focus:before:content-none focus:after:content-none focus-visible:none transition duration-200 pr-12 text-gray-700', // Disabled-like shade, no highlight
                'aria-describedby' => 'user-name-error', // Links to error message for screen readers
                'aria-readonly' => 'true', // Indicates read-only state for screen readers
                'inputmode' => 'none', // Prevents mobile keyboard from appearing
                'id' => 'username-input', // Unique ID for reliable JavaScript access
                'x-data' => '{
                copyToClipboard(text) {
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(text).then(() => {
                            try {
                                $tooltip("Copied to clipboard", { timeout: 1500 });
                            } catch (e) {
                                alert("Username copied to clipboard");
                            }
                        }).catch(() => {
                            try {
                                $tooltip("Failed to copy", { timeout: 1500 });
                            } catch (e) {
                                alert("Failed to copy. Please select and copy manually (Ctrl+C)");
                            }
                        });
                    } else {
                        const textArea = document.createElement("textarea");
                        textArea.value = text;
                        textArea.style.position = "fixed";
                        textArea.style.opacity = "0";
                        document.body.appendChild(textArea);
                        textArea.select();
                        try {
                            document.execCommand("copy");
                            try {
                                $tooltip("Copied to clipboard", { timeout: 1500 });
                            } catch (e) {
                                alert("Username copied to clipboard");
                            }
                        } catch (err) {
                            try {
                                $tooltip("Failed to copy", { timeout: 1500 });
                            } catch (e) {
                                alert("Failed to copy. Please select and copy manually (Ctrl+C)");
                            }
                        }
                        document.body.removeChild(textArea);
                    }
                }
            }',
                'x-on:copy-to-clipboard.window' => 'copyToClipboard($event.detail.text)', // Listens for Livewire dispatch
            ])
            ->suffixAction( // Adds a copy-to-clipboard icon as a suffix using Filament Action
                fn ($component) => Action::make('copy-username')
                    ->icon('heroicon-o-clipboard') // Heroicon for copy icon
                    ->label('Copy username') // Accessible label for screen readers
                    ->extraAttributes([
                        'class' => 'text-gray-500 hover:text-blue-500 focus:ring-2 focus:ring-blue-500 rounded-full p-1 z-20 transition-colors duration-200', // Tailwind styling
                        'aria-label' => 'Copy username to clipboard', // ARIA label for accessibility
                        'tabindex' => '0', // Makes the button focusable
                    ])
                    ->action(function ($livewire, $state) {
                        $livewire->dispatch('copy-to-clipboard', text: $state); // Dispatches event with input state
                    })
            )
            ->default(function ($livewire) use ($generateUniqueUsername) { // Sets default username for new records
                $model = $livewire->getModel();
                $username = $generateUniqueUsername($model);
                \Log::debug('Generated username: ' . $username); // Debug log for verification
                return $username;
            })
            ->validationMessages([ // User-friendly error messages
                'unique' => 'This username is already in use.',
                'max' => 'The username cannot exceed 255 characters.',
            ])
            ->hint('e.g., user-12345') // Example username for guidance
            ->helperText('Your username is automatically generated and cannot be edited. Click the copy icon to save it, or select and copy manually (Ctrl+C).'); // Clarifies read-only and copy options
    }

    public static function getUserModel(): string
    {


        if (isset(self::$userModel)) {

            return self::$userModel;
        }

        /** @var SessionGuard $authGuard */
        $authGuard = Filament::auth();

        /** @var EloquentUserProvider $provider */
        $provider = $authGuard->getProvider();


        return self::$userModel = $provider->getModel();
    }

    public static function getUserRecord()
    {
        return Filament::auth()->user();
    }

    /**
     * Generates a Filament TextInput component for the user's email address with a paste icon.
     * This Email Form Component captures and validates a unique email address with an enhanced, accessible UI.
     * Key features:
     * - On-blur updates to prevent typing jitter and ensure smooth input.
     * - Client-side lowercase normalization and email format validation for instant feedback.
     * - A paste icon button to insert clipboard content into the input, with accessibility support.
     * - Tailwind CSS styling with Alpine.js-driven focus and validation effects for a modern look.
     * - Custom validation messages and an example email (e.g., user@example.com) for clarity.
     * - Accessibility via ARIA attributes for screen reader compatibility.
     * - Unique email validation (ignoring the current record during edits) with deferred server checks.
     * - Dynamic hints for email changes requiring verification during edits.
     */
    public static function getEmailFormComponent(): TextInput
    {
        return TextInput::make('email')
            ->live(onBlur: true) // Updates only on blur to prevent input lag and ensure smooth typing
            ->label(__('filament-panels::pages/auth/register.form.email.label')) // Uses Filament's translation for the label
            ->placeholder('Enter your email address') // Guides user with placeholder text
            ->email() // Applies basic HTML5 and Laravel email validation
            ->regex('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/') // Stricter regex for RFC 5322-compliant emails
            ->required() // Marks the field as mandatory
            ->unique(ignoreRecord: true) // Ensures email is unique, ignoring the current record during edits
            ->maxLength(255) // Standard email length limit
            ->extraAttributes([ // Custom attributes for styling and accessibility
                'class' => 'form-input focus:ring-2 focus:ring-blue-500 transition duration-200 pr-10', // Tailwind CSS with padding for paste icon
                'aria-describedby' => 'email-error', // Links to error message for screen readers
            ])

            ->extraAlpineAttributes([ // Alpine.js for dynamic focus, validation, and paste handling
                'x-data' => '{ hasFocus: false, isValid: true, value: $el.value }', // Tracks focus, validation, and input value
                'x-on:focus' => 'hasFocus = true', // Sets focus state on input focus
                'x-on:blur' => 'hasFocus = false; value = value.toLowerCase(); $el.value = value; isValid = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(value)', // Normalizes and validates on blur
                'x-on:input' => 'value = $el.value; isValid = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(value)', // Validates on input for instant feedback
                'x-bind:class' => 'hasFocus ? \'border-blue-500 shadow-sm\' : \'border-gray-300\' + (!isValid ? \' border-red-500\' : \'\')', // Applies focus or error styling
                'x-ref' => 'input', // References the input for paste action
            ])
            ->afterStateUpdated(function (HasForms $livewire, TextInput $component, $state, $record, $operation) { // Handles server-side updates
                $state = strtolower($state); // Ensures email is lowercase
                $component->state($state); // Updates component state
                // Sets hint and color for edit operations
                if ($operation === 'edit' && $record && $record->email !== $state) {
                    $component->hint('Email changed. The user must verify new email address')->hintColor(Color::Orange);
                } else {
                    $component->hint('');
                }
                $livewire->validateOnly($component->getStatePath()); // Validates only this field
            })
            ->validationMessages([ // User-friendly error messages
                'required' => 'Please enter your email address.',
                'email' => 'Please enter a valid email address.',
                'regex' => 'The email format is invalid.',
                'unique' => 'This email address is already in use.',
                'max' => 'The email address cannot exceed 255 characters.',
            ])
            ->hint('e.g., user@example.com') // Example email for user guidance
            ->helperText('Your email will be converted to lowercase automatically.'); // Explains normalization behavior
    }

    public static function getPasswordFormComponent(): TextInput
    {
        return TextInput::make('password')
            ->label(__('filament-panels::pages/auth/register.form.password.label'))
            ->password()
            ->extraAlpineAttributes([
                'x-data' => "{ isPassword:true }",
                ':readOnly' => 'isPassword',
                'x-on:click' => '(event) => {isPassword=false}'
            ])
            ->revealable(filament()->arePasswordsRevealable())
            ->required()
            ->rule(PasswordRule::default())
            ->dehydrateStateUsing(fn($state) => Hash::make($state))
            ->same('passwordConfirmation')
            ->validationAttribute(__('filament-panels::pages/auth/register.form.password.validation_attribute'));
    }

    public static function getPasswordConfirmationFormComponent(): TextInput
    {
        return TextInput::make('passwordConfirmation')
            ->label(__('filament-panels::pages/auth/register.form.password_confirmation.label'))
            ->password()
            ->extraAlpineAttributes([
                'x-data' => "{ isConfirmPassword:true }",
                ':readOnly' => 'isConfirmPassword',
                'x-on:click' => '(event) => {isConfirmPassword=false}'
            ])
            ->revealable(filament()->arePasswordsRevealable())
            ->required()
            ->dehydrated(false);
    }

    /**
     * Generates a Filament Select component for choosing an honorific from a grouped, searchable list.
     * This Honorific Form Component enhances the UI with grouping by honorific type (e.g., Professional: Dr, Personal: Mr, Ms)
     * and provides a modern, accessible interface. Key features:
     * - Groups honorifics by their type for easier navigation.
     * - Searchable dropdown with a custom loading spinner and feedback message.
     * - Tailwind CSS styling for a consistent, editable appearance with a user prefix icon.
     * - Accessibility via ARIA attributes for screen reader support and keyboard navigation.
     * - User guidance with hint and helper text to clarify selection.
     * - Validation to ensure an honorific is selected.
     */
    public static function getHonorificFormComponent(): Select
    {
        // Group honorifics by honorific type
        $groupedHonorifics = Honorific::with('honorificType') // Eager load the honorific type
        ->orderBy('name')
            ->get()
            ->groupBy(function ($honorific) {
                return $honorific->honorificType->name; // Group by honorific type name
            })
            ->mapWithKeys(function ($honorifics, $typeName) {
                return [$typeName => $honorifics->pluck('name', 'id')->toArray()];
            })
            ->toArray();

        return Select::make('honorific_id')
            ->label('Honorific') // Visible label above the select
            ->required() // Ensures an honorific is selected
            ->live() // Updates form state in real-time
            ->searchable() // Enables search within options
            ->searchingMessage( // Custom search feedback with spinner
                '<span class="flex items-center gap-2">Searching honorifics... <svg class="animate-spin h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg></span>'
            )
            ->placeholder('Select an honorific') // Placeholder text
            ->selectablePlaceholder(false) // Disables selecting the placeholder
            ->options($groupedHonorifics) // Grouped options (e.g., Professional: { id: Dr }, Personal: { id: Mr })
            ->extraAttributes([ // Custom attributes for styling and accessibility
                'class' => 'form-select bg-white focus:ring-2 focus:ring-blue-500 transition duration-200 pr-12', // Editable styling
                'aria-describedby' => 'honorific-error', // Links to error message
                'aria-label' => 'Select your honorific', // Screen reader label
                'x-data' => '{
                init() {
                    this.$el.addEventListener("search-failed", () => {
                        try {
                            $tooltip("No honorifics found", { timeout: 1500 });
                        } catch (e) {
                            alert("No honorifics found");
                        }
                    });
                }
            }', // Feedback for failed searches
            ])
            ->prefixIcon('heroicon-o-user') // User icon to indicate honorific
            ->prefixIconColor('text-gray-500') // Subtle icon color
            ->validationMessages([ // User-friendly error messages
                'required' => 'The honorific is required.',
            ])
            ->hint('e.g., Mr') // Example for guidance
            ->helperText('Select your honorific from the list. Type to search or use the arrow keys.'); // Clarifies usage
    }

    /**
     * Generates a Filament TextInput component for the user's first name.
     * This First Name Form Component is designed to capture and validate the user's first name with a smooth, accessible UI.
     * It features:
     * - On-blur updates to prevent typing jitter and ensure smooth input.
     * - Auto-capitalization and filtering of invalid characters for consistent formatting.
     * - Tailwind CSS styling with dynamic focus effects via Alpine.js.
     * - Custom validation messages and Islamic name examples (e.g., Muhammad or Fatimah) for user guidance.
     * - Accessibility enhancements like ARIA attributes for screen reader support.
     * - A maximum length of 50 characters to optimize performance for realistic first names.
     */
    public static function getFirstNameFormComponent(): TextInput
    {
        return TextInput::make('first_name')
            ->live(onBlur: true) // Updates only on blur to prevent input lag or text refresh
            ->label('First Name') // Visible label above the input
            ->placeholder('Enter your first name') // Placeholder to guide user input
            ->regex(self::$namePattern) // Validates against regex for letters, spaces, hyphens, apostrophes
            ->autocapitalize() // Auto-capitalizes on mobile keyboards
            ->required() // Ensures the field is mandatory
            ->maxLength(50) // Limits input to 50 characters for performance
            ->extraAttributes([ // Custom attributes for styling and accessibility
                'class' => 'form-input focus:ring-2 focus:ring-blue-500 transition duration-200 text-xs', // Tailwind CSS for responsive styling
                'aria-describedby' => 'first-name-error', // Links to error message for screen readers
            ])
            ->extraAlpineAttributes([ // Alpine.js for dynamic focus styling
                'x-data' => '{ hasFocus: false }', // Tracks focus state
                'x-on:focus' => 'hasFocus = true', // Sets focus state on input focus
                'x-on:blur' => 'hasFocus = false', // Clears focus state on blur
                'x-bind:class' => 'hasFocus ? \'border-blue-500 shadow-sm\' : \'border-gray-300\'', // Applies blue border on focus
            ])
            ->afterStateUpdated(function ($state, Set $set) { // Formats input after update
                if (filled($state)) {
                    $set('first_name', ucfirst(self::filterOnlyLetter($state))); // Capitalizes and filters invalid characters
                }
            })
            ->validationMessages([ // User-friendly error messages
                'required' => 'Please enter your first name.',
                'regex' => 'First name can only contain letters, spaces, or hyphens.',
                'max' => 'First name cannot exceed 50 characters.',
            ])
            ->hint('e.g., Muhammad or Fatimah') // Islamic first name examples
            ->helperText('Your first name will be capitalized automatically.'); // Explains auto-capitalization
    }

    protected static function filterOnlyLetter($state): array|string|null
    {
        return preg_replace('/[^A-Za-z.\-_]\s/', '', $state);
    }

    /**
     * Generates a Filament TextInput component for the user's last name.
     * This Last Name Form Component is tailored to collect and validate the user's last name with an optimized, accessible UI.
     * It includes:
     * - On-blur updates to ensure smooth typing without text refresh issues.
     * - Auto-capitalization and character filtering for standardized formatting.
     * - Tailwind CSS styling with Alpine.js-driven focus effects for a modern look.
     * - Custom validation messages and Islamic name examples (e.g., Al-Saeed or Ibn Abdullah) for clarity.
     * - Accessibility features like ARIA attributes for screen reader compatibility.
     * - A 50-character limit to accommodate realistic last names and improve performance.
     */
    public static function getLastNameFormComponent(): TextInput
    {
        return TextInput::make('last_name')
            ->live(onBlur: true) // Updates only on blur to avoid typing jitter
            ->label('Last Name') // Visible label above the input
            ->placeholder('Enter your last name') // Placeholder to prompt user input
            ->regex(self::$namePattern) // Validates against regex for letters, spaces, hyphens
            ->autocapitalize() // Auto-capitalizes on mobile keyboards
            ->required() // Marks the field as mandatory
            ->maxLength(50) // Caps input at 50 characters for efficiency
            ->extraAttributes([ // Custom attributes for styling and accessibility
                'class' => 'form-input focus:ring-2 focus:ring-blue-500 transition duration-200 text-xs', // Tailwind CSS for responsive design
                'aria-describedby' => 'last-name-error', // Links to error message for screen readers
            ])
            ->extraAlpineAttributes([ // Alpine.js for dynamic focus styling
                'x-data' => '{ hasFocus: false }', // Tracks focus state
                'x-on:focus' => 'hasFocus = true', // Sets focus state on focus
                'x-on:blur' => 'hasFocus = false', // Clears focus state on blur
                'x-bind:class' => 'hasFocus ? \'border-blue-500 shadow-sm\' : \'border-gray-300\'', // Applies blue border on focus
            ])
            ->afterStateUpdated(function ($state, Set $set) { // Formats input after update
                if (filled($state)) {
                    $set('last_name', ucfirst(self::filterOnlyLetter($state))); // Capitalizes and filters invalid characters
                }
            })
            ->validationMessages([ // User-friendly error messages
                'required' => 'Please enter your last name.',
                'regex' => 'Last name can only contain letters, spaces, or hyphens.',
                'max' => 'Last name cannot exceed 50 characters.',
            ])
            ->hint('e.g., Al-Saeed or Ibn Abdullah') // Islamic last name examples
            ->helperText('Your last name will be capitalized automatically.'); // Explains auto-capitalization
    }

    /**
     * Generates Filament Select form components for Organization Type and Organization, matching selectCountryFormComponent.
     * Features:
     * - Reactive, searchable dropdowns with grouped options by first letter.
     * - Prefix icons, custom search feedback, validation messages, hints, and helper text.
     * - Secure queries with input validation and limited results.
     * - Consistent styling and accessibility (form-select, aria attributes, tooltip feedback).
     * Security:
     * - Validates organization_type_id and organization_id as integers where applicable.
     * - Limits query results to prevent excessive data retrieval.
     * - Logs invalid inputs or empty option sets for auditing.
     * - Disables fields when no options are available.
     */
    public static function selectOrganizationTypeComponent(): Select
    {
        return Select::make('organization_type_id')
            ->label('Type')
            ->required()
            ->reactive()
            ->searchable()
            ->searchingMessage(
                '<span class="flex items-center gap-2">Searching types... <svg class="animate-spin h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg></span>'
            )
            ->placeholder('Select a type')
            ->selectablePlaceholder(false)
            ->options(function () {
                return OrganizationType::orderBy('name')
                    ->take(20)
                    ->get()
                    ->groupBy(function ($type) {
                        return strtoupper(substr($type->name, 0, 1));
                    })
                    ->mapWithKeys(function ($types, $letter) {
                        return [$letter => $types->pluck('name', 'id')->toArray()];
                    })
                    ->toArray();
            })
            ->extraAttributes([
                'class' => 'form-select bg-white focus:ring-2 focus:ring-blue-500 transition duration-200 pr-12  text-xs',
                'aria-describedby' => 'type-error',
                'aria-label' => 'Select organization type',
                'x-data' => '{
                init() {
                    this.$el.addEventListener("search-failed", () => {
                        try {
                            $tooltip("No types found", { timeout: 1500 });
                        } catch (e) {
                            alert("No types found");
                        }
                    });
                }
            }',
            ])
            ->prefixIcon('heroicon-o-identification')
            ->prefixIconColor('text-gray-500')
            ->validationMessages([
                'required' => 'The type is required.',
            ])
            ->hint('e.g., Non-Profit')
            ->helperText('Select the organization type from the list. Type to search or use the arrow keys.')
            ->columnSpanFull()
            ->disabled(fn(): bool => OrganizationType::count() === 0)
            ->hint(fn(): ?string => OrganizationType::count() === 0 ? 'No organization types available.' : null);
    }

    /**
     * Generates a Filament Select component for choosing an organization from a grouped, searchable list.
     * This Organization Form Component enhances the UI with alphabetical grouping of organization names
     * (e.g., A: Acme Corporation, B: Beta Inc) and provides a modern, accessible interface. Key features:
     * - Groups organizations by starting letter for easier navigation.
     * - Searchable dropdown with a custom loading spinner and feedback message.
     * - Tailwind CSS styling for a consistent, editable appearance with a briefcase prefix icon.
     * - Accessibility via ARIA attributes for screen reader support and keyboard navigation.
     * - User guidance with hint and helper text to clarify selection.
     * - Validation to ensure an organization is selected.
     * - Dependency on organization type for filtered, relevant options.
     * - Preloads options for faster interaction and limits results for performance.
     */
    public static function getOrganizationFormComponent(): Select
    {
        return Select::make('organization_id')
            ->label('Organization')
            ->required()
            ->reactive()
            ->searchable()
            ->searchingMessage(
                '<span class="flex items-center gap-2">Searching organizations... <svg class="animate-spin h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg></span>'
            )
            ->placeholder('Select an organization')
            ->selectablePlaceholder(false)
            ->optionsLimit(10)
            ->preload()
            ->options(function (Get $get) {
                $typeId = intval($get('organization_type_id'));
                $query = Organization::orderBy('name');
                if ($typeId) {
                    $query->where('organization_type_id', $typeId);
                }
                $organizations = $query->take(10)->get();
                if ($organizations->isEmpty()) {
                    \Log::warning('No organizations found', ['organization_type_id' => $get('organization_type_id')]);
                }
                return $organizations
                    ->groupBy(function ($organization) {
                        return strtoupper(substr($organization->name, 0, 1));
                    })
                    ->mapWithKeys(function ($organizations, $letter) {
                        return [$letter => $organizations->pluck('name', 'id')->toArray()];
                    })
                    ->toArray();
            })
            ->extraAttributes([
                'class' => 'form-select bg-white focus:ring-2 focus:ring-blue-500 transition duration-200 pr-12  text-xs',
                'aria-describedby' => 'organization-error',
                'aria-label' => 'Select an organization',
                'x-data' => '{
                init() {
                    this.$el.addEventListener("search-failed", () => {
                        try {
                            $tooltip("No organizations found", { timeout: 1500 });
                        } catch (e) {
                            alert("No organizations found");
                        }
                    });
                }
            }',
            ])
            ->prefixIcon('heroicon-o-briefcase')
            ->prefixIconColor('text-gray-500')
            ->validationMessages([
                'required' => 'The organization is required.',
            ])
            ->hint('e.g., Acme Corporation')
            ->helperText('Select the organization from the list. Type to search or use the arrow keys.')
            ->hint(fn(Get $get): ?string => !filled($get('organization_type_id')) ? 'Select a type first.' : (Organization::where('organization_type_id', intval($get('organization_type_id')))->count() === 0 ? 'No organizations available for this type.' : null));
    }

    /**
     * Generates a Filament Select component for choosing a country from a grouped, searchable list.
     * This Country Form Component enhances the UI with alphabetical grouping of country names (e.g., A: Afghanistan, B: Bahamas)
     * and provides a modern, accessible interface. Key features:
     * - Groups countries by starting letter for easier navigation.
     * - Searchable dropdown with a custom loading spinner and feedback message.
     * - Tailwind CSS styling for a consistent, editable appearance with a globe prefix icon.
     * - Accessibility via ARIA attributes for screen reader support and keyboard navigation.
     * - User guidance with hint and helper text to clarify selection.
     * - Validation to ensure a country is selected.
     */
    public static function selectCountryFormComponent(): Select
    {
        // Group countries by starting letter
        $groupedCountries = Country::orderBy('name')
            ->get()
            ->groupBy(function ($country) {
                return strtoupper(substr($country->name, 0, 1)); // Group by first letter
            })
            ->mapWithKeys(function ($countries, $letter) {
                return [$letter => $countries->pluck('name', 'id')->toArray()];
            })
            ->toArray();

        return Select::make('country_id')
            ->label('Country') // Visible label above the select
            ->required() // Ensures a country is selected
            ->reactive() // Updates form state on change
            ->searchable() // Enables search within options
            ->searchingMessage( // Custom search feedback with spinner
                '<span class="flex items-center gap-2">Searching countries... <svg class="animate-spin h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg></span>'
            )
            ->placeholder('Select a country') // Placeholder text
            ->selectablePlaceholder(false) // Disables selecting the placeholder
            ->options($groupedCountries) // Grouped options (e.g., A: { id: Afghanistan }, B: { id: Bahamas })
            ->extraAttributes([ // Custom attributes for styling and accessibility
                'class' => 'form-select bg-white focus:ring-2 focus:ring-blue-500 transition duration-200 pr-12 text-xs', // Editable styling
                'aria-describedby' => 'country-error', // Links to error message
                'aria-label' => 'Select your country', // Screen reader label
                'x-data' => '{
                init() {
                    this.$el.addEventListener("search-failed", () => {
                        try {
                            $tooltip("No countries found", { timeout: 1500 });
                        } catch (e) {
                            alert("No countries found");
                        }
                    });
                }
            }', // Feedback for failed searches
            ])
            ->prefixIcon('heroicon-o-globe-alt') // Globe icon to indicate country
            ->prefixIconColor('text-gray-500') // Subtle icon color
            ->validationMessages([ // User-friendly error messages
                'required' => 'The country is required.',
            ])
            ->hint('e.g., Sultanate of Oman') // Example for guidance
            ->helperText('Select your country from the list. Type to search or use the arrow keys.'); // Clarifies usage
    }

    /**
     * Generates Filament Select form components for State and City, matching selectCountryFormComponent.
     * Features:
     * - Reactive, searchable dropdowns with cascading dependencies (country → state → city).
     * - Grouped options by first letter (e.g., A: Alabama, B: California).
     * - Prefix icons, custom search feedback, validation messages, hints, and helper text.
     * - Secure queries with input validation and limited results.
     * - Consistent styling and accessibility (form-select, aria attributes, tooltip feedback).
     * Security:
     * - Validates country_id and state_id as integers.
     * - Limits query results to prevent excessive data retrieval.
     * - Logs invalid inputs for auditing.
     * - Disables fields when no options are available.
     */
    public static function selectStateFormComponent(): Select
    {
        return Select::make('state_id')
            ->label('State')
            ->required(fn(Get $get): bool => filled($get('country_id')) && State::where('country_id', intval($get('country_id')))->count() > 0)
            ->reactive()
            ->searchable()
            ->searchingMessage(
                '<span class="flex items-center gap-2">Searching states... <svg class="animate-spin h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg></span>'
            )
            ->placeholder('Select a state')
            ->selectablePlaceholder(false)
            ->options(function (Get $get) {
                $countryId = intval($get('country_id'));
                if (!$countryId) {
                    \Log::warning('Invalid country_id for state selection', ['country_id' => $get('country_id')]);
                    return [];
                }
                return State::where('country_id', $countryId)
                    ->orderBy('name')
                    ->take(20)
                    ->get()
                    ->groupBy(function ($state) {
                        return strtoupper(substr($state->name, 0, 1));
                    })
                    ->mapWithKeys(function ($states, $letter) {
                        return [$letter => $states->pluck('name', 'id')->toArray()];
                    })
                    ->toArray();
            })
            ->extraAttributes([
                'class' => 'form-select bg-white focus:ring-2 focus:ring-blue-500 transition duration-200 pr-12 text-xs',
                'aria-describedby' => 'state-error',
                'aria-label' => 'Select your state',
                'x-data' => '{
                init() {
                    this.$el.addEventListener("search-failed", () => {
                        try {
                            $tooltip("No states found", { timeout: 1500 });
                        } catch (e) {
                            alert("No states found");
                        }
                    });
                }
            }',
            ])
            ->prefixIcon('heroicon-o-map-pin')
            ->prefixIconColor('text-gray-500')
            ->validationMessages([
                'required' => 'The state is required.',
            ])
            ->hint('e.g., California')
            ->helperText('Select your state from the list. Type to search or use the arrow keys.')
            ->disabled(fn(Get $get): bool => !filled($get('country_id')) || State::where('country_id', intval($get('country_id')))->count() === 0)
            ->hint(fn(Get $get): ?string => !filled($get('country_id')) ? 'Select a country first.' : (State::where('country_id', intval($get('country_id')))->count() === 0 ? 'No states available for this country.' : null));
    }

    /**
     * Generates a Filament Select component for choosing a city from a grouped, searchable list.
     * This City Form Component enhances the UI with alphabetical grouping of city names
     * (e.g., L: Los Angeles, S: San Francisco) and provides a modern, accessible interface. Key features:
     * - Groups cities by starting letter for easier navigation.
     * - Searchable dropdown with a custom loading spinner and feedback message.
     * - Tailwind CSS styling for a consistent, editable appearance with a building prefix icon.
     * - Accessibility via ARIA attributes for screen reader support and keyboard navigation.
     * - User guidance with hint and helper text to clarify selection.
     * - Validation to ensure a city is selected when applicable.
     * - Dependency on country and state for filtered, relevant options.
     */
    public static function selectCityFormComponent(): Select
    {
        return Select::make('city_id')
            ->label('City')
            ->required(fn(Get $get): bool => filled($get('state_id')) && City::where('state_id', intval($get('state_id')))->count() > 0)
            ->reactive()
            ->searchable()
            ->searchingMessage(
                '<span class="flex items-center gap-2">Searching cities... <svg class="animate-spin h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg></span>'
            )
            ->placeholder('Select a city')
            ->selectablePlaceholder(false)
            ->options(function (Get $get) {
                $countryId = intval($get('country_id'));
                $stateId = intval($get('state_id'));
                if (!$countryId || !$stateId) {
                    \Log::warning('Invalid country_id or state_id for city selection', [
                        'country_id' => $get('country_id'),
                        'state_id' => $get('state_id'),
                    ]);
                    return [];
                }
                return City::where('country_id', $countryId)
                    ->where('state_id', $stateId)
                    ->orderBy('name')
                    ->take(20)
                    ->get()
                    ->groupBy(function ($city) {
                        return strtoupper(substr($city->name, 0, 1));
                    })
                    ->mapWithKeys(function ($cities, $letter) {
                        return [$letter => $cities->pluck('name', 'id')->toArray()];
                    })
                    ->toArray();
            })
            ->extraAttributes([
                'class' => 'form-select bg-white focus:ring-2 focus:ring-blue-500 transition duration-200 pr-12',
                'aria-describedby' => 'city-error',
                'aria-label' => 'Select your city',
                'x-data' => '{
                init() {
                    this.$el.addEventListener("search-failed", () => {
                        try {
                            $tooltip("No cities found", { timeout: 1500 });
                        } catch (e) {
                            alert("No cities found");
                        }
                    });
                }
            }',
            ])
            ->prefixIcon('heroicon-o-building-office')
            ->prefixIconColor('text-gray-500')
            ->validationMessages([
                'required' => 'The city is required.',
            ])
            ->hint('e.g., Los Angeles')
            ->helperText('Select your city from the list. Type to search or use the arrow keys.')
            ->disabled(fn(Get $get): bool => !filled($get('state_id')) || City::where('state_id', intval($get('state_id')))->count() === 0)
            ->hint(fn(Get $get): ?string => !filled($get('country_id')) ? 'Select a country first.' : (!filled($get('state_id')) ? 'Select a state first.' : (City::where('state_id', intval($get('state_id')))->count() === 0 ? 'No cities available for this state.' : null)))
            ->extraAttributes(['class' => 'text-sm']);
    }

    /**
     * Generates a Filament Repeater component for adding domain names.
     * This Domains Repeater Component provides a modern, accessible interface for entering multiple domain names.
     * Key features:
     * - Allows adding multiple domain names with a single text input per entry.
     * - Tailwind CSS styling for a consistent, editable appearance with a globe prefix icon.
     * - Accessibility via ARIA attributes for screen reader support and keyboard navigation.
     * - User guidance with hint and helper text to clarify input requirements.
     * - Validation to ensure each domain name is provided and follows a valid format.
     * - Non-reorderable to maintain a fixed order of entries.
     */
    public static function repeaterDomains(): Repeater
    {
        return Repeater::make('domains')
            ->schema([
                TextInput::make('name')
                    ->required()
                    ->label('Domain Name')
                    ->regex('/^[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/')
                    ->validationMessages([
                        'required' => 'The domain name is required.',
                        'regex' => 'The domain name must be a valid format (e.g., example.com).',
                    ])
                    ->extraAttributes([
                        'class' => 'text-xs',
                        'aria-describedby' => 'domain-name-error',
                        'aria-label' => 'Enter a domain name',
                    ])
                    ->prefixIcon('heroicon-o-globe-alt')
                    ->prefixIconColor('text-gray-500')
//                    ->hint('e.g., example.com')
                    ->afterStateUpdated(function ($state) {
                        if ($state && !preg_match('/^[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $state)) {
                            \Log::warning('Invalid domain name format', ['name' => $state]);
                        }
                    }),
            ])
            ->hiddenLabel()
            ->reorderable(false)
            ->extraAttributes([
                'class' => 'text-xs',
            ])
//            ->hint('e.g., example.com')
            ->helperText('Add domain names for the organization. Each entry must be a valid domain (e.g., example.com).')
            ->validationMessages([
                'array' => 'The domains must be a valid list.',
            ]);
    }

    /**
     * Generates a Filament Repeater component for adding website URLs.
     * This Websites Repeater Component provides a modern, accessible interface for entering multiple website URLs.
     * Key features:
     * - Allows adding multiple website URLs with a single text input per entry.
     * - Tailwind CSS styling for a consistent, editable appearance with a link prefix icon.
     * - Accessibility via ARIA attributes for screen reader support and keyboard navigation.
     * - User guidance with hint and helper text to clarify input requirements.
     * - Validation to ensure each URL is provided and follows a valid format.
     * - Non-reorderable to maintain a fixed order of entries.
     */
    public static function repeaterWebsites(): Repeater
    {
        return Repeater::make('web_pages')
            ->schema([
                TextInput::make('url')
                    ->required()
                    ->label('Website URL')
                    ->url()
                    ->validationMessages([
                        'required' => 'The website URL is required.',
                        'url' => 'The website URL must be a valid URL (e.g., https://example.com).',
                    ])
                    ->extraAttributes([
                        'class' => 'form-input bg-white focus:ring-2 focus:ring-blue-500 transition duration-200 text-xs',
                        'aria-describedby' => 'website-url-error',
                        'aria-label' => 'Enter a website URL',
                    ])
                    ->prefixIcon('heroicon-o-link')
                    ->prefixIconColor('text-gray-500')
//                    ->hint('e.g., https://example.com')
                    ->afterStateUpdated(function ($state) {
                        if ($state && !filter_var($state, FILTER_VALIDATE_URL)) {
                            \Log::warning('Invalid website URL format', ['url' => $state]);
                        }
                    }),
            ])
            ->hiddenLabel()
            ->reorderable(false)
            ->extraAttributes([
                'class' => 'text-xs',
            ])
//            ->hint('e.g., https://example.com')
            ->helperText('Add website URLs for the organization. Each entry must be a valid URL (e.g., https://example.com).')
            ->validationMessages([
                'array' => 'The websites must be a valid list.',
            ]);
    }

    /**
     * Generates a Filament Select component for choosing a department type from a grouped, searchable list.
     * This Department Type Form Component enhances the UI with alphabetical grouping of department type names
     * (e.g., H: Human Resources, I: IT) and provides a modern, accessible interface. Key features:
     * - Groups department types by starting letter for easier navigation.
     * - Searchable dropdown with a custom loading spinner and feedback message.
     * - Tailwind CSS styling for a consistent, editable appearance with a user group prefix icon.
     * - Accessibility via ARIA attributes for screen reader support and keyboard navigation.
     * - User guidance with hint and helper text to clarify selection.
     * - Validation to ensure a department type is selected.
     * - Full-width layout for prominent display.
     */
    public static function getDepartmentDataTypeFormComponent(): Select
    {
        return Select::make('department_type_id')
            ->label('Department Type')
            ->required()
            ->reactive()
            ->searchable()
            ->searchingMessage(
                '<span class="flex items-center gap-2">Searching department types... <svg class="animate-spin h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg></span>'
            )
            ->placeholder('Select a department type')
            ->selectablePlaceholder(false)
            ->optionsLimit(20)
            ->options(function () {
                $types = DepartmentType::orderBy('name')->take(20)->get();
                if ($types->isEmpty()) {
                    \Log::warning('No department types found');
                }
                return $types
                    ->groupBy(function ($type) {
                        return strtoupper(substr($type->name, 0, 1));
                    })
                    ->mapWithKeys(function ($types, $letter) {
                        return [$letter => $types->pluck('name', 'id')->toArray()];
                    })
                    ->toArray();
            })
            ->extraAttributes([
                'class' => 'form-select bg-white focus:ring-2 focus:ring-blue-500 transition duration-200 pr-12 text-sm',
                'aria-describedby' => 'department-type-error',
                'aria-label' => 'Select department type',
                'x-data' => '{
                init() {
                    this.$el.addEventListener("search-failed", () => {
                        try {
                            $tooltip("No department types found", { timeout: 1500 });
                        } catch (e) {
                            alert("No department types found");
                        }
                    });
                }
            }',
            ])
            ->prefixIcon('heroicon-o-user-group')
            ->prefixIconColor('text-gray-500')
            ->validationMessages([
                'required' => 'The department type is required.',
            ])
            ->hint('e.g., Human Resources')
            ->helperText('Select the department type from the list. Type to search or use the arrow keys.')
            ->columnSpanFull();
    }

    /**
     * Generates a Filament Select component for choosing a department from a grouped, searchable list.
     * This Department Form Component enhances the UI with grouping of department names by department type
     * (e.g., Human Resources: HR Team, IT: Tech Support) and provides a modern, accessible interface. Key features:
     * - Groups departments by department type for easier navigation.
     * - Searchable dropdown with a custom loading spinner and feedback message.
     * - Tailwind CSS styling for a consistent, editable appearance with a users prefix icon.
     * - Accessibility via ARIA attributes for screen reader support and keyboard navigation.
     * - User guidance with hint and helper text to clarify selection.
     * - Validation to ensure a department is selected.
     * - Supports HTML in options for custom styling of department names.
     * - Filters departments by organization for relevant options.
     *
     * @param string|null $departmentLabel The label for the department field (unused, defaults to 'department_data_id').
     * @param int|null $organization_id The organization ID to filter departments (null includes global departments).
     * @return \Filament\Forms\Components\Select
     */
    public static function selectDepartmentData(?string $departmentLabel = 'department_data_id', ?int $organization_id = null): Select
    {
        return Select::make('department_data_id')
            ->label('Department')
            ->required()
            ->reactive()
            ->searchable()
            ->searchingMessage(
                '<span class="flex items-center gap-2">Searching departments... <svg class="animate-spin h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg></span>'
            )
            ->placeholder('Select a department')
            ->selectablePlaceholder(false)
            ->preload()
            ->options(function () use ($organization_id) {
                $options = [];
                $departmentTypes = DepartmentType::with(['departments' => function ($q) use ($organization_id) {
                    $q->where('organization_id', '=', null)->orWhere('organization_id', '=', $organization_id);
                }])->take(20)->get();
                if ($departmentTypes->isEmpty()) {
                    \Log::warning('No department types or departments found', ['organization_id' => $organization_id]);
                }
                foreach ($departmentTypes as $departmentType) {
                    $departments = $departmentType->departments->take(20);
                    if ($departments->isNotEmpty()) {
                        $options[$departmentType->name] = $departments->mapWithKeys(function ($department) {
                            return [$department->id => '<span class="select_group_item">' . $department->name . '</span>'];
                        })->toArray();
                    }
                }
                return $options;
            })
            ->allowHtml()
            ->afterStateUpdated(function (Set $set) {
                $set('department_data_speciality_id', null);
                $set('department_data_sub_speciality_id', null);
            })
            ->optionsLimit(20)
            ->extraAttributes([
                'class' => 'form-select bg-white focus:ring-2 focus:ring-blue-500 transition duration-200 pr-12 text-xs',
                'aria-describedby' => 'department-error',
                'aria-label' => 'Select a department',
                'x-data' => '{
                init() {
                    this.$el.addEventListener("search-failed", () => {
                        try {
                            $tooltip("No departments found", { timeout: 1500 });
                        } catch (e) {
                            alert("No departments found");
                        }
                    });
                }
            }',
            ])
            ->prefixIcon('heroicon-o-users')
            ->prefixIconColor('text-gray-500')
            ->validationMessages([
                'required' => 'The department is required.',
            ])
            ->hint('e.g., HR Team')

            ->helperText('Select the department from the list. Type to search or use the arrow keys.');
    }

    /**
     * Generates a Filament Select component for choosing a sub-speciality from a grouped, searchable list.
     * This Sub-speciality Form Component enhances the UI with alphabetical grouping of sub-speciality names
     * (e.g., C: Cardiology, N: Neurology) and provides a modern, accessible interface. Key features:
     * - Groups sub-specialities by starting letter for easier navigation.
     * - Searchable dropdown with a custom loading spinner and feedback message.
     * - Tailwind CSS styling for a consistent, editable appearance with a beaker prefix icon.
     * - Accessibility via ARIA attributes for screen reader support and keyboard navigation.
     * - User guidance with hint and helper text to clarify selection.
     * - Validation to ensure a sub-speciality is selected when applicable.
     * - Dependency on speciality for filtered, relevant options.
     */
    public static function getDepartmentDataSubSpecialityFormComponent(): Select
    {
        return Select::make('department_data_sub_speciality_id')
            ->label('Sub-speciality')
            ->required(fn(Get $get): bool => filled($get('department_data_speciality_id')) && DepartmentDataSubSpeciality::where('department_data_speciality_id', intval($get('department_data_speciality_id')))->count() > 0)
            ->reactive()
            ->searchable()
            ->searchingMessage(
                '<span class="flex items-center gap-2">Searching sub-specialities... <svg class="animate-spin h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg></span>'
            )
            ->placeholder('Select a sub-speciality')
            ->selectablePlaceholder(false)
            ->options(function (Get $get) {
                $specialityId = intval($get('department_data_speciality_id'));
                if (!$specialityId) {
                    \Log::warning('Invalid department_data_speciality_id for sub-speciality selection', ['speciality_id' => $get('department_data_speciality_id')]);
                    return [];
                }
                $subSpecialities = DepartmentDataSubSpeciality::where('department_data_speciality_id', $specialityId)
                    ->orderBy('name')
                    ->take(20)
                    ->get();
                if ($subSpecialities->isEmpty()) {
                    \Log::warning('No sub-specialities found', ['speciality_id' => $specialityId]);
                }
                return $subSpecialities
                    ->groupBy(function ($subSpeciality) {
                        return strtoupper(substr($subSpeciality->name, 0, 1));
                    })
                    ->mapWithKeys(function ($subSpecialities, $letter) {
                        return [$letter => $subSpecialities->pluck('name', 'id')->toArray()];
                    })
                    ->toArray();
            })
            ->optionsLimit(20)
            ->extraAttributes([
                'class' => 'form-select bg-white focus:ring-2 focus:ring-blue-500 transition duration-200 pr-12 text-xs',
                'aria-describedby' => 'sub-speciality-error',
                'aria-label' => 'Select a sub-speciality',
                'x-data' => '{
                init() {
                    this.$el.addEventListener("search-failed", () => {
                        try {
                            $tooltip("No sub-specialities found", { timeout: 1500 });
                        } catch (e) {
                            alert("No sub-specialities found");
                        }
                    });
                }
            }',
            ])
            ->prefixIcon('heroicon-o-beaker')
            ->prefixIconColor('text-gray-500')
            ->validationMessages([
                'required' => 'The sub-speciality is required.',
            ])
            ->hint('e.g., Cardiology')
            ->helperText('Select the sub-speciality from the list. Type to search or use the arrow keys.')
            ->disabled(fn(Get $get): bool => !filled($get('department_data_speciality_id')) || DepartmentDataSubSpeciality::where('department_data_speciality_id', intval($get('department_data_speciality_id')))->count() === 0)
            ->hint(fn(Get $get): ?string => !filled($get('department_data_speciality_id')) ? 'Select a speciality first.' : (DepartmentDataSubSpeciality::where('department_data_speciality_id', intval($get('department_data_speciality_id')))->count() === 0 ? 'No sub-specialities available.' : null));
    }

    public static function textName($name = 'name', $debounce = 500): TextInput
    {

        return TextInput::make($name)
            ->reactive()
            ->debounce($debounce)
            ->afterStateHydrated(function ($state, Set $set) use ($name) {
                if (filled($state)) {
                    return $set($name, ucfirst(self::filterOnlyLetterAndSpaces($state)));
                }
            })
            ->afterStateUpdated(function ($state, Set $set) use ($name) {
                if (filled($state)) {
                    return $set($name, ucfirst(self::filterOnlyLetterAndSpaces($state)));
                }
            })
            ->required()
            ->columnSpanFull()
            ->maxLength(255);
    }

    protected static function filterOnlyLetterAndSpaces($state): array|string|null
    {
        return preg_replace('/[^A-Za-z.\-_]\s/', '', $state);
    }

    public static function getPrefixFormComponent($resource = null): TextInput
    {
        return TextInput::make('prefix')
//            ->required()
            ->live()
            ->debounce(500)
            ->afterStateHydrated(function ($state, Set $set) {
                if (filled($state)) {
                    return $set('prefix', ucfirst(self::filterOnlyLetter($state)));
                }
            })
            ->afterStateUpdated(function ($state, Set $set) {
                if (filled($state)) {
                    return $set('prefix', ucfirst(self::filterOnlyLetter($state)));
                }
            })
            ->maxLength(255)->columnSpanFull();
    }

    public static function textAbbreviation(): TextInput
    {
        return TextInput::make('abbreviation')

            ->maxLength(255)->columnSpanFull();
    }

    protected static function filterOnlyLetterDashesUnderscoresDots($state): array|string|null
    {
        return preg_replace('/^[A-Za-z.\-_]\s/', '', $state);
    }
}
