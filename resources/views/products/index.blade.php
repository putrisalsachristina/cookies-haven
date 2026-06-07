@extends('layouts.app')

@section('content')
<section class="relative py-20 overflow-hidden bg-white">
    <!-- Soft inventory background -->
    <div class="absolute inset-0 bg-white"></div>
    <div class="absolute top-0 right-0 w-96 h-96 rounded-full bg-white/80 blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 rounded-full bg-white/80 blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
        <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between mb-16">
            <div class="flex items-center gap-4">
                <button type="button" onclick="window.history.length > 1 ? history.back() : window.location.href='{{ route('home') }}'" class="inline-flex items-center justify-center w-12 h-12 rounded-full border-2 border-coffee-brown text-coffee-brown transition hover:bg-coffee-brown hover:text-white hover:shadow-lg hover:shadow-coffee-brown/30" title="Kembali ke halaman sebelumnya">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>
                <div>
                    <p class="text-sm uppercase tracking-[0.4em] text-coffee-brown font-bold">Koleksi Lengkap</p>
                    <h1 class="mt-4 text-4xl sm:text-5xl font-bold text-dark-cocoa leading-tight">Semua Produk <span class="text-gradient">Cookies</span></h1>
                </div>
            </div>
            <p class="max-w-lg text-base text-coffee-brown/80 leading-relaxed">
                Jelajahi semua koleksi cookies premium kami. Setiap produk dipilih dengan cermat untuk memberikan pengalaman terbaik.
            </p>
        </div>

        <div class="grid gap-6 grid-cols-2 lg:grid-cols-4 justify-center">
            @forelse($products as $product)
            <article class="group card-surface">
                <a href="{{ route('product.show', $product) }}" class="absolute inset-0 z-20 rounded-[2.5rem]" aria-label="Lihat detail {{ $product->name }}"></a>
                <div class="relative z-10 overflow-hidden aspect-square bg-gradient-to-br from-golden-cream/95 to-golden-cream/80">
                    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-transparent to-black/5"></div>
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="h-full w-full object-cover transition-all duration-700 group-hover:scale-105 group-hover:rotate-1 filter group-hover:brightness-105 group-hover:contrast-105" style="background:linear-gradient(135deg,#fff7d3 60%,#fff7d3 100%);">
                    @else
                        <img src="{{ asset('image/cookies.jpg') }}" alt="{{ $product->name }}" class="h-full w-full object-cover transition-all duration-700 group-hover:scale-105 group-hover:rotate-1 filter group-hover:brightness-105 group-hover:contrast-105" style="background:linear-gradient(135deg,#fff7d3 60%,#fff7d3 100%);">
                    @endif
                    @if($product->is_best_seller)
                    <div class="absolute left-4 top-4 rounded-full bg-gradient-to-r from-coffee-brown via-golden-cream to-dark-cocoa px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-white shadow-xl shadow-coffee-brown/25 border-2 border-golden-cream/40">
                        Best Seller
                    </div>
                    @endif
                </div>
                <div class="card-panel">
                    <div class="flex-grow">
                        <h3 class="text-base sm:text-xl font-bold text-dark-cocoa group-hover:text-coffee-brown transition duration-300 line-clamp-2">{{ $product->name }}</h3>
                    </div>
                    <div class="pt-1 border-t-2 border-golden-cream/40">
                        <div class="flex items-center justify-between gap-2">
                            @if($product->has_discount)
                                <div>
                                    <p class="text-xl sm:text-2xl font-bold whitespace-nowrap bg-gradient-to-r from-brand-dark to-brand-dark bg-clip-text text-transparent">Rp {{ number_format($product->discounted_price, 0, ',', '.') }}</p>
                                    <p class="text-xs sm:text-sm whitespace-nowrap text-coffee-brown line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                </div>
                                <span class="rounded-full bg-coffee-brown/10 px-2 py-1 text-[10px] sm:text-xs font-semibold text-coffee-brown">-{{ $product->discount_percentage }}%</span>
                            @else
                                <p class="text-xl sm:text-2xl font-bold whitespace-nowrap bg-gradient-to-r from-coffee-brown to-dark-cocoa bg-clip-text text-transparent">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </article>
            @empty
            <div class="col-span-full text-center py-12">
                <p class="text-lg text-coffee-brown/70">Belum ada produk tersedia saat ini.</p>
            </div>
            @endforelse
        </div>

        <!-- Bottom home button removed per request -->
    </div>
</section>
@endsection