@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-coffee-brown text-sm font-medium leading-5 text-dark-cocoa focus:outline-none focus:border-coffee-brown transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-coffee-brown/80 hover:text-dark-cocoa hover:border-golden-cream/40 focus:outline-none focus:text-dark-cocoa focus:border-golden-cream/40 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
