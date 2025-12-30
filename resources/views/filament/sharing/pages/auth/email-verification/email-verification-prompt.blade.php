<x-filament-panels::page.simple>



    <p class="text-center text-sm text-gray-500 dark:text-gray-400">
        {{
            __('filament-panels::pages/auth/email-verification/email-verification-prompt.messages.notification_sent', [
                'email' => filament()->auth()->user()->getEmailForVerification(),
            ])
        }}
    </p>
<div class="flex justify-center items-center flex-col space-y-2">
    <p class="text-center text-sm text-gray-500 dark:text-gray-400">
{{--        {{ __('filament-panels::pages/auth/email-verification/email-verification-prompt.messages.notification_not_received') }}--}}
        To continue, please validate and verify your email address

    </p>
    <p class="text-center text-sm text-gray-500 dark:text-gray-400 ">   {{ $this->resendNotificationAction }}</p>
{{--    <p class="text-gray-200 text-center text-sm ">or</p>--}}
    <p class="pt-4">
    <button wire:click="logout" class="flex flex-row justify-center hover:text-white bg-transparent border rounded border-1 border-gray-600 text-gray-200 cursor-pointer hover:text-white">
        <div class="flex text-sm px-3 py-2 " >Logout</div>
    </button>
    </p>
</div>
</x-filament-panels::page.simple>
