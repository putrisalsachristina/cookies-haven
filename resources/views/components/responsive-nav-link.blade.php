@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-coffee-brown text-start text-base font-medium text-dark-cocoa bg-golden-cream/20 focus:outline-none focus:text-dark-cocoa focus:bg-golden-cream/20 focus:border-coffee-brown transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-coffee-brown/75 hover:text-dark-cocoa hover:bg-golden-cream/20 hover:border-golden-cream/40 focus:outline-none focus:text-dark-cocoa focus:bg-golden-cream/20 focus:border-golden-cream/40 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
