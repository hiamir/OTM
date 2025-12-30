@props(['name', 'class' => 'h-5 w-5'])

<x-dynamic-component
    :component="'icon.' . $name"
    {{ $attributes->merge(['class' => $class]) }}
/>
