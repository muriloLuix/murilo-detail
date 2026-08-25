{{-- Lista <ol> do breadcrumb. Usada por partials/breadcrumb nas duas variantes. --}}
<ol class="flex flex-wrap items-center gap-1.5 text-sm text-md-text-muted" role="list">
    @foreach ($items as $index => $item)
        <li class="inline-flex items-center gap-1.5">
            @if ($index > 0)
                <span class="text-md-border" aria-hidden="true">/</span>
            @endif
            @if (! empty($item['url']) && ! $loop->last)
                <a href="{{ $item['url'] }}"
                    class="transition-colors hover:text-md-gold-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-md-gold/50">
                    {{ $item['label'] }}
                </a>
            @else
                <span class="font-medium text-md-text" aria-current="page">{{ $item['label'] }}</span>
            @endif
        </li>
    @endforeach
</ol>
