@props(['class' => 'h-5 w-5'])

<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
     stroke-width="1.5" stroke="currentColor"
    {{ $attributes->merge(['class' => $class]) }}>
    <path stroke-linecap="round" stroke-linejoin="round"
          d="M10.5 6.75L6.75 10.5a4.243 4.243 0 006 6l3.75-3.75
             a4.243 4.243 0 00-6-6z"/>
    <path stroke-linecap="round" stroke-linejoin="round"
          d="M12 12l4.5 4.5"/>
</svg>
