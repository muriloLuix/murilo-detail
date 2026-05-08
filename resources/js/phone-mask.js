function formatBrPhone(value) {
  const digits = String(value ?? '').replace(/\D/g, '').slice(0, 11);
  const ddd = digits.slice(0, 2);
  const rest = digits.slice(2);

  // Sem DDD completo ainda.
  if (ddd.length < 2) return digits;

  // Celular (9 dígitos) vs fixo (8 dígitos).
  const isMobile = rest.length > 8;
  const first = isMobile ? rest.slice(0, 5) : rest.slice(0, 4);
  const second = isMobile ? rest.slice(5, 9) : rest.slice(4, 8);

  if (!rest.length) return `(${ddd})`;
  if (!second.length) return `(${ddd}) ${first}`;
  return `(${ddd}) ${first}-${second}`;
}

export function initPhoneMask() {
  const inputs = document.querySelectorAll('input[data-phone-mask]');
  if (!inputs.length) return;

  inputs.forEach((input) => {
    const el = input;

    const apply = () => {
      const formatted = formatBrPhone(el.value);
      el.value = formatted;
    };

    // Normaliza valor inicial (ex: retorno com old()).
    apply();

    el.addEventListener('input', apply);
    el.addEventListener('blur', apply);
  });
}

