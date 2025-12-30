@php
    $user = filament()->auth()->user();
$userRoles=$user->getRoleNames();
@endphp
<x-filament-widgets::widget>
    <x-filament::section>
        <div class="flex items-center gap-x-3">
            <x-filament-panels::avatar.user size="lg" :user="$user"/>

            <div class="flex-1">
                <h2
                    class="grid flex-1 text-base font-semibold leading-6 text-gray-950 dark:text-white"
                >
                    {{ __('filament-panels::widgets/account-widget.welcome', ['app' => config('app.name')]) }}
                </h2>

                <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">
                    {{ filament()->getUserName($user) }}
                </p>

                <p class="text-sm text-gray-500 dark:text-gray-400">
                <div class="flex felx-col mt-1 gap-x-2">
                @foreach($userRoles as $role)
{{--                {{dd($userRoles)}}--}}
                    <div class="flex dark:bg-rose-600 dark:text-blue-100 bg-blue-300 text-blue-600 text-xxs px-2 py-1 text-xs rounded-md uppercase font-semibold">{{$role}}</div>
                    @endforeach
                </p>
                </div>
            </div>

            <form
                action="{{ filament()->getLogoutUrl() }}"
                method="post"
                class="my-auto"
            >
                @csrf

                <x-filament::button
                    color="gray"
                    icon="heroicon-m-arrow-left-on-rectangle"
                    icon-alias="panels::widgets.account.logout-button"
                    labeled-from="sm"
                    tag="button"
                    type="submit"
                >
                    {{ __('filament-panels::widgets/account-widget.actions.logout.label') }}
                </x-filament::button>
            </form>
        </div>

    </x-filament::section>
</x-filament-widgets::widget>
