<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3">
                <x-admin-back-button :fallback-route="route('admin.products.index')" label="Kembali ke Produk" />
                <div>
                    <p class="text-sm uppercase tracking-[0.4em] text-slate-400 font-bold">Edit Produk</p>
                    <h1 class="mt-2 text-2xl font-semibold text-white">Perbarui detail produk cookies</h1>
                    <p class="mt-1 text-sm text-slate-300">Sunting nama, harga, stok, dan deskripsi produk.</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="rounded-[2rem] bg-slate-950/95 p-8 shadow-lg shadow-black/10 border border-white/10">
                <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid gap-6">
                        <label class="space-y-3">
                            <span class="text-sm font-semibold text-slate-200">Nama Produk</span>
                            <input type="text" name="name" value="{{ old('name', $product->name) }}" class="w-full rounded-3xl border border-white/10 bg-slate-900 px-4 py-3 text-sm text-white shadow-sm focus:border-white/20 focus:outline-none">
                            @error('name') <p class="text-sm text-slate-400">{{ $message }}</p> @enderror
                        </label>

                        <div class="grid gap-6 sm:grid-cols-3">
                            <label class="space-y-3">
                                <span class="text-sm font-semibold text-slate-200">Harga</span>
                                <input type="number" name="price" value="{{ old('price', $product->price) }}" class="w-full rounded-3xl border border-white/10 bg-slate-900 px-4 py-3 text-sm text-white shadow-sm focus:border-white/20 focus:outline-none">
                                @error('price') <p class="text-sm text-slate-400">{{ $message }}</p> @enderror
                            </label>
                            <label class="space-y-3">
                                <span class="text-sm font-semibold text-slate-200">Diskon (%)</span>
                                <input type="number" name="discount_percentage" value="{{ old('discount_percentage', $product->discount_percentage) }}" min="0" max="100" placeholder="0-100" class="w-full rounded-3xl border border-white/10 bg-slate-900 px-4 py-3 text-sm text-white shadow-sm focus:border-white/20 focus:outline-none">
                                @error('discount_percentage') <p class="text-sm text-slate-400">{{ $message }}</p> @enderror
                            </label>
                            <label class="space-y-3">
                                <span class="text-sm font-semibold text-slate-200">Stok</span>
                                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" class="w-full rounded-3xl border border-white/10 bg-slate-900 px-4 py-3 text-sm text-white shadow-sm focus:border-white/20 focus:outline-none">
                                @error('stock') <p class="text-sm text-slate-400">{{ $message }}</p> @enderror
                            </label>
                        </div>

                        <label class="space-y-3">
                            <span class="text-sm font-semibold text-slate-200">Gambar Produk</span>
                            <div class="rounded-3xl border-2 border-dashed border-white/10 bg-slate-900/80 p-5 text-center transition hover:border-white/20 hover:bg-slate-900">
                                <input type="file" name="image" accept="image/*" id="imageInput" class="hidden" onchange="previewImage(event)">
                                <div id="imagePlaceholder" class="space-y-2 {{ $product->image ? 'hidden' : '' }}">
                                    <p class="text-2xl">📸</p>
                                    <p class="text-sm font-semibold text-white">Klik untuk memilih gambar</p>
                                    <p class="text-xs text-slate-400">PNG, JPG, GIF (Max 5MB)</p>
                                </div>
                                <div id="imagePreview" class="{{ $product->image ? '' : 'hidden' }}">
                                    <img id="previewImg" src="{{ $product->image ? asset('storage/' . $product->image) : '' }}" alt="Preview" class="mx-auto mt-3 h-60 rounded-3xl object-cover">
                                </div>
                            </div>
                            @error('image') <p class="text-sm text-slate-400">{{ $message }}</p> @enderror
                        </label>

                        <label class="space-y-3">
                            <span class="text-sm font-semibold text-slate-200">Deskripsi</span>
                            <textarea name="description" rows="5" class="w-full rounded-3xl border border-white/10 bg-slate-900 px-4 py-3 text-sm text-white shadow-sm focus:border-white/20 focus:outline-none">{{ old('description', $product->description) }}</textarea>
                            @error('description') <p class="text-sm text-slate-400">{{ $message }}</p> @enderror
                        </label>
                    </div>

                    <div class="flex flex-wrap justify-end gap-3 pt-4">
                        <button type="submit" class="inline-flex items-center justify-center rounded-full bg-white px-6 py-3 text-sm font-semibold text-slate-950 shadow-lg transition hover:bg-slate-200">Perbarui Produk</button>
                        <a href="{{ route('admin.products.index') }}" class="inline-flex items-center justify-center rounded-full border border-white/10 bg-slate-900 px-6 py-3 text-sm font-semibold text-slate-200 transition hover:bg-slate-800/90">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

<script>
function previewImage(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('imagePreview');
    const placeholder = document.getElementById('imagePlaceholder');
    const previewImg = document.getElementById('previewImg');

    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            preview.classList.remove('hidden');
            placeholder.classList.add('hidden');
        }
        reader.readAsDataURL(file);
    }
}
</script>
