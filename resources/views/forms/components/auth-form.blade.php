<div {{ $attributes }}
     wire:ignore.self
     x-cloak
     x-data="{ state: $wire.$entangle('{{ $getStatePath() }}'), isShowAuth: '{{ $getIsShowAuth() }}' }

"


     x-init="function(){
        console.log(isShowAuth)
             $wire.on('isAuthEvent', (event) => {
             isShowAuth=event[0]
                console.log(event[0])
             })

       }"

     {{--        x-on:isShowAuth.window="isShowAuth = $event.detail.name"--}}
{{--     @isShowAuth.window="console.log($event)"--}}
>

    @if(count($getChildComponentContainer()->getComponents())>0 )
{{--        @if(in_array('current_password', explode('.',$getChildComponentContainer()->getComponents()[0]->getChildComponents()[0]->getStatePath() ) ))--}}
            <x-filament::section x-show="isShowAuth"
                                 icon="{{ $getAuthIcon() }}"
                                 icon-size="md"
            >


                <x-slot name="heading">
                   {{ $getAuthHeading() }}
                </x-slot>

                <x-slot name="description">
                    {{ $getAuthDescription() }}
                </x-slot>

                {{(array_values($getChildComponentContainer()->getComponents())[0])}}

            </x-filament::section>
        @endif


{{--        @if(isset($getChildComponentContainer()->getComponents()[1]))--}}
            @if(count($getChildComponentContainer()->getComponents()[1]->getChildComponents()) > 0)
                <x-filament::section x-show="!isShowAuth"
                                     icon="{{ $getFormIcon() }}"
                                     icon-size="md"
                >
                    <x-slot name="heading">
                        {{ $getFormHeading() }}
                    </x-slot>

                    <x-slot name="description">
                        {{ $getFormDescription() }}
                    </x-slot>

                    {{ array_values($getChildComponentContainer()->getComponents())[1]}}


                </x-filament::section>
{{--            @endif--}}
        @endif


{{--        @if(in_array('current_password', explode('.',$getChildComponentContainer()->getComponents()[0]->getChildComponents()[0]->getStatePath() ) ))--}}
            <div
                x-cloak
                x-show="isShowAuth"
                wire:click="dispatchFormEvent('auth')"
                class=" flex justify-center items-center mt-6">
                {{$getAuthAction()}}
            </div>
{{--        @endif--}}

        {{--            @if(isset($getChildComponentContainer()->getComponents()[1]))--}}
        {{--                @if(count($getChildComponentContainer()->getComponents()[1]->getChildComponents()) > 0)--}}
        {{--                    <div--}}
        {{--                        x-cloak--}}
        {{--                        wire:click="dispatchFormEvent('submit')"--}}
        {{--                        x-show="!isShowAuth"--}}
        {{--                        class=" flex justify-center items-center mt-6">--}}
        {{--                        {{$getSubmitAction()}}--}}
        {{--                    </div>--}}
        {{--                @endif--}}
        {{--            @endif--}}
        {{--        @endif--}}
{{--    @else--}}
{{--        <x-filament::badge color="danger" size="lg">--}}
{{--            Authenticaton Form Error!--}}
{{--        </x-filament::badge>--}}
{{--    @endif--}}
</div>


