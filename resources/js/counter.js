/**
 * Contadores animados (0 → valor) com IntersectionObserver.
 * - data-counter: número final (inteiro)
 * - dispara uma vez ao entrar na viewport; sem setInterval
 */

const DURATION_MS = 1250;

function easeOutCubic(t) {
    return 1 - (1 - t) ** 3;
}

function animateCounter(el) {
    const raw = el.dataset.counter;
    const target = Number.parseInt(raw, 10);
    if (!Number.isFinite(target) || target < 0) {
        return;
    }

    const start = performance.now();

    const tick = (now) => {
        const linearT = Math.min((now - start) / DURATION_MS, 1);
        const eased = easeOutCubic(linearT);
        const current = Math.round(eased * target);
        el.textContent = String(current);

        if (linearT < 1) {
            requestAnimationFrame(tick);
        } else {
            el.textContent = String(target);
        }
    };

    requestAnimationFrame(tick);
}

function initCounters() {
    const nodes = document.querySelectorAll('[data-counter]:not([data-counter-done])');

    const startOne = (el) => {
        if (el.dataset.counterDone === '1') {
            return;
        }
        el.dataset.counterDone = '1';
        animateCounter(el);
    };

    if (!('IntersectionObserver' in window)) {
        nodes.forEach(startOne);
        return;
    }

    const io = new IntersectionObserver(
        (entries, observer) => {
            for (const entry of entries) {
                if (!entry.isIntersecting) {
                    continue;
                }
                const el = entry.target;
                startOne(el);
                observer.unobserve(el);
            }
        },
        { root: null, rootMargin: '0px 0px -8% 0px', threshold: 0.15 },
    );

    nodes.forEach((el) => io.observe(el));
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCounters, { once: true });
} else {
    initCounters();
}
