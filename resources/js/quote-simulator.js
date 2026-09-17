/**
 * Simulador de orçamento — validação, resumo e link WhatsApp (sem envio ao servidor).
 */

const money = new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' });

function readConfig(root) {
  const el = root.querySelector('[data-quote-config]');
  if (!el) return null;
  try {
    return JSON.parse(el.textContent);
  } catch {
    return null;
  }
}

function getSelectedExtras(form) {
  return [...form.querySelectorAll('[data-quote-extra]:checked')].map((input) => ({
    name: input.value,
    valueLabel: input.dataset.extraValue || '',
  }));
}

function packagePrice(config, packageId, vehicleType) {
  const pkg = config.packages?.[packageId];
  if (!pkg) return null;
  const price = pkg.prices?.[vehicleType];
  return typeof price === 'number' ? price : null;
}

function formatEstimate(price) {
  if (price === null || price === undefined) {
    return { text: 'Sob avaliação', prefix: '' };
  }
  return { text: money.format(price), prefix: 'A partir de ' };
}

function buildMessage(data) {
  const extras =
    data.extras.length > 0
      ? data.extras.map((e) => `${e.name} (${e.valueLabel})`).join('; ')
      : 'Nenhum';

  const locationDetail =
    data.location === 'delivery'
      ? `${data.bairro || '—'} / ${data.cidade || '—'}`
      : '—';

  const estimateLine =
    data.estimatePrice !== null
      ? `A partir de ${money.format(data.estimatePrice)}`
      : 'Sob avaliação';

  return [
    'Olá! Fiz uma simulação de orçamento pelo site da Murilo Detail.',
    '',
    `Nome: ${data.nome}`,
    `Veículo: ${data.modelo}`,
    `Tipo: ${data.vehicleLabel}`,
    `Serviço: ${data.packageName}`,
    `Estado do veículo: ${data.conditionLabel}`,
    `Adicionais: ${extras}`,
    `Local de atendimento: ${data.locationLabel}`,
    `Bairro/cidade: ${locationDetail}`,
    `Estimativa apresentada no site: ${estimateLine}`,
    `Observações: ${data.observacoes || '—'}`,
    '',
    'Gostaria de confirmar o orçamento e verificar os horários disponíveis.',
  ].join('\n');
}

function setError(form, fieldName, message) {
  const field = form.querySelector(`[data-quote-field="${fieldName}"]`);
  const errorEl =
    form.querySelector(`[data-quote-error="${fieldName}"]`) ||
    field?.closest('div, fieldset')?.querySelector('[data-quote-error]');

  if (errorEl) {
    if (message) {
      errorEl.textContent = message;
      errorEl.classList.remove('hidden');
    } else {
      errorEl.textContent = '';
      errorEl.classList.add('hidden');
    }
  }
}

function clearErrors(form) {
  form.querySelectorAll('[data-quote-error]').forEach((el) => {
    el.textContent = '';
    el.classList.add('hidden');
  });
}

function validate(form) {
  clearErrors(form);
  const nome = form.querySelector('[data-quote-field="nome"]')?.value?.trim() || '';
  const modelo = form.querySelector('[data-quote-field="modelo"]')?.value?.trim() || '';
  const packageId = form.querySelector('[data-quote-field="package"]')?.value || '';
  const vehicleType = form.querySelector('[data-quote-field="vehicle_type"]:checked')?.value || '';
  const condition = form.querySelector('[data-quote-field="condition"]:checked')?.value || '';
  const location = form.querySelector('[data-quote-field="location"]:checked')?.value || '';

  let firstInvalid = null;

  if (!nome) {
    setError(form, 'nome', 'Informe seu nome.');
    firstInvalid ??= form.querySelector('[data-quote-field="nome"]');
  }
  if (!modelo) {
    setError(form, 'modelo', 'Informe o modelo do veículo.');
    firstInvalid ??= form.querySelector('[data-quote-field="modelo"]');
  }
  if (!vehicleType) {
    setError(form, 'vehicle_type', 'Selecione o tipo de veículo.');
    firstInvalid ??= form.querySelector('[data-quote-field="vehicle_type"]');
  }
  if (!packageId) {
    setError(form, 'package', 'Selecione um pacote.');
    firstInvalid ??= form.querySelector('[data-quote-field="package"]');
  }
  if (!condition) {
    firstInvalid ??= form.querySelector('[data-quote-field="condition"]');
  }
  if (!location) {
    firstInvalid ??= form.querySelector('[data-quote-field="location"]');
  }

  if (location === 'delivery') {
    const bairro = form.querySelector('[data-quote-field="bairro"]')?.value?.trim() || '';
    const cidade = form.querySelector('[data-quote-field="cidade"]')?.value?.trim() || '';
    if (!bairro) {
      setError(form, 'bairro', 'Informe o bairro.');
      firstInvalid ??= form.querySelector('[data-quote-field="bairro"]');
    }
    if (!cidade) {
      setError(form, 'cidade', 'Informe a cidade.');
      firstInvalid ??= form.querySelector('[data-quote-field="cidade"]');
    }
  }

  return { ok: !firstInvalid, firstInvalid };
}

function collect(form, config) {
  const packageId = form.querySelector('[data-quote-field="package"]')?.value || '';
  const vehicleType = form.querySelector('[data-quote-field="vehicle_type"]:checked')?.value || '';
  const condition = form.querySelector('[data-quote-field="condition"]:checked')?.value || '';
  const location = form.querySelector('[data-quote-field="location"]:checked')?.value || '';
  const pkg = config.packages?.[packageId];
  const estimatePrice = packagePrice(config, packageId, vehicleType);

  return {
    nome: form.querySelector('[data-quote-field="nome"]')?.value?.trim() || '',
    modelo: form.querySelector('[data-quote-field="modelo"]')?.value?.trim() || '',
    vehicleType,
    vehicleLabel: config.vehicleLabels?.[vehicleType] || vehicleType,
    packageId,
    packageName: pkg?.name || '',
    condition,
    conditionLabel: config.conditionLabels?.[condition] || condition,
    location,
    locationLabel: config.locationLabels?.[location] || location,
    bairro: form.querySelector('[data-quote-field="bairro"]')?.value?.trim() || '',
    cidade: form.querySelector('[data-quote-field="cidade"]')?.value?.trim() || '',
    observacoes: form.querySelector('[data-quote-field="observacoes"]')?.value?.trim() || '',
    extras: getSelectedExtras(form),
    estimatePrice,
  };
}

function renderSummary(root, data) {
  const list = root.querySelector('[data-quote-summary-list]');
  const estimateEl = root.querySelector('[data-summary-estimate]');
  const waBtn = root.querySelector('[data-quote-wa]');
  if (!list || !estimateEl || !waBtn) return;

  const rows = [
    ['Nome', data.nome],
    ['Veículo', data.modelo],
    ['Tipo', data.vehicleLabel],
    ['Serviço', data.packageName],
    ['Estado', data.conditionLabel],
    [
      'Adicionais',
      data.extras.length ? data.extras.map((e) => e.name).join(', ') : 'Nenhum',
    ],
    ['Local', data.locationLabel],
  ];

  if (data.location === 'delivery') {
    rows.push(['Bairro/cidade', `${data.bairro} / ${data.cidade}`]);
  }

  list.innerHTML = rows
    .map(
      ([label, value]) => `
      <div class="flex justify-between gap-4 border-b border-md-border-light pb-2">
        <dt class="text-md-text-muted">${label}</dt>
        <dd class="max-w-[60%] text-right font-medium text-md-text">${escapeHtml(value)}</dd>
      </div>`,
    )
    .join('');

  const estimate = formatEstimate(data.estimatePrice);
  estimateEl.textContent = estimate.prefix
    ? `${estimate.prefix}${estimate.text}`
    : estimate.text;

  const msg = buildMessage(data);
  const number = root.dataset.waNumber || '';
  waBtn.href = `https://wa.me/${number}?text=${encodeURIComponent(msg)}`;
  waBtn.classList.remove('pointer-events-none', 'opacity-50');
  waBtn.removeAttribute('aria-disabled');
  waBtn.removeAttribute('tabindex');
}

function escapeHtml(str) {
  return String(str)
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;');
}

function updateVehicleHint(root, form, config) {
  const hint = root.querySelector('[data-quote-vehicle-hint]');
  if (!hint) return;
  const vehicleType = form.querySelector('[data-quote-field="vehicle_type"]:checked')?.value || '';
  const packageId = form.querySelector('[data-quote-field="package"]')?.value || '';
  if (!vehicleType || !packageId) {
    hint.textContent = '';
    return;
  }
  const price = packagePrice(config, packageId, vehicleType);
  hint.textContent =
    price === null ? 'Valor sujeito à avaliação para este tipo de veículo.' : '';
}

function toggleDelivery(form) {
  const location = form.querySelector('[data-quote-field="location"]:checked')?.value;
  const box = form.querySelector('[data-quote-delivery-fields]');
  if (!box) return;
  const show = location === 'delivery';
  box.classList.toggle('hidden', !show);
  box.querySelectorAll('input').forEach((input) => {
    input.required = show;
  });
}

export function initQuoteSimulator() {
  const root = document.querySelector('[data-quote-simulator]');
  if (!root) return;

  const form = root.querySelector('[data-quote-form]');
  const config = readConfig(root);
  if (!form || !config) return;

  const sync = () => {
    toggleDelivery(form);
    updateVehicleHint(root, form, config);
  };

  form.addEventListener('change', sync);
  form.addEventListener('input', () => updateVehicleHint(root, form, config));
  sync();

  form.addEventListener('submit', (event) => {
    event.preventDefault();
    const { ok, firstInvalid } = validate(form);
    if (!ok) {
      firstInvalid?.focus({ preventScroll: false });
      return;
    }
    const data = collect(form, config);
    renderSummary(root, data);
  });
}
