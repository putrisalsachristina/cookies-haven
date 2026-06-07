<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-cream-soft/95">
        <div class="min-h-screen bg-cream-soft/95 pt-16">
            @include('layouts.navigation')

            @if(session('success'))
                <div class="mx-auto mt-4 max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="rounded-3xl border border-cream-soft/10 bg-coffee-brown/90 px-6 py-4 text-sm text-cream-soft shadow-lg shadow-choco-dark/10">
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-cream-soft/95 shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
            @yield('content')
            </main>

            @unless(request()->routeIs('cart') || request()->routeIs('product.show') || request()->routeIs('products.index') || request()->routeIs('about'))
            <footer class="bg-brand-dark text-brand-cream/95 border-t border-brand-cream/15">
                <div class="max-w-7xl mx-auto px-6 py-12 lg:px-8">
                    <div class="grid gap-12 lg:grid-cols-[1.4fr_1fr_1fr]">
                        <div class="space-y-5">
                            <h2 class="text-2xl font-bold">Cookies Haven</h2>
                            <p class="max-w-md text-sm leading-7 text-brand-cream/80">Cookies Haven adalah bakery dengan pilihan cookies homemade, rasa yang enak, tampilan yang manis, dan kemasan simpel yang cocok untuk teman santai atau hadiah kecil.</p>
                            <div class="flex flex-wrap gap-3 text-xs uppercase tracking-[0.25em] text-brand-cream/70">
                                <span>Premium</span>
                                <span>Cozy</span>
                                <span>Handmade</span>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-sm font-semibold uppercase tracking-[0.25em] text-brand-cream/80">Navigasi</h3>
                            <ul class="mt-6 space-y-3 text-sm text-brand-cream/75">
                                <li><a href="/" class="transition hover:text-brand-cream">Beranda</a></li>
                                <li><a href="{{ request()->routeIs('home') ? '#produk' : route('home') . '#produk' }}" class="transition hover:text-brand-cream">Produk</a></li>
                                <li><a href="{{ request()->routeIs('home') ? '#cara-pesan' : route('home') . '#cara-pesan' }}" class="transition hover:text-brand-cream">Cara Pesan</a></li>
                                <li><a href="{{ request()->routeIs('home') ? '#cerita' : route('home') . '#cerita' }}" class="transition hover:text-brand-cream">Tentang</a></li>
                            </ul>
                        </div>

                        <div>
                            <h3 class="text-sm font-semibold uppercase tracking-[0.25em] text-brand-cream/80">Hubungi Kami</h3>
                            <ul class="mt-6 space-y-3 text-sm text-brand-cream/75">
                                <li>Email: <a href="mailto:info@cookiesartisan.com" class="transition hover:text-brand-cream">cookies_haven.id@gmail.com</a></li>
                                <li>Telepon: <a href="tel:+628123456789" class="transition hover:text-brand-cream">0882006043168</a></li>
                                <li>Instagram: <a href="https://instagram.com/cookies_haven.id" target="_blank" rel="noreferrer" class="transition hover:text-brand-cream">@cookies_haven.id</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="mt-12 border-t border-brand-cream/15 pt-6 text-sm text-brand-cream/60">
                        <p>© {{ date('Y') }} Cookies Haven. Semua hak cipta dilindungi.</p>
                    </div>
                </div>
            </footer>
            @endunless
        </div>

        <div id="quantity-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-choco-dark/80 px-4 py-6 backdrop-blur-sm">
            <div class="w-full max-w-md rounded-[2rem] bg-cream-soft p-6 shadow-2xl shadow-choco-dark/30 ring-1 ring-caramel-brown/30">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm uppercase tracking-[0.3em] text-caramel-brown/80">Jumlah Produk</p>
                        <h2 id="quantity-modal-title" class="mt-2 text-xl font-semibold text-choco-dark">Tambah ke Keranjang</h2>
                    </div>
                    <button type="button" id="quantity-modal-close" class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-cream-soft/70 text-caramel-brown/80 transition hover:bg-cream-soft/90">✕</button>
                </div>
                <p id="quantity-modal-subtitle" class="mt-4 text-sm text-caramel-brown/80">Berapa banyak produk yang ingin kamu tambahkan?</p>
                <label class="mt-6 block text-sm font-medium text-caramel-brown/80">Jumlah</label>
                <input id="quantity-modal-input" type="number" min="1" value="1" class="mt-2 w-full rounded-3xl border border-caramel-brown/40 bg-cream-soft/90 px-4 py-3 text-lg font-semibold text-choco-dark outline-none transition focus:border-caramel-brown focus:ring-2 focus:ring-cream-soft/40" />
                <div class="mt-6 flex gap-3">
                    <button id="quantity-modal-cancel" type="button" class="flex-1 rounded-3xl border border-caramel-brown/30 bg-cream-soft px-4 py-3 text-sm font-semibold text-caramel-brown/80 transition hover:bg-cream-soft/95">Batal</button>
                    <button id="quantity-modal-submit" type="button" class="flex-1 rounded-3xl bg-choco-dark px-4 py-3 text-sm font-semibold text-cream-soft transition hover:bg-choco-dark/80">Tambahkan</button>
                </div>
                <p id="quantity-modal-error" class="mt-4 text-sm text-caramel-brown hidden">Masukkan jumlah minimal 1.</p>
            </div>
        </div>
    </body>
</html>
