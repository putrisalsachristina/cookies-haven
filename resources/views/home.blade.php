@extends('layouts.app')

@section('content')
<section id="home" class="relative overflow-hidden py-24 bg-brand-cream">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 flex flex-col-reverse md:flex-row items-center gap-12 relative z-10">
        <!-- Left: Text --> 
        <div class="flex-1 flex flex-col items-start justify-center space-y-7">
            <span class="inline-flex items-center gap-2 rounded-full border border-brand-dark/10 bg-brand-dark/95 px-5 py-2.5 text-sm font-semibold text-brand-cream/95 shadow-sm">
                <span class="inline-block">🍪</span>
                <span>Premium cookies untuk suasana hangat nan manis</span>
            </span>
            <h1 class="text-5xl sm:text-6xl lg:text-7xl font-bold tracking-tight leading-tight text-brand-dark drop-shadow-md">
                Cookies Haven<br>
                <span class="text-gradient-animated">Renyah, Soft, dan Bikin Nagih</span>
            </h1>
            <p class="max-w-xl text-lg leading-8 text-brand-dark/80">
                Rasakan cookies premium dengan kesan hangat, nuansa bakery modern, dan kemasan yang ramah dipandang. Setiap detail dirancang supaya tampak manis tanpa berlebihan.
            </p>
           <a href="#produk" class="mt-2 inline-flex items-center gap-2 px-7 py-3 text-lg font-semibold rounded-full bg-[#AB1509] text-white shadow-lg">
                <span>Lihat Koleksi</span>
                <span>→</span>
            </a>
        </div>
        <!-- Right: Hero Image -->
        <div class="flex-1 flex items-center justify-center">
            <div class="relative w-full max-w-md aspect-square rounded-[2rem] overflow-hidden shadow-2xl border-4 border-brand-cream/60 bg-white">
                <img src="{{ asset('image/pict.png') }}" alt="Cookies hero" class="w-full h-full object-cover rounded-[2rem]" />
                <!-- Decorative overlay dihapus agar gambar tidak tertutup -->
            </div>
        </div>
    </div>
</section>

<section id="produk" class="relative py-16 md:py-20 overflow-hidden bg-white">
    <!-- Soft inventory background, bg-white diganti bg-transparent agar tidak menutupi teks -->
    <div class="absolute inset-0 bg-transparent"></div>
    <div class="absolute top-0 right-0 w-96 h-96 rounded-full bg-brand-cream/60 blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 rounded-full bg-brand-cream/60 blur-3xl pointer-events-none"></div>

    <div class="relative max-w-7xl mx-auto px-6 lg:px-8 z-10">
        <!-- id 'cerita' dipindah ke bawah testimoni -->
        <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between mb-16">
            <div>
                <p class="text-sm uppercase tracking-[0.4em] text-brand-dark font-bold">Koleksi Eksklusif</p>
                <h2 class="mt-4 text-4xl sm:text-5xl font-bold text-brand-dark leading-tight"><span>Cookies Favorit</span> <span>Pelanggan</span></h2>
            </div>
            <p class="max-w-lg text-base text-brand-dark leading-relaxed">
                Setiap produk dipilih dengan cermat. Lihat detail lengkap dan pesan langsung via WhatsApp untuk pengalaman belanja yang seamless.
            </p>
        </div>

        <div class="grid gap-6 grid-cols-2 lg:grid-cols-4 justify-center">
            @forelse($products->take(8) as $product)
            <article class="group card-surface w-full {{ $loop->index >= 4 ? 'hidden sm:block' : '' }}">
                <a href="{{ route('product.show', $product) }}" class="absolute inset-0 z-20 rounded-[2.5rem]" aria-label="Lihat detail {{ $product->name }}"></a>
                <div class="relative z-10 overflow-hidden aspect-square bg-gradient-to-br from-golden-cream/95 to-golden-cream/80">
                    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-transparent to-black/5"></div>
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="h-full w-full object-cover filter">
                    @else
                        <img src="{{ asset('image/pict.png') }}" alt="{{ $product->name }}" class="h-full w-full object-cover filter">
                    @endif
                    @if($product->is_best_seller)
                    <div class="absolute left-4 top-4 rounded-full bg-gradient-to-r from-coffee-brown via-golden-cream to-dark-cocoa px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-white shadow-xl shadow-coffee-brown/25 border-2 border-golden-cream/40">
                        Best Seller
                    </div>
                    @endif
                </div>
                <div class="card-panel space-y-1">
                    <h3 class="text-base sm:text-xl font-bold text-dark-cocoa line-clamp-2">{{ $product->name }}</h3>
                    <div class="pt-0 border-t-2 border-golden-cream/40">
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
                <div class="col-span-2 lg:col-span-4 rounded-[2rem] border border-golden-cream/40 bg-golden-cream/10 p-10 text-center text-dark-cocoa shadow-xl shadow-dark-cocoa/10">
                    Produk belum tersedia saat ini.
                </div>
            @endforelse
        </div>


        @if($products->count() > 8)
        <div class="mt-10 text-center">
            <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center gap-3 rounded-full bg-coffee-brown px-8 py-4 text-base font-semibold text-white shadow-2xl shadow-coffee-brown/25">
                <span>Lihat semua produk</span>
                <span class="text-xl">→</span>
            </a>
        </div>
        @endif
    </div>
</section>

<section id="cara-pesan" class="relative py-20 overflow-hidden bg-white/95 text-dark-cocoa">
    <div class="absolute inset-0 bg-gradient-to-br from-white/80 via-white/60 to-coffee-brown/10 opacity-90"></div>
    <div class="absolute top-0 left-1/2 h-96 w-96 -translate-x-1/2 rounded-full bg-coffee-brown/15 blur-3xl"></div>
    <div class="absolute bottom-0 right-0 h-80 w-80 rounded-full bg-golden-cream/20 blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-6 lg:px-8 z-10">
        <div class="text-center mb-12">
            <p class="text-sm uppercase tracking-[0.4em] text-coffee-brown font-bold">Cara Pesan</p>
            <h2 class="mt-4 text-4xl sm:text-5xl font-bold text-dark-cocoa">Pesan Cookies dengan Mudah</h2>
            <p class="mx-auto mt-4 max-w-2xl text-base text-coffee-brown/80">Ikuti langkah berikut untuk memesan, konfirmasi, dan menerima cookies favoritmu.</p>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-[2rem] border border-golden-cream/60 bg-white/90 p-8 shadow-xl shadow-dark-cocoa/10">
                <h3 class="text-xl font-semibold text-dark-cocoa">1. Pilih Produk</h3>
                <p class="mt-4 text-sm leading-7 text-coffee-brown/80">Lihat koleksi cookies kami dan pilih varian yang kamu suka. Klik produk untuk melihat detail atau langsung pilih tombol pesan.</p>
            </div>
            <div class="rounded-[2rem] border border-golden-cream/60 bg-white/90 p-8 shadow-xl shadow-dark-cocoa/10">
                <h3 class="text-xl font-semibold text-dark-cocoa">2. Hubungi Admin</h3>
                <p class="mt-4 text-sm leading-7 text-coffee-brown/80">Gunakan tombol WhatsApp untuk mengirim pesanan. Sampaikan jumlah, varian, dan kebutuhan khusus seperti kemasan atau tanggal pengiriman.</p>
            </div>
            <div class="rounded-[2rem] border border-golden-cream/60 bg-white/90 p-8 shadow-xl shadow-dark-cocoa/10">
                <h3 class="text-xl font-semibold text-dark-cocoa">3. Konfirmasi Pesanan</h3>
                <p class="mt-4 text-sm leading-7 text-coffee-brown/80">Admin akan mengonfirmasi stok dan total biaya. Setelah itu, kamu bisa melanjutkan pembayaran dan menunggu pengiriman.</p>
            </div>
            <div class="rounded-[2rem] border border-golden-cream/60 bg-white/90 p-8 shadow-xl shadow-dark-cocoa/10">
                <h3 class="text-xl font-semibold text-dark-cocoa">4. Terima & Nikmati</h3>
                <p class="mt-4 text-sm leading-7 text-coffee-brown/80">Pesanan dikirim atau bisa diambil sesuai kesepakatan. Nikmati cookies segar dengan rasa terbaik dari Cookies Haven.</p>
            </div>
        </div>

        <div class="mt-16">
            <div class="text-center mb-10">
                <p class="text-sm uppercase tracking-[0.4em] text-coffee-brown font-bold">Informasi Produk</p>
                <h3 class="mt-4 text-3xl font-bold text-dark-cocoa">Masa Simpan & Penyimpanan</h3>
                <p class="mx-auto mt-4 max-w-2xl text-base text-coffee-brown/80">Pastikan cookies tetap renyah dan enak dengan cara simpan yang tepat.</p>
            </div>

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-[2rem] border border-golden-cream/60 bg-white/90 p-8 shadow-xl shadow-dark-cocoa/10">
                    <h4 class="text-lg font-semibold text-dark-cocoa">Tahan Berapa Hari</h4>
                    <p class="mt-4 text-sm leading-7 text-coffee-brown/80">Cookies tetap lezat dalam:</p>
                    <ul class="mt-4 space-y-3 text-sm text-coffee-brown/80">
                        <li>• Kulkas: 5–7 hari</li>
                        <li>• Suhu ruang: 1–2 hari</li>
                    </ul>
                </div>
                <div class="rounded-[2rem] border border-golden-cream/60 bg-white/90 p-8 shadow-xl shadow-dark-cocoa/10">
                    <h4 class="text-lg font-semibold text-dark-cocoa">Tips Penyimpanan</h4>
                    <p class="mt-4 text-sm leading-7 text-coffee-brown/80">Simpan cookies di wadah kedap udara. Hindari area panas dan lembap agar tekstur tetap renyah.</p>
                </div>
                <div class="rounded-[2rem] border border-golden-cream/60 bg-white/90 p-8 shadow-xl shadow-dark-cocoa/10">
                    <h4 class="text-lg font-semibold text-dark-cocoa">Expired Produk</h4>
                    <p class="mt-4 text-sm leading-7 text-coffee-brown/80">Produk mulai kehilangan kerenyahan dan rasa setelah melewati masa simpan di atas. Sebaiknya nikmati sebelum waktu tersebut habis.</p>
                </div>
                <div class="rounded-[2rem] border border-golden-cream/60 bg-white/90 p-8 shadow-xl shadow-dark-cocoa/10">
                    <h4 class="text-lg font-semibold text-dark-cocoa">Suhu Ideal</h4>
                    <p class="mt-4 text-sm leading-7 text-coffee-brown/80">Gunakan suhu kulkas 4–6°C untuk simpan lebih lama. Suhu ruang aman jika disimpan singkat, di bawah 24°C.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="testimonials" class="relative py-20 overflow-hidden bg-white/95 text-dark-cocoa">
    <div class="absolute inset-0 bg-gradient-to-br from-white/80 via-white/60 to-coffee-brown/10 opacity-90"></div>
    <div class="absolute top-0 left-1/2 h-96 w-96 -translate-x-1/2 rounded-full bg-coffee-brown/15 blur-3xl"></div>
    <div class="absolute bottom-0 right-0 h-80 w-80 rounded-full bg-golden-cream/20 blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-6 lg:px-8 z-10">
        <div class="text-center mb-12">
            <p class="text-sm uppercase tracking-[0.4em] text-coffee-brown font-bold">Testimonials</p>
            <h2 class="mt-4 text-4xl sm:text-5xl font-bold text-dark-cocoa"><span>Apa kata pelanggan kami</span></h2>
            <p class="mx-auto mt-4 max-w-2xl text-base text-coffee-brown/80">Dengarkan pengalaman nyata pelanggan yang sudah mencoba cookies kami. Kepercayaan mereka adalah bukti kualitas dan rasa yang kami jaga.</p>
        </div>

        <div class="relative mt-8 flex items-center gap-4">
            <!-- Left arrow button -->
            <button id="testimonial-scroll-left" class="flex-shrink-0 h-12 w-12 rounded-full border border-golden-cream/30 bg-golden-cream/80 backdrop-blur-sm shadow-lg shadow-dark-cocoa/10 text-coffee-brown/80 flex items-center justify-center z-60" type="button" title="Scroll testimonial ke kiri">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </button>

            <!-- Marquee viewport - overflow hidden -->
            <div class="relative flex-1 overflow-hidden rounded-[1.5rem] bg-white cursor-grab active:cursor-grabbing" style="touch-action: pan-x;">
                <!-- Gradient fade overlays -->
                <div class="absolute inset-y-0 left-0 w-20 bg-gradient-to-r from-white to-transparent z-20 pointer-events-none"></div>
                <div class="absolute inset-y-0 right-0 w-20 bg-gradient-to-l from-white to-transparent z-20 pointer-events-none"></div>

                <!-- Scrollable track - no scrollbar, fit content -->
                <div id="testimonial-track" class="hide-scrollbar inline-flex w-max gap-6 pb-4 pt-4 px-2" data-original-count="{{ $testimonials->count() }}">
                    @forelse($testimonials as $testimonial)
                        <div class="testimonial-item flex-shrink-0 w-auto">
                            @include('testimonials.card', ['testimonial' => $testimonial])
                        </div>
                    @empty
                        <div class="flex-shrink-0 min-w-[380px] rounded-[2rem] border border-golden-cream/30 bg-golden-cream/10 p-10 text-center text-dark-cocoa shadow-xl shadow-dark-cocoa/20">
                            Belum ada testimonial saat ini.
                        </div>
                    @endforelse

                    <!-- Duplicate for seamless looping (1x only) -->
                    @if($testimonials->count() > 0)
                        @foreach($testimonials as $testimonial)
                            <div class="testimonial-item flex-shrink-0 w-auto testimonial-duplicate">
                                @include('testimonials.card', ['testimonial' => $testimonial])
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

            <!-- Right arrow button -->
            <button id="testimonial-scroll-right" class="flex-shrink-0 h-12 w-12 rounded-full border border-golden-cream/30 bg-golden-cream/80 backdrop-blur-sm shadow-lg shadow-dark-cocoa/10 text-coffee-brown/80 flex items-center justify-center z-60" type="button" title="Scroll testimonial ke kanan">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </button>
        </div>

        <div class="mt-4 text-center text-sm text-coffee-brown/60">
            <p>Geser untuk melihat lebih banyak testimoni dari pelanggan setia kami</p>
        </div>
    </div>
</section>


    <!-- Background -->
    <section id="cerita" class="relative py-16 overflow-hidden bg-brand-cream">
        <div class="absolute top-0 left-0 w-96 h-96 rounded-full bg-golden-cream/25 opacity-10 blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 rounded-full bg-coffee-brown/10 opacity-10 blur-3xl"></div>

        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
            <div class="text-center mb-12">
                <p class="text-sm uppercase tracking-[0.4em] text-coffee-brown font-bold">About Us</p>
            <h2 class="mt-4 text-4xl sm:text-5xl font-bold text-dark-cocoa leading-tight">Perjalanan <span>Cookies Haven</span></h2>
        </div>
        <div class="grid gap-12 lg:grid-cols-2 items-center bg-white rounded-3xl shadow-xl p-8">
            <!-- Foto Kiri -->
            <div class="relative flex justify-center">
                <div class="absolute inset-0 rounded-[2.5rem] bg-gradient-to-br from-golden-cream/30 to-coffee-brown/20 blur-2xl"></div>
                <img src="{{ asset('image/pict.png') }}" alt="Cookie Shop Story" class="relative rounded-[2.5rem] shadow-2xl shadow-dark-cocoa/20 border-4 border-golden-cream/40 w-full max-w-md object-cover" />
            </div>
            <!-- Deskripsi Kanan -->
            <div class="space-y-8 pl-0 lg:pl-8">
                <div class="space-y-5 text-lg leading-8 text-coffee-brown/80">
                    <p>Cookies Haven lahir dari passion untuk menghadirkan cookies berkualitas dengan rasa yang hangat dan menyenangkan di setiap momen. Kami percaya bahwa setiap gigitan bukan hanya tentang rasa, tetapi juga tentang menciptakan kenangan manis yang dapat dinikmati bersama.</p>
                    <p>Setiap cookies dibuat dengan perhatian pada kualitas, mulai dari pemilihan bahan terbaik hingga detail penyajian yang menarik. Dengan konsep modern dan cozy, Cookies Haven hadir untuk memberikan pengalaman yang nyaman bagi setiap pecinta cookies.</p>
                    <p>Berawal dari ide sederhana hingga berkembang menjadi cookies haven yang penuh kehangatan, komitmen kami tetap sama: menghadirkan produk berkualitas dengan pengalaman yang manis dan berkesan.</p>
                </div>
                
                <div class="mt-8">
                    <a href="{{ route('about') }}" class="inline-flex items-center justify-center rounded-full bg-dark-cocoa px-6 py-3 text-sm font-semibold text-white shadow-lg">Lihat Semua</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="contact" class="relative py-20 overflow-hidden bg-white">
    <div class="absolute inset-0 bg-white"></div>
    <div class="absolute -top-40 left-1/4 w-96 h-96 rounded-full bg-white/80 blur-3xl"></div>
    <div class="absolute -bottom-40 right-1/4 w-96 h-96 rounded-full bg-white/80 opacity-80 blur-3xl"></div>
    
    <div class="max-w-6xl mx-auto px-6 lg:px-8 relative z-10">
        <div class="grid gap-12 lg:grid-cols-2 items-center rounded-[3rem] bg-gradient-to-br from-golden-cream/90 to-golden-cream/70 p-8 md:p-12 shadow-2xl border-2 border-golden-cream/40 backdrop-blur-sm">
            <div class="space-y-6">
                <div>
                    <p class="text-sm uppercase tracking-[0.4em] text-coffee-brown font-bold">Butuh Info Cepat?</p>
                    <h2 class="mt-4 text-4xl font-bold text-dark-cocoa leading-tight">Tanya langsung tanpa ribet</h2>
                </div>
                <p class="text-lg leading-8 text-coffee-brown/80">Tanya admin via WhatsApp untuk cek stok, minta rekomendasi, atau konfirmasi detail produk. Kalau sudah siap pesan, pilih produk di halaman produk.</p>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="accent-panel">
    <div class="flex items-start gap-3">
        <svg xmlns="http://www.w3.org/2000/svg" 
             viewBox="0 0 24 24" 
             fill="currentColor" 
             class="w-8 h-8 text-dark-cocoa">
            <path d="M6.62 10.79a15.466 15.466 0 006.59 6.59l2.2-2.2a1 1 0 011.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 011 1V20a1 1 0 01-1 1C10.85 21 3 13.15 3 3a1 1 0 011-1h3.5a1 1 0 011 1c0 1.25.2 2.46.57 3.58a1 1 0 01-.25 1.01l-2.2 2.2z"/>
        </svg>
    </div>

    <p class="font-bold text-dark-cocoa">Telepon</p>
    <p class="mt-2 text-sm text-coffee-brown/80">0882006043168</p>
</div>
                    <div class="accent-panel">
    <div class="flex items-start gap-3">
        <svg xmlns="http://www.w3.org/2000/svg" 
             viewBox="0 0 24 24" 
             fill="currentColor" 
             class="w-8 h-8 text-dark-cocoa">
            <path d="M20 4H4a2 2 0 00-2 2v12a2 2 0 002 2h16a2 2 0 002-2V6a2 2 0 00-2-2zm0 4l-8 5L4 8V6l8 5 8-5v2z"/>
        </svg>
    </div>

    <p class="font-bold text-dark-cocoa">Email</p>
    <p class="mt-2 text-sm text-coffee-brown/80">
        cookieshaven.id@gmail.com
    </p>
</div>
                </div>
            </div>
            <div class="relative" style="animation-delay: 0.2s">
                <div class="absolute inset-0 rounded-[2rem] bg-gradient-to-br from-golden-cream/30 to-coffee-brown/20 opacity-30 blur-2xl"></div>
                <div class="relative rounded-[2.5rem] bg-white p-8 md:p-10 border-2 border-golden-cream/20 shadow-2xl transition hover:shadow-md hover:border-golden-cream/30">
                    <div class="space-y-6">
                        <p class="text-sm uppercase tracking-[0.4em] text-coffee-brown/80 font-bold">Chat Cepat</p>
                        <h3 class="text-3xl font-bold text-dark-cocoa">Tanya Cepat Tanpa Ribet</h3>
                        <p class="text-coffee-brown/80 leading-relaxed">Hubungi admin lewat WhatsApp untuk tanya-tanya cepat, konfirmasi stok, atau minta rekomendasi. Kalau mau pesan, tinggal pilih produk di halaman produk.</p>
                        <a href="https://wa.me/62882006043168" 
class="inline-flex w-full items-center justify-center gap-3 rounded-[2.5rem] px-8 py-5 text-base font-bold text-white shadow-2xl shadow-dark-cocoa/30"
style="background: linear-gradient(135deg, #AB1509 100%);">

    <svg xmlns="http://www.w3.org/2000/svg" 
    viewBox="0 0 448 512" 
    class="h-6 w-6" 
    fill="currentColor">
        <path d="M380.9 97.1C339 55.1 285 32 229.4 32 102.4 32 0 134.3 0 261.5c0 46 12.1 90.9 35.1 129.9L0 480l91.6-30.3c36.8 20.1 78.4 30.7 120.6 30.7h.1c127.1 0 229.7-102.3 229.7-229.5 0-55.4-21.5-107.4-60.1-146.8zm-151.5 310.8h-.1c-37.9 0-74.8-10-106.8-28.9l-7.7-4.6-54.4 18 18.3-53.1-5-8.2c-22.4-36.7-34.2-78.9-34.2-121.7 0-108 88.3-196 197-196 52.6 0 102.1 20.5 139.3 57.8 37.1 37.2 57.7 86.3 57.7 138.5 0 108.2-88.3 196-197 196zm101.2-138.3c-5.6-2.8-33.3-16.4-38.5-18.2-5.1-1.8-8.8-2.8-12.5 2.8-3.8 5.6-14.8 18.2-18.2 21.9-3.4 3.8-6.8 4.3-12.4 1.5-33.5-16.7-55.4-29.9-77.7-67.6-5.9-10.2 5.9-9.5 17.1-31.6 1.9-3.8.9-7-0.5-9.8-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.4-12.4-9.6-3.2-.2-6.8-.2-10.4-.2-3.4 0-9 1.3-13.7 6.5-4.8 5.2-18.5 18.1-18.5 44.1s18.9 51.3 21.5 54.9c2.8 3.8 37.2 56.9 90 79.8 12.5 5.4 22.2 8.6 29.8 11 12.5 3.8 23.9 3.3 32.9 2 10-1.5 33.3-13.6 38-26.8 4.7-13.3 4.7-24.7 3.3-26.8-1.4-2.1-5-3.4-10.6-6.1z"/>
    </svg>

    <span>Chat Sekarang</span>
</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection