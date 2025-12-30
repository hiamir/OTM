@props(['class' => 'h-5 w-5'])

<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
     stroke-width="1.5" stroke="currentColor"
    {{ $attributes->merge(['class' => $class]) }}>
    <path stroke-linecap="round" stroke-linejoin="round"
          d="M12 3a9 9 0 100 18 9 9 0 000-18z"/>
    <path stroke-linecap="round" stroke-linejoin="round"
          d="M3 12h18M12 3c2.25 2.466 3.75 5.466 3.75 9
             0 3.534-1.5 6.534-3.75 9
             -2.25-2.466-3.75-5.466-3.75-9
             0-3.534 1.5-6.534 3.75-9z"/>
</svg>
