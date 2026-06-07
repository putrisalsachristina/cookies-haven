<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3">
                <x-admin-back-button :fallback-route="route('admin.testimonials.index')" label="Kembali ke Daftar" />
                <div>
                    <h2 class="font-semibold text-xl text-white leading-tight">
                        {{ __('Edit Testimoni') }}
                    </h2>
                    <p class="mt-2 text-sm text-slate-300">Perbarui detail testimoni yang sudah ada.</p>
                </div>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.testimonials.index') }}" class="rounded-full border border-white/10 bg-slate-900 px-4 py-2 text-sm font-bold text-white transition hover:bg-slate-800">
                    Kembali ke Daftar
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-slate-950/95 overflow-hidden shadow-xl sm:rounded-lg p-6 border border-white/10">
                <form action="{{ route('admin.testimonials.update', $testimonial) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="block text-sm font-medium text-slate-200">Nama</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $testimonial->name) }}" class="mt-2 block w-full rounded-2xl border border-white/10 bg-slate-900 px-4 py-3 text-sm text-white shadow-sm focus:border-white/20 focus:outline-none" placeholder="Nama pelanggan">
                        @error('name')<p class="mt-2 text-sm text-slate-400">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="rating" class="block text-sm font-medium text-slate-200">Rating</label>
                        <select id="rating" name="rating" class="mt-2 block w-full rounded-2xl border border-white/10 bg-slate-900 px-4 py-3 text-sm text-white shadow-sm focus:border-white/20 focus:outline-none">
                            @foreach(['biasa','bagus','menarik','mantap','perfect'] as $value)
                                <option value="{{ $value }}" {{ old('rating', $testimonial->rating) === $value ? 'selected' : '' }}>{{ ucfirst($value) }}</option>
                            @endforeach
                        </select>
                        @error('rating')<p class="mt-2 text-sm text-slate-400">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="comment" class="block text-sm font-medium text-slate-200">Komentar</label>
                        <textarea id="comment" name="comment" rows="5" class="mt-2 block w-full rounded-2xl border border-white/10 bg-slate-900 px-4 py-3 text-sm text-white shadow-sm focus:border-white/20 focus:outline-none" placeholder="Tuliskan testimoni pelanggan">{{ old('comment', $testimonial->comment) }}</textarea>
                        @error('comment')<p class="mt-2 text-sm text-slate-400">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('admin.testimonials.index') }}" class="inline-flex items-center justify-center rounded-full border border-white/10 bg-slate-900 px-5 py-3 text-sm font-semibold text-slate-200 transition hover:bg-slate-800">Batal</a>
                        <button type="submit" class="inline-flex items-center justify-center rounded-full bg-white px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-slate-200">Perbarui Testimoni</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
