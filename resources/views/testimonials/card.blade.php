<article class="inline-block align-top rounded-[2rem] border border-golden-cream/40 bg-golden-cream/95 p-4 shadow-lg shadow-choco-dark/8 transition hover:-translate-y-1 hover:border-caramel-brown/30 hover:shadow-2xl">
    <div class="flex items-center gap-3 mb-3">
        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-caramel-brown/10 text-choco-dark text-xs font-bold flex-shrink-0">{{ strtoupper(substr($testimonial->name, 0, 1)) }}</div>
        <div class="flex-grow min-w-0">
            <p class="font-semibold text-choco-dark truncate">{{ $testimonial->name }}</p>
            <p class="text-sm text-coffee-brown/80">{{ str_repeat('⭐', $testimonial->rating === 'perfect' ? 5 : ($testimonial->rating === 'mantap' ? 4 : ($testimonial->rating === 'menarik' ? 3 : 2))) }}</p>
        </div>
    </div>

    <p class="text-coffee-brown/80 leading-6 line-clamp-4">{{ $testimonial->comment }}</p>
</article>

