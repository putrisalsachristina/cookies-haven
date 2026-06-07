<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-white">Dashboard Admin</h2>
                <p class="mt-1 text-sm text-slate-300">Ringkasan cepat dan akses langsung untuk mengelola produk dan testimoni.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid gap-6 xl:grid-cols-[1.4fr_1fr]">
                <section class="space-y-6">
                    <div class="rounded-[2rem] bg-gradient-to-br from-slate-900 via-slate-950 to-slate-900 p-8 text-white shadow-2xl shadow-black/25 border border-white/5">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-sm uppercase tracking-[0.4em] text-slate-400 font-bold">Admin Panel</p>
                                <h1 class="mt-3 text-3xl font-semibold">Kelola toko cookies dengan cepat dan aman.</h1>
                                <p class="mt-4 max-w-2xl text-sm text-slate-400/80">Lihat performa produk, moderasi testimoni, dan jalankan operasi admin dari satu tempat.</p>
                            </div>
                            <div class="grid gap-3 sm:text-right">
                                <span class="text-sm text-slate-400/70">Status</span>
                                <span class="rounded-full bg-white/10 px-4 py-2 text-sm font-semibold text-white">Terhubung</span>
                            </div>
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                        <div class="rounded-[1.75rem] border border-white/10 bg-slate-950 p-6 shadow-sm">
                            <p class="text-sm uppercase tracking-[0.4em] text-slate-400">Total Produk</p>
                            <p class="mt-4 text-4xl font-semibold text-white">{{ $productCount }}</p>
                            <p class="mt-3 text-sm text-slate-400">Jumlah produk yang tersedia di toko.</p>
                        </div>

                        <div class="rounded-[1.75rem] border border-white/10 bg-slate-950 p-6 shadow-sm">
                            <p class="text-sm uppercase tracking-[0.4em] text-slate-400">Testimoni</p>
                            <p class="mt-4 text-4xl font-semibold text-white">{{ $testimonialCount }}</p>
                            <p class="mt-3 text-sm text-slate-400">Testimoni terbaru yang dapat Anda moderasi.</p>
                        </div>

                        <div class="rounded-[1.75rem] border border-white/10 bg-slate-950 p-6 shadow-sm">
                            <p class="text-sm uppercase tracking-[0.4em] text-slate-400">Aksi Cepat</p>
                            <div class="mt-4 flex flex-col gap-3">
                                <a href="{{ route('admin.products.create') }}" class="inline-flex items-center justify-center rounded-full bg-white px-4 py-2 text-sm font-semibold text-slate-950 transition hover:bg-slate-200">Tambah Produk</a>
                                <a href="{{ route('admin.testimonials.create') }}" class="inline-flex items-center justify-center rounded-full border border-white/10 bg-slate-900/80 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800/90">Tambah Testimoni</a>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-[2rem] border border-white/10 bg-slate-950 p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm uppercase tracking-[0.4em] text-slate-400">Ringkasan Produk Terbaru</p>
                                <h2 class="mt-2 text-xl font-semibold text-white">4 Produk terbaru</h2>
                            </div>
                            <a href="{{ route('admin.products.index') }}" class="text-sm font-semibold text-slate-200 hover:text-white">Lihat semua</a>
                        </div>
                        <div class="mt-6 space-y-4">
                            @forelse($recentProducts as $product)
                                <div class="rounded-3xl border border-white/10 bg-slate-900/80 p-4">
                                    <div class="flex items-center gap-4">
                                        <div class="h-14 w-14 shrink-0 overflow-hidden rounded-3xl bg-slate-800/80">
                                            @if($product->image)
                                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                                            @else
                                                <div class="flex h-full items-center justify-center text-slate-400">📦</div>
                                            @endif
                                        </div>
                                        <div>
                                            <p class="font-semibold text-white">{{ $product->name }}</p>
                                            <p class="text-sm text-slate-400">Rp {{ number_format($product->price, 0, ',', '.') }} · Stok {{ $product->stock }}</p>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-sm text-slate-400">Belum ada produk terbaru.</p>
                            @endforelse
                        </div>
                    </div>
                </section>

                <aside class="space-y-6">
                    <div class="rounded-[2rem] border border-white/10 bg-slate-950 p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm uppercase tracking-[0.4em] text-slate-400 font-semibold">Testimoni Terbaru</p>
                                <h2 class="mt-2 text-xl font-semibold text-white">Ulasan terbaru</h2>
                            </div>
                            <a href="{{ route('admin.testimonials.index') }}" class="text-sm font-semibold text-slate-200 hover:text-white">Kelola</a>
                        </div>
                        <div class="mt-6 space-y-4">
                            @forelse($recentTestimonials as $testimonial)
                                <div class="rounded-3xl border border-white/10 bg-slate-900/80 p-4">
                                    <p class="font-semibold text-white">{{ $testimonial->name }}</p>
                                    <p class="mt-1 text-sm text-slate-400">{{ \Illuminate\Support\Str::limit($testimonial->comment, 90) }}</p>
                                    <div class="mt-3 flex items-center gap-2 text-xs font-semibold text-slate-400">
                                        <span class="rounded-full bg-white/10 px-2 py-1">{{ ucfirst($testimonial->rating) }}</span>
                                        <span>{{ $testimonial->created_at->format('d M Y') }}</span>
                                    </div>
                                </div>
                            @empty
                                <p class="text-sm text-slate-400">Belum ada testimoni terbaru.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="rounded-[2rem] border border-white/10 bg-slate-950/90 p-6 shadow-sm">
                        <p class="text-sm uppercase tracking-[0.4em] text-slate-400 font-semibold">Tindakan Admin</p>
                        <div class="mt-4 space-y-3">
                            <a href="{{ route('admin.products.create') }}" class="block rounded-2xl bg-slate-900/90 px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-slate-800/90">Tambah produk baru</a>
                            <a href="{{ route('admin.testimonials.create') }}" class="block rounded-2xl bg-slate-900/90 px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-slate-800/90">Buat testimoni baru</a>
                            <a href="/" class="block rounded-2xl border border-white/10 px-4 py-3 text-sm font-semibold text-slate-200 hover:bg-slate-900/80">Lihat toko</a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</x-app-layout>
