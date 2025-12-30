<x-dynamic-component
    :component="$getFieldWrapperView()"
    :id="$getId()"
    :label="$getLabel()"
    :label-sr-only="$isLabelHidden()"
    :helper-text="$getHelperText()"
    :hint="$getHint()"
{{--    :hint-action="$getHintAction()"--}}
    :hint-color="$getHintColor()"
    :hint-icon="$getHintIcon()"
    :required="$isRequired()"
    :state-path="$getStatePath()"
>
    <div x-data="{

        state:{{ dd($getStatePath()) }},
{{--        state: $wire.entangle('{{ $getStatePath() }}').defer,--}}
        title:'',
        prefix:'',
        ui_avatar_url:''

     }"
         x-init="
    title='`'+ state.title +'`';
    prefix=state.prefix;
    ui_avatar_url='https://ui-avatars.com/api/?name='+prefix+'&amp;color=FFFFFF&amp;background=111827';
"


    >
        <div class="flex flex-row w-full justify-start text-start mb-2">
            <div class="flex items-center filament-tables-image-column mr-2">
                <div style="height: 40px;  width: 40px;" class="overflow-hidden rounded-full">
                    <img :src="ui_avatar_url" style="height: 40px;  width: 40px; " class="object-cover object-center">
                </div>
            </div>
            <h5  class="flex flex-row items-center text-lg font-bold text-primary-600"> <span class="flex" x-text="state.title"></span></h5>
        </div>


        <span> Are you sure you want to download the <span x-text="state.collection" class="italic"></span> file?</span>


    </div>
</x-dynamic-component>
