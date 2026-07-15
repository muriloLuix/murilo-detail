/**
 * Galeria por “pastas” de projeto (veículo): abre modal com antes/depois do carro.
 */

const PROJECT_ANIM_MS = 480;

function prefersReducedMotion() {
    return window.matchMedia?.('(prefers-reduced-motion: reduce)')?.matches ?? false;
}

function isLightboxOpen() {
    const lightbox = document.querySelector('[data-gallery-lightbox-modal]');
    return lightbox && !lightbox.hasAttribute('hidden');
}

function lockBodyScroll() {
    document.body.classList.add('overflow-hidden');
}

function unlockBodyScroll() {
    if (!isLightboxOpen()) {
        document.body.classList.remove('overflow-hidden');
    }
}

function initGalleryProjects() {
    const modal = document.querySelector('[data-gallery-project-modal]');
    if (!modal) {
        return;
    }

    const backdrop = modal.querySelector('[data-gallery-project-backdrop]');
    const panel = modal.querySelector('[data-gallery-project-panel]');
    const closeBtn = modal.querySelector('[data-gallery-project-close]');
    const titleEl = modal.querySelector('[data-gallery-project-title]');
    const openers = document.querySelectorAll('[data-gallery-project-open]');
    const contents = modal.querySelectorAll('[data-gallery-project-content]');

    if (!backdrop || !panel || !closeBtn || !titleEl || openers.length === 0) {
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
        contents.forEach((block) => block.setAttribute('hidden', ''));
        modal.querySelectorAll('video').forEach((video) => {
            video.pause();
            video.currentTime = 0;
        });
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
            window.setTimeout(finish, PROJECT_ANIM_MS + 40);
        });

    const open = async (opener) => {
        if (isClosing) {
            return;
        }

        const projectId = opener.dataset.projectId;
        const target = modal.querySelector(`[data-gallery-project-content][data-project-id="${projectId}"]`);
        if (!target) {
            return;
        }

        const folderName = opener.dataset.projectName ?? 'Projeto';

        lastFocus = document.activeElement;
        titleEl.textContent = folderName;

        contents.forEach((block) => {
            const show = block === target;
            if (show) {
                block.removeAttribute('hidden');
            } else {
                block.setAttribute('hidden', '');
            }
        });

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
        restoreFocus();
        isClosing = false;
    };

    openers.forEach((opener) => {
        opener.addEventListener('click', () => open(opener));
    });

    closeBtn.addEventListener('click', () => close());
    backdrop.addEventListener('click', () => close());

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape' || !isOpen() || isClosing || isLightboxOpen()) {
            return;
        }
        event.preventDefault();
        close();
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initGalleryProjects, { once: true });
} else {
    initGalleryProjects();
}
