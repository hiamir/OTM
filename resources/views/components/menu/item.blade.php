@props(['title', 'description' => '', 'href' => '#'])

<a href="{{ $href }}" class="flex items-center p-2 hover:bg-gray-100 rounded">
    @isset($icon)
        <span class="mr-2">
            {{ $icon }}
        </span>
    @endisset

    <span class="flex flex-col">
        <span class="font-medium">{{ $title }}</span>
        @if($description)
            <span class="text-sm text-gray-500">{{ $description }}</span>
        @endif
    </span>
</a>
