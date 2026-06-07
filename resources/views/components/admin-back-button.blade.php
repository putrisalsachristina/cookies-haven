@props(['fallbackRoute' => null, 'label' => 'Kembali'])
@php
    $href = $fallbackRoute ?? url()->previous();
@endphp

<a href="{{ $href }}" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/10 bg-slate-900 text-white transition hover:bg-slate-800" title="{{ $label }}">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5">
        <path fill="currentColor" d="M15.41 7.41 14 6l-6 6 6 6 1.41-1.41L10.83 12z"/>
    </svg>
</a>
