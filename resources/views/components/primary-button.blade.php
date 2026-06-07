<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-dark-cocoa border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-coffee-brown focus:bg-coffee-brown active:bg-dark-cocoa focus:outline-none focus:ring-2 focus:ring-golden-cream focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
