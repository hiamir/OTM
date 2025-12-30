@props([
'title' => '',     // default empty
'route' => null,   // route name
'href' => null,    // direct URL
'icon' => null     // optional icon
])

@php
    // Determine final href
    $href = $href ?? ($route ? safe_route($route) : '#');
@endphp

<a href="{{ $href }}" class="block px-4 py-2 text-white hover:bg-omj-blue-dark flex items-center gap-2">
    @if($icon)
        <x-icon :name="$icon" class="h-5 w-5"/>
    @endif
    {{ $title }}
</a>
