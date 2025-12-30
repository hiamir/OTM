@php
    $componentName = 'heroicon-o-' . $icon;
@endphp
<div class="flex rounded-md relative">
    <div class="flex">
        <div class="flex justify-center items-start px-2 py-2">
            <div class="flex justify-center items-start  h-6 w-6">
                @svg('heroicon-o-' . $icon, 'w-6 h-6', ['style' => 'color: #aaa'])
            </div>
        </div>

        <div class="flex flex-col justify-center pl-3 py-2">
            <p class="text-sm font-bold pb-1">{{ $name }}</p>
            <div class="flex flex-col items-start">
                <p class="text-xs leading-5">{{ $description }}</p>
            </div>
        </div>
    </div>
</div>

