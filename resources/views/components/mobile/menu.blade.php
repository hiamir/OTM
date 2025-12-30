@props(['title'])

<div x-data="{ open: false }">
    <button
        @click="open = !open"
        class="w-full flex justify-between items-center px-4 py-2 text-left text-white bg-omj-blue hover:bg-omj-blue-dark"
    >
        {{ $title }}
        <x-icon.chevron :class="{'rotate-180': open}" class="h-4 w-4 transition-transform"/>
    </button>

    <div x-show="open" x-collapse class="mt-2 space-y-2 pl-4">
        {{ $slot }}
    </div>
</div>
