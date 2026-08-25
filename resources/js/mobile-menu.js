/**
 * Menu mobile (hambúrguer) do header: painel dropdown com fundo escurecido,
 * ícone que morfa em X e trava de scroll (mesmo padrão dos modais de galeria).
 */

const MENU_ANIM_MS = 300;

function prefersReducedMotion() {
    return window.matchMedia?.('(prefers-reduced-motion: reduce)')?.matches ?? false;
}

function isOtherModalOpen() {
    return ['[data-gallery-project-modal]', '[data-gallery-lightbox-modal]'].some((sel) => {
        const el = document.querySelector(sel);
        return el && !el.hasAttribute('hidden');
    });
}

function lockBodyScroll() {
    document.body.classList.add('overflow-hidden');
}

function unlockBodyScroll() {
    if (!isOtherModalOpen()) {
        document.body.classList.remove('overflow-hidden');
    }
}

function initMobileMenu() {
    const root = document.querySelector('[data-mobile-menu]');
    if (!root) {
        return;
    }

    const toggle = root.querySelector('[data-mobile-menu-toggle]');
    const panel = root.querySelector('[data-mobile-menu-panel]');
    const backdrop = root.querySelector('[data-mobile-menu-backdrop]');

    if (!toggle || !panel || !backdrop) {
        return;
    }

    let isClosing = false;

    const isOpen = () => root.classList.contains('is-open');

    const open = () => {
        if (isOpen() || isClosing) {
            return;
        }

        root.classList.add('is-open');
        panel.removeAttribute('hidden');
        backdrop.removeAttribute('hidden');
        panel.classList.remove('hidden');
        backdrop.classList.remove('hidden');
        toggle.setAttribute('aria-expanded', 'true');
        toggle.setAttribute('aria-label', 'Fechar menu');
        lockBodyScroll();

        const firstLink = panel.querySelector('a');
        const focusFirstLink = () => firstLink?.focus({ preventScroll: true });

        if (prefersReducedMotion()) {
            focusFirstLink();
        } else {
            window.setTimeout(focusFirstLink, MENU_ANIM_MS);
        }
    };

    const close = ({ restoreFocus = true } = {}) => {
        if (!isOpen() || isClosing) {
            return;
        }

        isClosing = true;
        root.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Abrir menu');
        unlockBodyScroll();

        if (restoreFocus) {
            toggle.focus({ preventScroll: true });
        }

        const finish = () => {
            panel.setAttribute('hidden', '');
            backdrop.setAttribute('hidden', '');
            panel.classList.add('hidden');
            backdrop.classList.add('hidden');
            isClosing = false;
        };

        if (prefersReducedMotion()) {
            finish();
        } else {
            window.setTimeout(finish, MENU_ANIM_MS);
        }
    };

    toggle.addEventListener('click', () => {
        if (isOpen()) {
            close();
        } else {
            open();
        }
    });

    backdrop.addEventListener('click', () => close());

    panel.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => close({ restoreFocus: false }));
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && isOpen() && !isClosing) {
            event.preventDefault();
            close();
        }
    });

    // Girou pra desktop (ex.: rotação de tablet) com o menu aberto: fecha sem animação.
    window.addEventListener(
        'resize',
        () => {
            if (window.innerWidth >= 768 && isOpen()) {
                close({ restoreFocus: false });
            }
        },
        { passive: true },
    );
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initMobileMenu, { once: true });
} else {
    initMobileMenu();
}
