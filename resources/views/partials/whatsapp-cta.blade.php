@props([
    'message' => null,
    'label' => 'Agendar atendimento pelo WhatsApp',
    'class' => 'md-btn-whatsapp w-full rounded-2xl px-7 py-3.5 sm:w-auto',
    'text' => null,
])

@php
    $href = wa_url($message);
    $visibleText = $text ?? $label;
@endphp

<a href="{{ $href }}" target="_blank" rel="noopener noreferrer" class="{{ $class }}"
    aria-label="{{ $label }}">
    <i class="fa-brands fa-whatsapp text-lg text-white" aria-hidden="true"></i>
    {{ $visibleText }}
</a>
