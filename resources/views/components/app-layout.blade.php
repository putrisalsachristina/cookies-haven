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
    @php $isAdmin = request()->is('admin/*'); @endphp
    <body class="font-sans antialiased scroll-smooth {{ $isAdmin ? 'bg-slate-950 text-white' : 'bg-golden-cream/10' }}">
        <div class="min-h-screen {{ $isAdmin ? 'bg-slate-950/95' : 'bg-golden-cream/10' }} pt-16">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="{{ $isAdmin ? 'bg-slate-900/95 shadow border-b border-white/10' : 'bg-golden-cream/95 shadow' }}">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        <div id="quantity-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-dark-cocoa/80 px-4 py-6 backdrop-blur-sm">
            <div class="w-full max-w-md rounded-[2rem] bg-golden-cream/95 p-6 shadow-2xl shadow-dark-cocoa/20 ring-1 ring-golden-cream/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm uppercase tracking-[0.3em] text-coffee-brown/80">Jumlah Produk</p>
                        <h2 id="quantity-modal-title" class="mt-2 text-xl font-semibold text-dark-cocoa">Tambah ke Keranjang</h2>
                    </div>
                    <button type="button" id="quantity-modal-close" class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-golden-cream/10 text-coffee-brown/80 transition hover:bg-golden-cream/20">✕</button>
                </div>
                <p id="quantity-modal-subtitle" class="mt-4 text-sm text-coffee-brown/80">Berapa banyak produk yang ingin kamu tambahkan?</p>
                <label class="mt-6 block text-sm font-medium text-coffee-brown/80">Jumlah</label>
                <input id="quantity-modal-input" type="number" min="1" value="1" class="mt-2 w-full rounded-3xl border border-golden-cream/40 bg-golden-cream/10 px-4 py-3 text-lg font-semibold text-dark-cocoa outline-none transition focus:border-coffee-brown focus:ring-2 focus:ring-golden-cream/40" />
                <div class="mt-6 flex gap-3">
                    <button id="quantity-modal-cancel" type="button" class="flex-1 rounded-3xl border border-golden-cream/30 bg-golden-cream/95 px-4 py-3 text-sm font-semibold text-coffee-brown/80 transition hover:bg-golden-cream/10">Batal</button>
                    <button id="quantity-modal-submit" type="button" class="flex-1 rounded-3xl bg-dark-cocoa px-4 py-3 text-sm font-semibold text-white transition hover:bg-dark-cocoa/80">Tambahkan</button>
                </div>
                <p id="quantity-modal-error" class="mt-4 text-sm text-coffee-brown hidden">Masukkan jumlah minimal 1.</p>
            </div>
        </div>

        @vite('resources/js/quantity-modal.js')
    </body>
</html>
