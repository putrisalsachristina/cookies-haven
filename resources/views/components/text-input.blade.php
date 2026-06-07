@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-golden-cream/40 focus:border-coffee-brown focus:ring-coffee-brown rounded-md shadow-sm']) }}>
