/**
 * Lightbox da galeria “Resultados reais”: clique para ampliar, animação de entrada/saída.
 */

const LIGHTBOX_ANIM_MS = 480;

function prefersReducedMotion() {
    return window.matchMedia?.('(prefers-reduced-motion: reduce)')?.matches ?? false;
}

function isProjectModalOpen() {
    const projectModal = document.querySelector('[data-gallery-project-modal]');
    return projectModal && !projectModal.hasAttribute('hidden');
}

function lockBodyScroll() {
    document.body.classList.add('overflow-hidden');
}

function unlockBodyScroll() {
    if (!isProjectModalOpen()) {
        document.body.classList.remove('overflow-hidden');
    }
}

function initGalleryLightbox() {
    const modal = document.querySelector('[data-gallery-lightbox-modal]');
    if (!modal) {
        return;
    }

    const img = modal.querySelector('[data-gallery-lightbox-img]');
    const caption = modal.querySelector('[data-gallery-lightbox-caption]');
    const backdrop = modal.querySelector('[data-gallery-lightbox-backdrop]');
    const closeBtn = modal.querySelector('[data-gallery-lightbox-close]');
    const triggers = document.querySelectorAll('[data-gallery-lightbox-trigger]');

    if (!img || !backdrop || !closeBtn) {
        return;
    }

    let lastFocus = null;
    let isClosing = false;

    const isOpen = () => !modal.hasAttribute('hidden');

    const showModal = () => {
        modal.removeAttribute('hidden');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        lockBodyScroll();
    };

    const hideModal = () => {
        modal.setAttribute('hidden', '');
        modal.classList.add('hidden');
        modal.classList.remove('flex', 'is-open', 'is-closing');
        unlockBodyScroll();
    };

    const resetContent = () => {
        img.removeAttribute('src');
        img.alt = '';

        if (caption) {
            caption.hidden = true;
            caption.textContent = '';
        }
    };

    const restoreFocus = () => {
        if (lastFocus && typeof lastFocus.focus === 'function') {
            lastFocus.focus({ preventScroll: true });
        }
        lastFocus = null;
    };

    const playOpenAnimation = () =>
        new Promise((resolve) => {
            if (prefersReducedMotion()) {
                modal.classList.add('is-open');
                resolve();
                return;
            }

            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    modal.classList.add('is-open');
                    resolve();
                });
            });
        });

    const playCloseAnimation = () =>
        new Promise((resolve) => {
            if (prefersReducedMotion() || !modal.classList.contains('is-open')) {
                resolve();
                return;
            }

            modal.classList.remove('is-open');
            modal.classList.add('is-closing');

            let settled = false;
            const finish = () => {
                if (settled) {
                    return;
                }
                settled = true;
                modal.classList.remove('is-closing');
                resolve();
            };

            backdrop.addEventListener('transitionend', finish, { once: true });
            window.setTimeout(finish, LIGHTBOX_ANIM_MS + 40);
        });

    const open = async (trigger) => {
        if (isClosing) {
            return;
        }

        const src = trigger.dataset.gallerySrc;
        const alt = trigger.dataset.galleryAlt ?? '';
        if (!src) {
            return;
        }

        lastFocus = document.activeElement;
        img.src = src;
        img.alt = alt;

        if (caption) {
            const label = trigger.dataset.galleryCaption ?? alt;
            if (label) {
                caption.textContent = label;
                caption.hidden = false;
            } else {
                caption.hidden = true;
                caption.textContent = '';
            }
        }

        showModal();
        await playOpenAnimation();
        closeBtn.focus({ preventScroll: true });
    };

    const close = async () => {
        if (!isOpen() || isClosing) {
            return;
        }

        isClosing = true;
        await playCloseAnimation();
        hideModal();
        resetContent();
        restoreFocus();
        isClosing = false;
    };

    triggers.forEach((trigger) => {
        trigger.addEventListener('click', () => open(trigger));
    });

    closeBtn.addEventListener('click', () => close());
    backdrop.addEventListener('click', () => close());

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && isOpen() && !isClosing) {
            event.preventDefault();
            close();
        }
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initGalleryLightbox, { once: true });
} else {
    initGalleryLightbox();
}
