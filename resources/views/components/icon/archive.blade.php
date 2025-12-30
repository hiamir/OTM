@props(['class' => 'h-5 w-5'])

<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
     stroke-width="1.5" stroke="currentColor"
    {{ $attributes->merge(['class' => $class]) }}>
    <path stroke-linecap="round" stroke-linejoin="round"
          d="M3.375 4.5h17.25c.621 0 1.125.504 1.125 1.125v2.25
             c0 .621-.504 1.125-1.125 1.125H3.375
             A1.125 1.125 0 012.25 7.875v-2.25
             c0-.621.504-1.125 1.125-1.125z"/>
    <path stroke-linecap="round" stroke-linejoin="round"
          d="M4.5 9v9.375A2.625 2.625 0 007.125 21h9.75
             A2.625 2.625 0 0019.5 18.375V9"/>
    <path stroke-linecap="round" stroke-linejoin="round"
          d="M9.75 13.5h4.5"/>
</svg>
