/**
 * Carrossel horizontal arrastável (pointer = mouse + touch).
 * Direção horizontal só após limiar (dx > dy): evita travar scroll vertical no mobile.
 * Foco visual: card com centro mais próximo ao centro do viewport do scroller = ativo.
 */

const FOCUS_ACTIVE = [
    'scale-100',
    'opacity-100',
    'z-10',
    'blur-none',
    'shadow-xl',
    'shadow-black/40',
    'ring-1',
    'ring-[#C8A96A]/20',
];

const FOCUS_INACTIVE = ['scale-95', 'opacity-50', 'z-0', 'blur-[0.5px]'];

function setDepoimentoCardFocus(card, isActive) {
    if (isActive) {
        FOCUS_INACTIVE.forEach((c) => card.classList.remove(c));
        FOCUS_ACTIVE.forEach((c) => card.classList.add(c));
        card.setAttribute('aria-current', 'true');
    } else {
        FOCUS_ACTIVE.forEach((c) => card.classList.remove(c));
        FOCUS_INACTIVE.forEach((c) => card.classList.add(c));
        card.removeAttribute('aria-current');
    }
}

/** Define ativo = menor distância entre centro do card e centro horizontal do scroller. */
function updateDepoimentosFocus(scroller) {
    const cards = scroller.querySelectorAll('[data-depoimento-card]');
    if (!cards.length) {
        return;
    }

    const rect = scroller.getBoundingClientRect();
    const midX = rect.left + rect.width / 2;

    let bestIdx = 0;
    let bestDist = Infinity;

    cards.forEach((card, i) => {
        const cr = card.getBoundingClientRect();
        const cardMidX = cr.left + cr.width / 2;
        const d = Math.abs(cardMidX - midX);
        if (d < bestDist) {
            bestDist = d;
            bestIdx = i;
        }
    });

    cards.forEach((card, i) => {
        setDepoimentoCardFocus(card, i === bestIdx);
    });
}

function initDepoimentosCarousel() {
    const scroller = document.querySelector('[data-depoimentos-carousel]');
    if (!scroller) {
        return;
    }

    let rafFocus = null;
    const scheduleFocusUpdate = () => {
        if (rafFocus != null) {
            return;
        }
        rafFocus = requestAnimationFrame(() => {
            rafFocus = null;
            updateDepoimentosFocus(scroller);
        });
    };

    scroller.addEventListener('scroll', scheduleFocusUpdate, { passive: true });
    window.addEventListener('resize', scheduleFocusUpdate, { passive: true });
    scheduleFocusUpdate();

    let active = false;
    let dragHorizontal = false;
    let startX = 0;
    let startY = 0;
    let scrollLeft0 = 0;
    let capturedPointerId = null;

    const AXIS_THRESHOLD = 8;
    const AXIS_DOMINANCE = 6;

    const endDrag = () => {
        active = false;
        dragHorizontal = false;
        scroller.classList.remove('cursor-grabbing', 'select-none');
        scroller.classList.add('cursor-grab');
        scroller.style.scrollSnapType = '';
        if (capturedPointerId != null && scroller.releasePointerCapture) {
            try {
                scroller.releasePointerCapture(capturedPointerId);
            } catch {
                /* ignore */
            }
            capturedPointerId = null;
        }
        scheduleFocusUpdate();
    };

    scroller.classList.add('cursor-grab');

    scroller.addEventListener(
        'pointerdown',
        (e) => {
            if (e.button !== 0 && e.pointerType === 'mouse') {
                return;
            }
            active = true;
            dragHorizontal = false;
            startX = e.clientX;
            startY = e.clientY;
            scrollLeft0 = scroller.scrollLeft;
            scroller.classList.add('cursor-grabbing');
            scroller.classList.remove('cursor-grab');
            try {
                scroller.setPointerCapture(e.pointerId);
                capturedPointerId = e.pointerId;
            } catch {
                capturedPointerId = null;
            }
        },
        { passive: true },
    );

    scroller.addEventListener(
        'pointermove',
        (e) => {
            if (!active) {
                return;
            }

            const dx = e.clientX - startX;
            const dy = e.clientY - startY;

            if (!dragHorizontal) {
                if (Math.abs(dx) > AXIS_THRESHOLD && Math.abs(dx) > Math.abs(dy) + AXIS_DOMINANCE) {
                    dragHorizontal = true;
                    scroller.style.scrollSnapType = 'none';
                    scroller.classList.add('select-none');
                } else if (Math.abs(dy) > AXIS_THRESHOLD && Math.abs(dy) > Math.abs(dx) + AXIS_DOMINANCE) {
                    endDrag();
                    return;
                } else {
                    return;
                }
            }

            e.preventDefault();
            scroller.scrollLeft = scrollLeft0 - dx;
            scheduleFocusUpdate();
        },
        { passive: false },
    );

    const onRelease = () => endDrag();

    scroller.addEventListener('pointerup', onRelease);
    scroller.addEventListener('pointercancel', onRelease);
    scroller.addEventListener('lostpointercapture', onRelease);
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initDepoimentosCarousel, { once: true });
} else {
    initDepoimentosCarousel();
}
