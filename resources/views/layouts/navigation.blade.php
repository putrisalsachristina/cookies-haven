@php
    $isAdmin = str_starts_with(request()->path(), 'admin');
    $cartCount = collect(session('cart', []))->sum('quantity');
@endphp

<nav x-data="{ open: false }" class="fixed inset-x-0 top-0 z-50 {{ $isAdmin ? 'border-b border-white/10 bg-slate-950/95 shadow-lg shadow-black/25' : 'border-b border-caramel-brown/40 bg-choco-dark/95 shadow-lg shadow-choco-dark/25' }} backdrop-blur-xl transition duration-500">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <a href="/" class="flex items-center gap-3 transition hover:opacity-90">
                <img src="{{ asset('image/logo.jpeg') }}" 
     alt="Logo Cookiee" 
     class="h-10 w-10 rounded-full object-cover" />
                <div>
                    <p class="text-lg font-semibold {{ $isAdmin ? 'text-white' : 'text-cream-soft' }}">Cookies Haven</p>
                    <p class="text-xs uppercase tracking-[0.3em] {{ $isAdmin ? 'text-slate-400' : 'text-caramel-brown/70' }}">Premium Cookies</p>
                </div>
            </a>

            <div class="hidden md:flex md:items-center md:gap-8">
                @if($isAdmin)
                    <a href="/admin/dashboard" class="text-sm font-medium {{ request()->is('admin/dashboard') ? 'text-white underline' : 'text-slate-300' }} transition hover:text-white">Dashboard</a>
                    <a href="{{ route('admin.products.index') }}" class="text-sm font-medium {{ request()->is('admin/products*') ? 'text-white underline' : 'text-slate-300' }} transition hover:text-white">Produk</a>
                    <a href="{{ route('admin.testimonials.index') }}" class="text-sm font-medium {{ request()->is('admin/testimonials*') ? 'text-white underline' : 'text-slate-300' }} transition hover:text-white">Testimoni</a>
                @else
                    <a href="/" class="text-sm font-medium text-cream-soft/80 transition hover:text-cream-soft">Home</a>
                    <a href="{{ request()->routeIs('home') ? '#produk' : route('home') . '#produk' }}" class="text-sm font-medium text-cream-soft/80 transition hover:text-cream-soft">Produk</a>
                    <a href="{{ request()->routeIs('home') ? '#cara-pesan' : route('home') . '#cara-pesan' }}" class="text-sm font-medium text-cream-soft/80 transition hover:text-cream-soft">Cara Pesan</a>
                    <a href="{{ request()->routeIs('home') ? '#cerita' : route('home') . '#cerita' }}" class="text-sm font-medium text-cream-soft/80 transition hover:text-cream-soft">Tentang</a>
                    <a href="{{ request()->routeIs('home') ? '#contact' : route('home') . '#contact' }}" class="text-sm font-medium text-cream-soft/80 transition hover:text-cream-soft">Kontak</a>
                @endif
            </div>

            <div class="hidden md:flex md:items-center md:gap-3">
                @if($isAdmin)
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white px-4 py-2 text-sm font-semibold text-slate-950 shadow-sm shadow-black/20 transition hover:bg-slate-100">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6A2.25 2.25 0 0 0 5.25 5.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18.75 12l-3-3m0 0l3 3m-3-3v6" />
                        </svg>
                        Logout
                    </button>
                </form>
                @else
                <a href="/cart" class="inline-flex items-center gap-2 rounded-full border border-caramel-brown/50 bg-choco-dark px-4 py-2 text-sm font-semibold text-cream-soft shadow-sm shadow-choco-dark/30 transition hover:bg-caramel-brown/90">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5 text-cream-soft">
                        <path fill="currentColor" d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2S15.9 22 17 22s2-.9 2-2-.9-2-2-2zM7.16 14.26l1.45-2.71h8.92a1 1 0 0 0 .94-.66l1.77-5a1 1 0 0 0-.95-1.34H5.21l-.94-2H1v2h2l3.6 7.59-1.35 2.44A1 1 0 0 0 5 16h14v-2H7.42a.25.25 0 0 1-.26-.24z"/>
                    </svg>
                    Cart
                    @if($cartCount > 0)
                        <span class="inline-flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-brand-cream px-2 text-[0.65rem] font-semibold text-brand-dark">{{ $cartCount }}</span>
                    @endif
                </a>
                @endif
            </div>

            <div class="-me-2 flex items-center gap-2 md:hidden">
                @if($isAdmin)
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="inline-flex items-center justify-center rounded-full border border-slate-700 bg-white p-2 text-slate-950 shadow-sm shadow-black/20 transition hover:bg-slate-100" title="Logout">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6A2.25 2.25 0 0 0 5.25 5.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18.75 12l-3-3m0 0l3 3m-3-3v6" />
                        </svg>
                    </button>
                </form>
                @else
                <div class="relative inline-block">
                    <a href="/cart" class="inline-flex items-center justify-center rounded-full border border-caramel-brown/50 bg-choco-dark p-2 text-cream-soft shadow-sm shadow-choco-dark/30 transition hover:bg-caramel-brown/90" aria-label="Buka keranjang belanja">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5 text-cream-soft">
                            <path fill="currentColor" d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2S15.9 22 17 22s2-.9 2-2-.9-2-2-2zM7.16 14.26l1.45-2.71h8.92a1 1 0 0 0 .94-.66l1.77-5a1 1 0 0 0-.95-1.34H5.21l-.94-2H1v2h2l3.6 7.59-1.35 2.44A1 1 0 0 0 5 16h14v-2H7.42a.25.25 0 0 1-.26-.24z"/>
                        </svg>
                    </a>
                    @if($cartCount > 0)
                        <span class="absolute -top-2 -right-2 inline-flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-brand-cream px-1.5 text-[0.65rem] font-semibold text-brand-dark">{{ $cartCount }}</span>
                    @endif
                </div>
                @endif
                <button @click="open = ! open" class="inline-flex items-center justify-center rounded-full border {{ $isAdmin ? 'border-slate-700 text-slate-200 hover:bg-slate-800/80 hover:text-white' : 'border-coffee-brown/50 text-golden-cream/80 hover:bg-coffee-brown/80 hover:text-golden-cream' }} p-2 transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden md:hidden">
        <div class="space-y-2 px-4 py-4 {{ $isAdmin ? 'bg-slate-950/95' : 'bg-choco-dark/95' }}">
            @if($isAdmin)
                <a href="/admin/dashboard" class="block rounded-2xl px-4 py-3 text-sm font-medium {{ request()->is('admin/dashboard') ? 'text-white underline' : 'text-slate-300' }} transition hover:bg-slate-800/80 hover:text-white">Dashboard</a>
                <a href="{{ route('admin.products.index') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium {{ request()->is('admin/products*') ? 'text-white underline' : 'text-slate-300' }} transition hover:bg-slate-800/80 hover:text-white">Produk</a>
                <a href="{{ route('admin.testimonials.index') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium {{ request()->is('admin/testimonials*') ? 'text-white underline' : 'text-slate-300' }} transition hover:bg-slate-800/80 hover:text-white">Testimoni</a>
            @else
                <a href="/" class="block rounded-2xl px-4 py-3 text-sm font-medium text-cream-soft/80 transition hover:bg-caramel-brown/80 hover:text-cream-soft">Home</a>
                <a href="{{ request()->routeIs('home') ? '#produk' : route('home') . '#produk' }}" class="block rounded-2xl px-4 py-3 text-sm font-medium text-cream-soft/80 transition hover:bg-caramel-brown/80 hover:text-cream-soft">Produk</a>
                <a href="{{ request()->routeIs('home') ? '#cara-pesan' : route('home') . '#cara-pesan' }}" class="block rounded-2xl px-4 py-3 text-sm font-medium text-cream-soft/80 transition hover:bg-caramel-brown/80 hover:text-cream-soft">Cara Pesan</a>
                <a href="{{ request()->routeIs('home') ? '#cerita' : route('home') . '#cerita' }}" class="block rounded-2xl px-4 py-3 text-sm font-medium text-cream-soft/80 transition hover:bg-caramel-brown/80 hover:text-cream-soft">Tentang</a>
                <a href="{{ request()->routeIs('home') ? '#contact' : route('home') . '#contact' }}" class="block rounded-2xl px-4 py-3 text-sm font-medium text-cream-soft/80 transition hover:bg-caramel-brown/80 hover:text-cream-soft">Kontak</a>
            @endif
        </div>
    </div>
</nav>
