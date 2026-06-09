import './bootstrap';
import './counter';
import './carousel';
import './faq';
import './gallery-lightbox';
import './gallery-projects';
import { initPhoneMask } from './phone-mask';

import AOS from 'aos';
import 'aos/dist/aos.css';

function initPageReveal() {
  const reducedMotion =
    window.matchMedia?.('(prefers-reduced-motion: reduce)')?.matches ?? false;
  if (reducedMotion) return;

  // Fade-in da página ao carregar/trocar de rota (multi-page).
  // O body começa com opacity-0 via Tailwind no layout.
  requestAnimationFrame(() => {
    document.body?.classList?.add('opacity-100');
  });
}

function initAos() {
  // Compatibilidade ESM/UMD: em alguns bundlers o objeto vem em `default`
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

  // Força a primeira avaliação sem depender do usuário rolar.
  // Alguns cenários (fontes/imagens/paint) fazem o AOS “acordar” só no 1º scroll.
  const kick = () => {
    aos.refreshHard();
    window.dispatchEvent(new Event('scroll'));
  };

  // 2 RAFs dão tempo do layout estabilizar (fonts/paint) antes do cálculo final.
  requestAnimationFrame(() => {
    kick();
    requestAnimationFrame(kick);
  });

  // Garante que imagens/carrossel não “quebrem” o cálculo das animações
  window.addEventListener(
    'load',
    () => {
      aos.refreshHard();
    },
    { once: true },
  );
}

if (document.readyState === 'loading') {
  document.addEventListener(
    'DOMContentLoaded',
    () => {
      initPageReveal();
      initAos();
      initPhoneMask();
    },
    { once: true },
  );
} else {
  initPageReveal();
  initAos();
  initPhoneMask();
}
