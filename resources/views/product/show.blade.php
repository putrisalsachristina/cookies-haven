@extends('layouts.app')

@section('content')
<section class="bg-golden-cream/10 py-16">
    <div class="max-w-6xl mx-auto px-6 lg:px-8">
        <div class="mb-10 flex items-center gap-4">
            <a href="/" class="inline-flex items-center justify-center w-12 h-12 rounded-full border-2 border-coffee-brown text-coffee-brown transition hover:bg-coffee-brown hover:text-white hover:shadow-lg hover:shadow-coffee-brown/30" title="Kembali ke Toko">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <h1 class="text-4xl font-semibold text-dark-cocoa">{{ $product->name }}</h1>
        </div>
        <div class="grid gap-10 lg:grid-cols-[1.1fr_0.9fr] items-start">
            <div class="rounded-[2rem] bg-golden-cream/95 p-8 shadow-xl">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full rounded-[1.75rem] object-cover shadow-lg" />
                @else
                    <img src="{{ asset('cookies.svg') }}" alt="{{ $product->name }}" class="w-full rounded-[1.75rem] object-cover shadow-lg" />
                @endif
            </div>

            <div class="space-y-6">
                <div class="space-y-3 rounded-[2rem] border border-golden-cream/40 bg-golden-cream/95 p-8 shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="text-sm uppercase tracking-[0.3em] text-coffee-brown">Detail Produk</p>
                            <p class="mt-3 text-xl font-semibold text-dark-cocoa">{{ $product->name }}</p>
                        </div>
                        @if($product->is_best_seller)
                        <span class="rounded-full bg-coffee-brown px-4 py-2 text-sm font-semibold text-white shadow shadow-coffee-brown/25">
                            Best Seller
                        </span>
                        @endif
                    </div>

                    <div class="space-y-4">
                        @if($product->has_discount)
                            <div class="flex items-center gap-3">
                                <span class="text-3xl font-semibold text-brand-dark">Rp {{ number_format($product->discounted_price, 0, ',', '.') }}</span>
                                <span class="rounded-full bg-coffee-brown/10 px-3 py-1 text-sm font-semibold text-coffee-brown">-{{ $product->discount_percentage }}%</span>
                            </div>
                            <p class="text-sm text-coffee-brown/70 line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        @else
                            <p class="text-3xl font-semibold text-coffee-brown">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        @endif
                        <p class="text-sm text-coffee-brown/80">Stok: {{ $product->stock }} unit</p>
                        <p class="text-coffee-brown/80 leading-7">{{ $product->description ?? 'Deskripsi produk belum tersedia. Hubungi admin untuk informasi lebih lanjut.' }}</p>
                    </div>
                </div>

                <div class="rounded-[2rem] border border-golden-cream/40 bg-golden-cream/95 p-8 shadow-sm">
                    <p class="text-sm uppercase tracking-[0.28em] text-coffee-brown/80">Pesan Sekarang</p>
                    <p class="mt-3 text-coffee-brown/80">Tambahkan produk ini ke keranjang atau pesan langsung via WhatsApp.</p>

                    <div class="mt-6">
                        <div class="flex items-center gap-3">
                            <!-- Message / inquiry via WhatsApp (left-most) -->
                            <a href="https://wa.me/62882006043168?text={{ urlencode('Halo, saya mau tanya tentang: ' . $product->name) }}" target="_blank" rel="noreferrer" aria-label="Pesan via WhatsApp" class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-coffee-brown text-cream-soft shadow transition hover:bg-coffee-brown/90">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 448 512" fill="currentColor" aria-hidden="true">
                                    <path d="M380.9 97.1C339 55.1 285 32 229.4 32 102.4 32 0 134.3 0 261.5c0 46 12.1 90.9 35.1 129.9L0 480l91.6-30.3c36.8 20.1 78.4 30.7 120.6 30.7h.1c127.1 0 229.7-102.3 229.7-229.5 0-55.4-21.5-107.4-60.1-146.8zM229.4 426.4h-.1c-37.9 0-74.8-10-106.8-28.9l-7.7-4.6-54.4 18 18.3-53.1-5-8.2c-22.4-36.7-34.2-78.9-34.2-121.7 0-108 88.3-196 197-196 52.6 0 102.1 20.5 139.3 57.8 37.1 37.2 57.7 86.3 57.7 138.5 0 108.2-88.3 196-197 196zm101.2-138.3c-5.6-2.8-33.3-16.4-38.5-18.2-5.1-1.8-8.8-2.8-12.5 2.8-3.8 5.6-14.8 18.2-18.2 21.9-3.4 3.8-6.8 4.3-12.4 1.5-33.5-16.7-55.4-29.9-77.7-67.6-5.9-10.2 5.9-9.5 17.1-31.6 1.9-3.8.9-7-.5-9.8-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.4-12.4-9.6-3.2-.2-6.8-.2-10.4-.2-3.4 0-9 1.3-13.7 6.5-4.8 5.2-18.5 18.1-18.5 44.1s18.9 51.3 21.5 54.9c2.8 3.8 37.2 56.9 90 79.8 12.5 5.4 22.2 8.6 29.8 11 12.5 3.8 23.9 3.3 32.9 2 10-1.5 33.3-13.6 38-26.8 4.7-13.3 4.7-24.7 3.3-26.8-.1-2.1-5-3.4-10.6-6.1z"/>
                                </svg>
                            </a>

                            <!-- Add to cart: icon-only (middle) -->
                            <form method="POST" action="{{ route('cart.add', $product) }}" class="quantity-prompt" data-product-name="{{ $product->name }}">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" aria-label="Tambah ke keranjang" class="inline-flex h-12 w-12 items-center justify-center rounded-full border border-coffee-brown bg-cream-soft text-coffee-brown shadow transition hover:bg-cream-soft/95">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="7" cy="20" r="1.5" fill="currentColor" />
                                        <circle cx="17" cy="20" r="1.5" fill="currentColor" />
                                        <path d="M2 2h3.5l1.72 9.47A2 2 0 0 0 9.18 14h8.09a2 2 0 0 0 1.97-1.61L22 6H6" />
                                        <path d="M6 6l-.5-3" />
                                    </svg>
                                </button>
                            </form>

                            <!-- Buy Now: prominent button (right-most) -->
                            <form method="POST" action="{{ route('cart.add', $product) }}" class="ml-auto quantity-prompt" data-product-name="{{ $product->name }}" data-buy-now="true">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                <input type="hidden" name="buy_now" value="1">
                                <button type="submit" class="inline-flex min-w-[160px] items-center justify-center rounded-full bg-coffee-brown px-6 py-3.5 text-sm font-semibold text-white shadow-lg transition hover:bg-coffee-brown/80">
                                    Beli Sekarang
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection