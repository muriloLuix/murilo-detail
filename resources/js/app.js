import './bootstrap';
import './counter';
import './faq';
import './mobile-menu';
import './gallery-lightbox';
import './gallery-projects';
import { initPhoneMask } from './phone-mask';
import { initQuoteSimulator } from './quote-simulator';
import { initGoogleReviews } from './google-reviews';

import AOS from 'aos';
import 'aos/dist/aos.css';

function initPageReveal() {
  const reducedMotion =
    window.matchMedia?.('(prefers-reduced-motion: reduce)')?.matches ?? false;
  if (reducedMotion) return;

  requestAnimationFrame(() => {
    document.body?.classList?.add('opacity-100');
  });
}

function initAos() {
  const aos = AOS?.default ?? AOS;

  const reducedMotion =
    window.matchMedia?.('(prefers-reduced-motion: reduce)')?.matches ?? false;

  aos.init({
    duration: 650,
    easing: 'ease-out',
    once: true,
    mirror: false,
    offset: 72,
    delay: 0,
    disable: reducedMotion,
  });

  const kick = () => {
    aos.refreshHard();
    window.dispatchEvent(new Event('scroll'));
  };

  requestAnimationFrame(() => {
    kick();
    requestAnimationFrame(kick);
  });

  window.addEventListener(
    'load',
    () => {
      aos.refreshHard();
    },
    { once: true },
  );
}

function boot() {
  initPageReveal();
  initAos();
  initPhoneMask();
  initQuoteSimulator();
  initGoogleReviews();
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', boot, { once: true });
} else {
  boot();
}
