<x-filament::modal icon="heroicon-o-information-circle" alignment="center" width="lg" :close-by-clicking-away="false">
    <x-slot name="trigger">
        <x-filament::button>
            Open modal
        </x-filament::button>
    </x-slot>

    <x-slot name="heading">
        Modal heading
    </x-slot>

    <x-slot name="description">
        Modal description
    </x-slot>

    <x-filament::input.wrapper>
        <x-filament::input
            type="text"
            wire:model="name"
        />
    </x-filament::input.wrapper>

{{--    <x-filament::button--}}
{{--        type="submit"--}}
{{--    >--}}
{{--        Filament--}}
{{--    </x-filament::button>--}}

    <x-slot name="footerActions">
        <x-filament::button name="submit">
            New user
        </x-filament::button>
    </x-slot>

</x-filament::modal>
