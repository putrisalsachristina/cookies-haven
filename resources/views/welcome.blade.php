<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ __('Welcome') }} - {{ config('app.name', 'Cookies Artisan') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-cream-soft text-choco-dark antialiased">
        <div class="relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-brand-dark/40 via-brand-dark/20 to-brand-cream/95 opacity-95"></div>
            <div class="absolute left-10 top-20 h-56 w-56 rounded-full bg-brand-dark/15 blur-3xl"></div>
            <div class="relative z-10 min-h-screen">
                <header class="mx-auto flex max-w-7xl items-center justify-between px-6 py-6 lg:px-8">
                    <div class="text-lg font-semibold tracking-tight text-choco-dark">Cookies Artisan</div>
                    <nav class="flex items-center gap-3 text-sm font-medium text-choco-dark/80">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="rounded-full border border-caramel-brown/30 bg-caramel-brown/10 px-4 py-2 text-choco-dark transition hover:bg-caramel-brown/15">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="rounded-full border border-caramel-brown/30 bg-caramel-brown/10 px-4 py-2 text-choco-dark transition hover:bg-caramel-brown/15">Log in</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="rounded-full border border-caramel-brown/30 bg-cream-soft/80 px-4 py-2 text-choco-dark transition hover:bg-caramel-brown/10">Register</a>
                                @endif
                            @endauth
                        @endif
                    </nav>
                </header>

                <main class="mx-auto max-w-6xl px-6 py-24 lg:px-8">
                    <div class="grid gap-12 lg:grid-cols-[1.05fr_0.95fr] items-center">
                        <section class="space-y-8 rounded-[2rem] border border-caramel-brown/30 bg-cream-soft/90 p-10 shadow-2xl shadow-choco-dark/10 backdrop-blur-xl">
                            <p class="text-sm uppercase tracking-[0.35em] text-choco-dark/60">Selamat datang</p>
                            <h1 class="text-5xl font-black tracking-tight text-brand-cream sm:text-6xl">Rasakan cookies artisan yang premium dan cozy.</h1>
                            <p class="max-w-2xl text-lg leading-8 text-brand-cream text-soft-shadow">Cookies berkualitas premium dengan sentuhan hangat, nuansa bakery modern, dan tampilan yang lembut di mata. Ideal untuk hadiah dan acara spesial.</p>
                            <div class="flex flex-wrap gap-4 pt-4">
                                <a href="{{ url('/') }}" class="btn-cta">
                                    <span>Lihat Koleksi</span>
                                    <span class="transition group-hover:translate-x-1">→</span>
                                </a>
                                <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-full border border-golden-cream/30 bg-transparent px-6 py-3 text-sm font-semibold text-golden-cream transition hover:bg-golden-cream/10">Masuk</a>
                            </div>
                        </section>

                        <section class="grid gap-6 rounded-[2rem] border border-caramel-brown/20 bg-cream-soft/80 p-8 shadow-2xl shadow-choco-dark/10">
                            <div class="rounded-[1.75rem] bg-gradient-to-br from-cream-soft to-caramel-brown/20 p-6 text-choco-dark">
                                <p class="text-xs uppercase tracking-[0.35em] text-caramel-brown/80">Highlight</p>
                                <h2 class="mt-4 text-3xl font-semibold">Premium, cozy, modern</h2>
                                <p class="mt-3 text-sm leading-7 text-choco-dark/75">Koleksi cookies dengan bahan pilihan dan kemasan yang rapi.</p>
                            </div>
                            <div class="space-y-4 rounded-[1.75rem] border border-caramel-brown/20 bg-cream-soft/80 p-6">
                                <div class="flex items-center justify-between text-sm font-medium text-choco-dark/80">
                                    <span>Desain kemasan profesional</span>
                                    <span class="text-caramel-brown">Terpadu</span>
                                </div>
                                <div class="flex items-center justify-between text-sm font-medium text-choco-dark/80">
                                    <span>Warna tetap konsisten</span>
                                    <span class="text-caramel-brown">Terjaga</span>
                                </div>
                                <div class="flex items-center justify-between text-sm font-medium text-choco-dark/80">
                                    <span>Sentuhan premium</span>
                                    <span class="text-caramel-brown">Mewah</span>
                                </div>
                            </div>
                        </section>
                    </div>
                </main>
            </div>
        </div>
    </body>
</html>
