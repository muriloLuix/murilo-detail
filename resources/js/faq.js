/**
 * Accordion FAQ: só um painel aberto; altura via maxHeight + scrollHeight (transição CSS).
 */

function setPanelHeight(panel, open) {
    const inner = panel.querySelector('[data-faq-panel-inner]');
    if (!inner) {
        return;
    }
    if (open) {
        panel.style.maxHeight = `${inner.scrollHeight}px`;
    } else {
        panel.style.maxHeight = '0px';
    }
}

function closeItem(item) {
    const btn = item.querySelector('[data-faq-trigger]');
    const panel = item.querySelector('[data-faq-panel]');
    const icon = item.querySelector('[data-faq-icon]');
    if (!btn || !panel) {
        return;
    }
    item.classList.remove('is-open');
    btn.setAttribute('aria-expanded', 'false');
    setPanelHeight(panel, false);
    icon?.classList.remove('rotate-180');
}

function openItem(item) {
    const btn = item.querySelector('[data-faq-trigger]');
    const panel = item.querySelector('[data-faq-panel]');
    const icon = item.querySelector('[data-faq-icon]');
    if (!btn || !panel) {
        return;
    }
    item.classList.add('is-open');
    btn.setAttribute('aria-expanded', 'true');
    setPanelHeight(panel, true);
    icon?.classList.add('rotate-180');
}

function initFaqAccordion() {
    const root = document.querySelector('[data-faq-root]');
    if (!root) {
        return;
    }

    const items = [...root.querySelectorAll('[data-faq-item]')];

    const closeAll = () => {
        items.forEach(closeItem);
    };

    items.forEach((item) => {
        const btn = item.querySelector('[data-faq-trigger]');
        const panel = item.querySelector('[data-faq-panel]');
        if (!btn || !panel) {
            return;
        }

        panel.style.maxHeight = '0px';

        btn.addEventListener('click', () => {
            const wasOpen = item.classList.contains('is-open');
            closeAll();
            if (!wasOpen) {
                openItem(item);
            }
        });
    });

    const onResize = () => {
        const open = root.querySelector('[data-faq-item].is-open [data-faq-panel]');
        if (open) {
            setPanelHeight(open, true);
        }
    };

    window.addEventListener('resize', onResize, { passive: true });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initFaqAccordion, { once: true });
} else {
    initFaqAccordion();
}
