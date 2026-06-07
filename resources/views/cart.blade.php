@extends('layouts.app')

@section('content')

<div class="max-w-4xl mx-auto px-6 py-10">
    <div class="rounded-[2rem] bg-golden-cream/95 p-8 shadow-lg">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-8">
            <div class="flex items-center gap-4">
                <a href="/" class="inline-flex items-center justify-center w-10 h-10 rounded-full border-2 border-coffee-brown text-coffee-brown transition hover:bg-coffee-brown hover:text-white hover:shadow-lg hover:shadow-coffee-brown/30" title="Kembali ke Toko">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <div>
                    <h1 class="text-3xl font-bold text-dark-cocoa">Keranjang Belanja</h1>
                    <p class="mt-2 text-sm text-coffee-brown/80">Periksa kembali pesanan Anda sebelum melanjutkan ke checkout.</p>
                </div>
            </div>
        </div>

        @if(empty($cart))
            <div class="rounded-[1.5rem] border border-golden-cream/40 bg-golden-cream/10 p-8 text-center">
                <p class="text-coffee-brown/80">Keranjang Anda kosong.</p>
            </div>
        @else
            <div class="space-y-6">
                @php $total = 0; @endphp
                @foreach($cart as $id => $item)
                    @php $subtotal = $item['price'] * $item['quantity']; $total += $subtotal; @endphp
                    <div class="flex items-center gap-6 p-6 rounded-2xl border border-golden-cream/40 bg-golden-cream/10">
                        <div class="w-20 h-20 rounded-xl overflow-hidden bg-golden-cream/20">
                            @if($item['image'])
                                <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                            @else
                                <img src="{{ asset('image/cookies.jpg') }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                            @endif
                        </div>
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-dark-cocoa">{{ $item['name'] }}</h3>
                            <div class="text-sm text-coffee-brown/80">
                                <p>Rp {{ number_format($item['price'], 0, ',', '.') }} x {{ $item['quantity'] }}</p>
                                @if(isset($item['original_price']) && $item['original_price'] > $item['price'])
                                    <p class="text-xs text-coffee-brown/60 line-through">Harga asli: Rp {{ number_format($item['original_price'], 0, ',', '.') }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-lg font-bold text-coffee-brown">Rp {{ number_format($subtotal, 0, ',', '.') }}</p>
                            <form method="POST" action="{{ route('cart.remove', $id) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-600 hover:text-red-800 font-semibold mt-1 transition">Hapus</button>
                            </form>
                        </div>
                    </div>
                @endforeach

                <div class="border-t-2 border-golden-cream/40 pt-6">
                    <div class="flex justify-between items-center text-xl font-bold">
                        <span>Total:</span>
                        <span class="text-coffee-brown">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="flex gap-4 pt-4">
                    <a href="{{ route('checkout') }}"   class="flex-1 inline-flex items-center justify-center gap-3 rounded-2xl px-6 py-4 font-semibold text-white transition duration-300 hover:scale-[1.02] shadow-lg"
   style="background: linear-gradient(135deg, #AB1509 100%);">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="h-5 w-5" fill="currentColor">
                            <path d="M380.9 97.1C339 55.1 285 32 229.4 32 102.4 32 0 134.3 0 261.5c0 46 12.1 90.9 35.1 129.9L0 480l91.6-30.3c36.8 20.1 78.4 30.7 120.6 30.7h.1c127.1 0 229.7-102.3 229.7-229.5 0-55.4-21.5-107.4-60.1-146.8zm-151.5 310.8h-.1c-37.9 0-74.8-10-106.8-28.9l-7.7-4.6-54.4 18 18.3-53.1-5-8.2c-22.4-36.7-34.2-78.9-34.2-121.7 0-108 88.3-196 197-196 52.6 0 102.1 20.5 139.3 57.8 37.1 37.2 57.7 86.3 57.7 138.5 0 108.2-88.3 196-197 196zm101.2-138.3c-5.6-2.8-33.3-16.4-38.5-18.2-5.1-1.8-8.8-2.8-12.5 2.8-3.8 5.6-14.8 18.2-18.2 21.9-3.4 3.8-6.8 4.3-12.4 1.5-33.5-16.7-55.4-29.9-77.7-67.6-5.9-10.2 5.9-9.5 17.1-31.6 1.9-3.8.9-7-0.5-9.8-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.4-12.4-9.6-3.2-.2-6.8-.2-10.4-.2-3.4 0-9 1.3-13.7 6.5-4.8 5.2-18.5 18.1-18.5 44.1s18.9 51.3 21.5 54.9c2.8 3.8 37.2 56.9 90 79.8 12.5 5.4 22.2 8.6 29.8 11 12.5 3.8 23.9 3.3 32.9 2 10-1.5 33.3-13.6 38-26.8 4.7-13.3 4.7-24.7 3.3-26.8-1.4-2.1-5-3.4-10.6-6.1z"></path>
                        </svg>
                        <span>Checkout via WhatsApp</span>
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>

@endsection