@props([
    'items' => [],
])

@if (count($items) > 0)
    <nav class="border-b border-md-border-light bg-md-bg-secondary/80" aria-label="Breadcrumb">
        <div class="mx-auto max-w-7xl px-4 py-3 sm:px-6 lg:px-8">
            <ol class="flex flex-wrap items-center gap-1.5 text-sm text-md-text-muted" itemscope
                itemtype="https://schema.org/BreadcrumbList">
                @foreach ($items as $index => $item)
                    <li class="inline-flex items-center gap-1.5" itemprop="itemListElement" itemscope
                        itemtype="https://schema.org/ListItem">
                        @if ($index > 0)
                            <span class="text-md-border" aria-hidden="true">/</span>
                        @endif
                        @if (! empty($item['url']) && ! $loop->last)
                            <a href="{{ $item['url'] }}" itemprop="item"
                                class="transition-colors hover:text-md-gold-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-md-gold/50">
                                <span itemprop="name">{{ $item['label'] }}</span>
                            </a>
                        @else
                            <span itemprop="name" class="font-medium text-md-text" @if ($loop->last) aria-current="page" @endif>
                                {{ $item['label'] }}
                            </span>
                            <link itemprop="item" href="{{ $item['url'] ?? url()->current() }}" />
                        @endif
                        <meta itemprop="position" content="{{ $index + 1 }}" />
                    </li>
                @endforeach
            </ol>
        </div>
    </nav>
@endif
