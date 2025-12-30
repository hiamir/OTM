@props(['class' => 'h-4 w-4'])

<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
     stroke-width="1.5" stroke="currentColor"
    {{ $attributes->merge(['class' => $class]) }}>
    <path stroke-linecap="round" stroke-linejoin="round"
          d="M13.5 6H18m0 0v4.5M18 6L10.5 13.5"/>
    <path stroke-linecap="round" stroke-linejoin="round"
          d="M18 13.5v4.125A2.625 2.625 0 0115.375 20.25H6.375
             A2.625 2.625 0 013.75 17.625V8.625
             A2.625 2.625 0 016.375 6h4.125"/>
</svg>
