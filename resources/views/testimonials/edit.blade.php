@extends('layouts.app')

@section('content')
<section class="py-20">
    <div class="max-w-3xl mx-auto px-6">
        <div class="mb-10">
            <a href="/#testimonials" class="inline-flex items-center justify-center w-12 h-12 rounded-full border-2 border-coffee-brown text-coffee-brown transition hover:bg-coffee-brown hover:text-white hover:shadow-lg hover:shadow-coffee-brown/30" title="Kembali ke Testimoni">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
        </div>
        <div class="rounded-[2rem] bg-golden-cream/95 p-8 shadow-xl">
            <div class="mb-8">
                <p class="text-sm uppercase tracking-[0.4em] text-coffee-brown font-bold">Edit Testimonial</p>
                <h1 class="mt-4 text-3xl font-bold text-dark-cocoa">Perbarui komentar kamu</h1>
                <p class="mt-3 text-coffee-brown/80">Ubah nama dan komentar sebelum ditampilkan kembali di halaman “Apa Kata Mereka”.</p>
            </div>

            <form method="POST" action="{{ route('testimonials.update', $testimonial) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <label class="space-y-2">
                    <span class="text-sm font-semibold text-coffee-brown/80">Nama</span>
                    <input type="text" name="name" value="{{ old('name', $testimonial->name) }}" class="w-full rounded-3xl border border-golden-cream/40 bg-golden-cream/10 px-4 py-3 text-sm text-dark-cocoa shadow-sm focus:border-coffee-brown focus:outline-none">
                    @error('name') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                </label>

                <label class="space-y-2">
                    <span class="text-sm font-semibold text-coffee-brown/80">Komentar</span>
                    <textarea name="comment" rows="5" class="w-full rounded-3xl border border-golden-cream/40 bg-golden-cream/10 px-4 py-3 text-sm text-dark-cocoa shadow-sm focus:border-coffee-brown focus:outline-none">{{ old('comment', $testimonial->comment) }}</textarea>
                    @error('comment') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                </label>

                <label class="space-y-2">
                    <span class="text-sm font-semibold text-coffee-brown/80">Rating</span>
                    <select name="rating" class="w-full rounded-3xl border border-golden-cream/40 bg-golden-cream/10 px-4 py-3 text-sm text-dark-cocoa shadow-sm focus:border-coffee-brown focus:outline-none">
                        <option value="biasa" {{ old('rating', $testimonial->rating) === 'biasa' ? 'selected' : '' }}>Biasa</option>
                        <option value="bagus" {{ old('rating', $testimonial->rating) === 'bagus' ? 'selected' : '' }}>Bagus</option>
                        <option value="menarik" {{ old('rating', $testimonial->rating) === 'menarik' ? 'selected' : '' }}>Menarik</option>
                        <option value="mantap" {{ old('rating', $testimonial->rating) === 'mantap' ? 'selected' : '' }}>Mantap</option>
                        <option value="perfect" {{ old('rating', $testimonial->rating) === 'perfect' ? 'selected' : '' }}>Perfect</option>
                    </select>
                    @error('rating') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                </label>

                <div class="flex flex-wrap gap-3">
                    <button type="submit" class="inline-flex items-center justify-center rounded-full bg-coffee-brown px-6 py-3 text-sm font-semibold text-white shadow-lg transition hover:bg-coffee-brown/80">Simpan Perubahan</button>
                    <a href="{{ route('home') }}#testimonials" class="inline-flex items-center justify-center rounded-full border border-dark-cocoa bg-golden-cream/95 px-6 py-3 text-sm font-semibold text-dark-cocoa transition hover:bg-dark-cocoa hover:text-white">Batal</a>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
