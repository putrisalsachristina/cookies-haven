<!-- Photo Preview Modal -->
<div id="photo-modal" class="fixed inset-0 z-50 hidden items-center justify-center">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-black/80 backdrop-blur-md transition-opacity duration-300" id="photo-modal-backdrop"></div>

    <!-- Modal content (constrained size, centered) -->
    <div class="relative z-10 max-h-[500px] max-w-[350px] w-auto px-4 sm:px-6 flex flex-col items-center animate-fade-in">
        <!-- Close button (inside content, visible on all sizes) -->
        <button id="photo-modal-close" class="absolute top-3 right-3 flex items-center justify-center w-10 h-10 rounded-full bg-white/90 hover:bg-white text-black transition-all duration-200 shadow-lg z-20" title="Tutup preview" aria-label="Tutup preview">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>

        <!-- Image wrapper with padding so it doesn't touch screen edges on mobile -->
        <div class="relative bg-black rounded-xl overflow-hidden shadow-2xl flex items-center justify-center p-4 sm:p-6 w-auto" style="max-height: 500px;">
            <img id="photo-modal-image" src="" alt="Photo preview" class="max-w-[350px] max-h-[500px] w-auto h-auto object-contain rounded-xl" />
        </div>

        <!-- Name below image -->
        <div class="mt-4 text-center w-full">
            <p id="photo-modal-name" class="text-lg font-semibold text-white drop-shadow-lg truncate"></p>
        </div>
    </div>
</div>

<style>
    @keyframes fade-in {
        from {
            opacity: 0;
            transform: scale(0.95);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    .animate-fade-in {
        animation: fade-in 0.28s cubic-bezier(.2,.9,.3,1);
    }

    #photo-modal {
        display: none;
    }

    #photo-modal.show {
        display: flex;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('photo-modal');
        const closeBtn = document.getElementById('photo-modal-close');
        const backdrop = document.getElementById('photo-modal-backdrop');
        const modalImage = document.getElementById('photo-modal-image');
        const modalName = document.getElementById('photo-modal-name');

        // Open modal when clicking testimonial photo
        document.addEventListener('click', function(e) {
            const photoElement = e.target.closest('[data-testimonial-photo]');
            if (photoElement) {
                const photoUrl = photoElement.dataset.testimonialPhoto;
                const photoName = photoElement.dataset.testimonialName;
                
                modalImage.src = photoUrl;
                modalName.textContent = photoName;
                modal.classList.add('show');
                document.body.style.overflow = 'hidden';
            }
        });

        // Close modal
        function closeModal() {
            modal.classList.remove('show');
            document.body.style.overflow = 'auto';
        }

        closeBtn.addEventListener('click', closeModal);
        backdrop.addEventListener('click', closeModal);

        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && modal.classList.contains('show')) {
                closeModal();
            }
        });
    });
</script>
