<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-4 py-2 bg-golden-cream/95 border border-golden-cream/40 rounded-md font-semibold text-xs text-dark-cocoa uppercase tracking-widest shadow-sm hover:bg-golden-cream/90 focus:outline-none focus:ring-2 focus:ring-golden-cream/40 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
