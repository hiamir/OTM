@props(['class' => 'h-5 w-5'])

<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
     stroke-width="1.5" stroke="currentColor"
    {{ $attributes->merge(['class' => $class]) }}>
    <path stroke-linecap="round" stroke-linejoin="round"
          d="M13.5 2.25L6 13.5h6l-1.5 8.25L18 10.5h-6l1.5-8.25z"/>
</svg>
