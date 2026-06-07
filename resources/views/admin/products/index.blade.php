<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3">
                <x-admin-back-button :fallback-route="route('admin.dashboard')" label="Kembali ke Dashboard" />
                <div>
                    <p class="text-sm uppercase tracking-[0.4em] text-slate-400 font-bold">Admin Produk</p>
                    <h1 class="mt-2 text-2xl font-semibold text-white">Kelola Menu Cookies</h1>
                </div>
            </div>
            <a href="{{ route('admin.products.create') }}" class="inline-flex items-center justify-center rounded-full bg-white px-5 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-black/20 transition hover:bg-slate-200">Tambah Produk</a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <form action="{{ route('admin.products.index') }}" method="GET" class="w-full">
                    <label for="q" class="sr-only">Cari produk</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M12.9 14.32a8 8 0 111.414-1.414l4.387 4.387a1 1 0 01-1.414 1.414l-4.387-4.387zM14 8a6 6 0 11-12 0 6 6 0 0112 0z" clip-rule="evenodd" />
                            </svg>
                        </span>
                        <input id="q" name="q" value="{{ old('q', $search ?? '') }}" type="search" placeholder="Cari produk..." class="w-full rounded-full border border-white/10 bg-slate-950/80 py-3 pl-11 pr-4 text-sm text-white placeholder:text-slate-500 focus:border-slate-300 focus:outline-none focus:ring-2 focus:ring-slate-500" />
                    </div>
                </form>
            </div>

                @if(session('success'))
                    <div class="mb-6 rounded-[1.75rem] border border-white/10 bg-slate-950/80 p-4 text-slate-200 shadow-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="grid gap-4 sm:gap-6 grid-cols-1 sm:grid-cols-2 lg:grid-cols-1">
                    @forelse($products as $p)
                        <div class="rounded-[1.75rem] border border-white/10 bg-slate-950 p-3 sm:p-4 lg:p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                            <div class="grid gap-3 sm:gap-4 grid-cols-[auto_minmax(0,1fr)_auto] lg:grid-cols-[auto_minmax(0,1fr)_auto] items-start">
                                <div class="aspect-square w-16 sm:w-20 lg:w-24 overflow-hidden rounded-3xl bg-slate-900/80">
                                @if($p->image)
                                    <img src="{{ asset('storage/' . $p->image) }}" alt="{{ $p->name }}" class="h-full w-full object-cover">
                                @else
                                    <div class="flex h-full items-center justify-center text-slate-400">No image</div>
                                @endif
                            </div>

                            <div class="min-w-0 space-y-3">
                                <div>
                                    <h2 class="text-base sm:text-lg font-semibold text-white truncate">{{ $p->name }}</h2>
                                    <p class="mt-2 text-sm leading-6 text-slate-300 line-clamp-2">{{ $p->description }}</p>
                                </div>
                                <div class="flex flex-wrap items-center gap-2 text-sm">
                                    <span class="rounded-full bg-white/10 px-3 py-1 text-white">Rp {{ number_format($p->discount_percentage > 0 ? $p->discounted_price : $p->price, 0, ',', '.') }}</span>
                                    @if($p->discount_percentage > 0)
                                        <span class="rounded-full bg-slate-800/80 px-3 py-1 text-slate-400 line-through">Rp {{ number_format($p->price, 0, ',', '.') }}</span>
                                        <span class="rounded-full bg-white/10 px-3 py-1 text-slate-200">-{{ $p->discount_percentage }}%</span>
                                    @endif
                                    <span class="rounded-full bg-slate-800/80 px-3 py-1 text-slate-300">Stok {{ $p->stock }}</span>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center justify-start gap-2 lg:justify-end">
                                <a href="{{ route('admin.products.edit', $p) }}" class="inline-flex items-center rounded-full border border-white/10 bg-slate-900/80 px-3 py-2 text-xs sm:text-sm font-semibold text-white transition hover:bg-slate-800/90">Edit</a>
                                <form action="{{ route('admin.products.destroy', $p) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center rounded-full bg-white/5 px-3 py-2 text-xs sm:text-sm font-semibold text-white border border-white/10 transition hover:bg-white/10">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="rounded-[1.75rem] border border-dashed border-white/10 bg-slate-950/80 p-10 text-center text-slate-300">
                        <p class="text-lg font-semibold text-white">Belum ada produk</p>
                        <p class="mt-2 text-sm text-slate-400">Tambahkan produk cookies baru agar bisa dijual di toko.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
