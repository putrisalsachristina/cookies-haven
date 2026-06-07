import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('DOMContentLoaded', function () {
    let activeForm = null;
    const modal = document.getElementById('quantity-modal');
    const modalInput = document.getElementById('quantity-modal-input');
    const modalTitle = document.getElementById('quantity-modal-title');
    const modalSubtitle = document.getElementById('quantity-modal-subtitle');
    const modalError = document.getElementById('quantity-modal-error');
    const modalClose = document.getElementById('quantity-modal-close');
    const modalCancel = document.getElementById('quantity-modal-cancel');
    const modalSubmit = document.getElementById('quantity-modal-submit');

    const hideModal = () => {
        if (!modal) return;
        modal.classList.add('hidden');
        modalError.classList.add('hidden');
        modalInput.value = '1';
        activeForm = null;
    };

    const showModal = (form, productName) => {
        if (!modal) return;
        activeForm = form;
        const isBuyNow = form.dataset.buyNow === 'true' || form.querySelector('input[name="buy_now"]')?.value === '1';
        if (isBuyNow) {
            modalTitle.textContent = `Beli ${productName}`;
            modalSubtitle.textContent = `Masukkan jumlah lalu tekan "Beli Sekarang" untuk melanjutkan.`;
            if (modalSubmit) modalSubmit.textContent = 'Beli Sekarang';
        } else {
            modalTitle.textContent = `Tambah ${productName}`;
            modalSubtitle.textContent = `Berapa banyak ${productName} yang ingin ditambahkan ke keranjang?`;
            if (modalSubmit) modalSubmit.textContent = 'Tambahkan';
        }
        const currentQuantity = form.querySelector('input[name="quantity"]')?.value || '1';
        modalInput.value = currentQuantity;
        modal.classList.remove('hidden');
        modalInput.focus();
    };

    const submitModal = () => {
        if (!activeForm) return;
        const quantityValue = parseInt(modalInput.value, 10);
        if (!quantityValue || quantityValue < 1) {
            modalError.classList.remove('hidden');
            return;
        }
        const quantityInput = activeForm.querySelector('input[name="quantity"]');
        if (quantityInput) {
            quantityInput.value = quantityValue;
        }
        activeForm.submit();
        hideModal();
    };

    document.querySelectorAll('form.quantity-prompt').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            const productName = form.dataset.productName || 'produk ini';
            showModal(form, productName);
        });
    });

    if (modalClose) modalClose.addEventListener('click', hideModal);
    if (modalCancel) modalCancel.addEventListener('click', hideModal);
    if (modalSubmit) modalSubmit.addEventListener('click', submitModal);

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
            hideModal();
        }
        if (event.key === 'Enter' && modal && !modal.classList.contains('hidden')) {
            event.preventDefault();
            submitModal();
        }
    });

    if (modal) {
        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                hideModal();
            }
        });
    }

    const testimonialTrack = document.getElementById('testimonial-track');
    const testimonialScrollLeftBtn = document.getElementById('testimonial-scroll-left');
    const testimonialScrollRightBtn = document.getElementById('testimonial-scroll-right');

    if (testimonialTrack) {
        const track = testimonialTrack;
        const viewport = track.parentElement;
        const items = Array.from(track.querySelectorAll('.testimonial-item'));
        const originalCount = parseInt(track.dataset.originalCount, 10) || 0;
        
        if (items.length > 0 && originalCount > 0) {
            const gap = 24; // 6 Tailwind units
            const itemWidth = items[0].offsetWidth + gap;
            const originalWidth = itemWidth * originalCount;
            
            let currentOffset = 0;
            let isDragging = false;
            let dragStartX = 0;
            let dragStartOffset = 0;
            let isTransitioning = false;
            const transitionDuration = 320;

            const normalize = (value) => {
                if (originalWidth === 0) return 0;
                return ((value % originalWidth) + originalWidth) % originalWidth;
            };

            const setTransition = (enabled) => {
                track.style.transition = enabled ? `transform ${transitionDuration}ms ease` : 'none';
            };

            const setOffset = (value, animate = false) => {
                currentOffset = animate ? value : normalize(value);
                setTransition(animate);
                track.style.transform = `translateX(-${currentOffset}px)`;
            };

            const commitBoundary = () => {
                const normalized = normalize(currentOffset);
                if (normalized !== currentOffset) {
                    currentOffset = normalized;
                    setTransition(false);
                    track.style.transform = `translateX(-${currentOffset}px)`;
                }
            };

            const animateTo = (target) => {
                if (isTransitioning) return;
                isTransitioning = true;
                setOffset(target, true);

                const onTransitionEnd = () => {
                    isTransitioning = false;
                    track.removeEventListener('transitionend', onTransitionEnd);
                    commitBoundary();
                };
                track.addEventListener('transitionend', onTransitionEnd);
            };

            const moveBy = (direction) => {
                const target = currentOffset + direction * itemWidth;
                animateTo(target);
            };

            const onPointerDown = (event) => {
                if (event.pointerType === 'mouse' && event.button !== 0) return;
                isDragging = true;
                dragStartX = event.clientX;
                dragStartOffset = currentOffset;
                setTransition(false);
                viewport.setPointerCapture(event.pointerId);
            };

            const onPointerMove = (event) => {
                if (!isDragging) return;
                const delta = dragStartX - event.clientX;
                const offset = normalize(dragStartOffset + delta);
                currentOffset = offset;
                track.style.transform = `translateX(-${currentOffset}px)`;
            };

            const endDrag = (event) => {
                if (!isDragging) return;
                isDragging = false;
                commitBoundary();
                if (event.pointerId) {
                    viewport.releasePointerCapture(event.pointerId);
                }
            };

            viewport.addEventListener('pointerdown', onPointerDown);
            viewport.addEventListener('pointermove', onPointerMove);
            viewport.addEventListener('pointerup', endDrag);
            viewport.addEventListener('pointercancel', endDrag);
            viewport.addEventListener('pointerleave', endDrag);

            if (testimonialScrollLeftBtn) {
                testimonialScrollLeftBtn.addEventListener('click', () => moveBy(-1));
            }

            if (testimonialScrollRightBtn) {
                testimonialScrollRightBtn.addEventListener('click', () => moveBy(1));
            }

            setTransition(false);
            track.style.transform = 'translateX(0)';
        }
    }

    const editButtons = document.querySelectorAll('.edit-testimonial');
    const editPanel = document.getElementById('edit-testimonial-panel');
    const editForm = document.getElementById('edit-testimonial-form');
    const cancelEdit = document.getElementById('cancel-edit-testimonial');

    const hideEditPanel = () => {
        if (!editPanel) return;
        editPanel.classList.add('hidden');
        editForm.reset();
    };

    const showEditPanel = (button) => {
        if (!editPanel || !editForm) return;
        editPanel.classList.remove('hidden');
        editForm.action = button.dataset.action;
        editForm.querySelector('input[name="name"]').value = button.dataset.name;
        editForm.querySelector('textarea[name="comment"]').value = button.dataset.comment;
        editForm.querySelector('select[name="rating"]').value = button.dataset.rating;
        editForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
    };

    editButtons.forEach((button) => {
        button.addEventListener('click', function () {
            showEditPanel(this);
        });
    });

    if (cancelEdit) {
        cancelEdit.addEventListener('click', hideEditPanel);
    }

    // Scroll reveal animation disabled - all elements now visible immediately
    // const revealTargets = document.querySelectorAll('section, .scroll-reveal');
    // const revealObserver = new IntersectionObserver((entries) => {
    //     entries.forEach((entry) => {
    //         if (entry.isIntersecting) {
    //             entry.target.classList.add('scroll-reveal-visible');
    //             if (entry.target.classList.contains('scroll-bounce')) {
    //                 entry.target.classList.add('scroll-bounce-visible');
    //             }
    //         } else {
    //             entry.target.classList.remove('scroll-reveal-visible', 'scroll-bounce-visible');
    //         }
    //     });
    // }, {
    //     threshold: 0.15,
    // });
    //
    // revealTargets.forEach((target) => {
    //     target.classList.add('scroll-reveal', 'scroll-bounce');
    //     revealObserver.observe(target);
    // });

    const showAllButton = document.getElementById('show-all-products');
    const hiddenProductCards = document.querySelectorAll('.product-card-hidden');
    const showAllTestimonialsButton = document.getElementById('show-all-testimonials');
    const hiddenTestimonialCards = document.querySelectorAll('.testimonial-card-hidden');

    if (showAllButton && hiddenProductCards.length) {
        showAllButton.addEventListener('click', function () {
            hiddenProductCards.forEach((card) => {
                card.classList.remove('hidden');
                card.classList.add('scroll-reveal');
                revealObserver.observe(card);
            });
            this.classList.add('hidden');
        });
    }

    if (showAllTestimonialsButton && hiddenTestimonialCards.length) {
        showAllTestimonialsButton.addEventListener('click', function () {
            hiddenTestimonialCards.forEach((card) => {
                card.classList.remove('hidden');
                card.classList.add('scroll-reveal');
                revealObserver.observe(card);
            });
            this.classList.add('hidden');
        });
    }
});
