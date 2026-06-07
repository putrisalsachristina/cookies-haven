<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3">
                <x-admin-back-button :fallback-route="route('admin.dashboard')" label="Kembali ke Dashboard" />
                <div>
                    <p class="text-sm uppercase tracking-[0.4em] text-slate-400 font-bold">Testimoni</p>
                    <h2 class="mt-2 text-2xl font-semibold text-white">Kelola Ulasan Pelanggan</h2>
                    <p class="mt-2 text-sm text-slate-300">Saring, edit, dan hapus testimoni langsung dari dashboard admin.</p>
                </div>
            </div>
            <div class="flex flex-wrap gap-3">
                {{-- <a href="{{ route('home') }}#testimonials" class="rounded-full border border-white/10 bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">Lihat Website</a> --}}
                <a href="{{ route('admin.testimonials.create') }}" class="rounded-full bg-white px-4 py-2 text-sm font-semibold text-slate-950 transition hover:bg-slate-200">Tambah Testimoni</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-[1.4fr_0.8fr]">
                <section class="space-y-6">
                    @if(session('success'))
                        <div class="rounded-[1.75rem] border border-white/10 bg-slate-950/80 p-4 text-slate-200 shadow-sm">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="rounded-[2rem] bg-slate-950 p-6 shadow-sm border border-white/10">
                        <div class="flex items-center gap-3">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/10 text-white">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm uppercase tracking-[0.4em] text-slate-400">Total Testimoni</p>
                                <p class="mt-2 text-3xl font-semibold text-white">{{ $testimonials->total() }}</p>
                            </div>
                        </div>
                    </div>

                    @if($testimonials->count())
                        <div class="grid gap-4">
                            @foreach($testimonials as $testimonial)
                                <article class="rounded-[1.75rem] border border-white/10 bg-slate-950 p-6 shadow-sm">
                                    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                                        <div class="min-w-0 flex-1">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <h3 class="text-xl font-semibold text-white">{{ $testimonial->name }}</h3>
                                                <span class="rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-slate-300">{{ ucfirst($testimonial->rating) }}</span>
                                            </div>
                                            <div class="mt-3 text-sm text-slate-300 leading-7">{{ $testimonial->comment }}</div>
                                            <div class="mt-4 flex flex-wrap items-center gap-3 text-xs text-slate-400">
                                                <span>{{ $testimonial->created_at->format('d M Y, H:i') }}</span>
                                                <span>•</span>
                                                <span>{{ $testimonial->user ? 'User: ' . $testimonial->user->name : 'Guest' }}</span>
                                            </div>
                                        </div>
                                        <div class="flex flex-wrap gap-3">
                                            <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="inline-flex items-center justify-center rounded-full border border-white/10 bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">Edit</a>
                                            <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}" onsubmit="return confirm('Yakin ingin menghapus testimoni ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center justify-center rounded-full bg-white/5 px-4 py-2 text-sm font-semibold text-white border border-white/10 transition hover:bg-white/10">Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        <div class="mt-6">
                            {{ $testimonials->links() }}
                        </div>
                    @else
                        <div class="rounded-[1.75rem] border border-dashed border-white/10 bg-slate-950/80 p-10 text-center text-slate-300">
                            <p class="text-lg font-semibold text-white">Belum ada testimoni</p>
                            <p class="mt-2 text-sm text-slate-400">Tambahkan testimoni baru atau minta pelanggan memberikan umpan balik.</p>
                        </div>
                    @endif
                </section>

                <aside class="space-y-6">
                    <div class="rounded-[2rem] border border-white/10 bg-slate-950 p-6 shadow-sm">
                        <p class="text-sm uppercase tracking-[0.4em] text-slate-400 font-semibold">Aksi Cepat</p>
                        <div class="mt-5 grid gap-3">
                            <a href="{{ route('admin.testimonials.create') }}" class="rounded-2xl bg-white px-4 py-3 text-sm font-semibold text-slate-950 text-center transition hover:bg-slate-200">Tambah Testimoni</a>
                            <a href="{{ route('admin.dashboard') }}" class="rounded-2xl border border-white/10 bg-slate-900 px-4 py-3 text-sm font-semibold text-slate-200 text-center transition hover:bg-slate-800">Kembali ke Dashboard</a>
                        </div>
                    </div>

                    <div class="rounded-[2rem] border border-white/10 bg-slate-900/80 p-6 shadow-sm">
                        <p class="text-sm uppercase tracking-[0.4em] text-slate-400 font-semibold">Petunjuk</p>
                        <ul class="mt-4 space-y-3 text-sm text-slate-400">
                            <li>• Gunakan tombol <span class="font-semibold text-white">Edit</span> untuk memperbaiki teks testimoni.</li>
                            <li>• Hapus hanya testimoni yang tidak sesuai atau spam.</li>
                            <li>• Testimoni baru akan tampil di halaman publik setelah disimpan.</li>
                        </ul>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</x-app-layout>
