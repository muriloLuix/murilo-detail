<?php

if (! function_exists('business')) {
    function business(?string $key = null, mixed $default = null): mixed
    {
        if ($key === null) {
            return config('business');
        }

        return config('business.'.$key, $default);
    }
}

if (! function_exists('wa_url')) {
    function wa_url(?string $message = null): string
    {
        $number = (string) business('whatsapp_number', '5541987933560');
        $base = 'https://wa.me/'.$number;

        if ($message === null || $message === '') {
            $message = (string) business(
                'whatsapp_default_message',
                'Olá! Encontrei a Murilo Detail pelo Google e gostaria de mais informações.'
            );
        }

        return $base.'?text='.rawurlencode($message);
    }
}

if (! function_exists('seo_services')) {
    /**
     * @return ($slug is null ? array<string, array<string, mixed>> : array<string, mixed>|null)
     */
    function seo_services(?string $slug = null): ?array
    {
        /** @var array<string, array<string, mixed>> $all */
        $all = config('seo-services', []);

        if ($slug === null) {
            return $all;
        }

        return $all[$slug] ?? null;
    }
}

if (! function_exists('absolute_url')) {
    function absolute_url(string $path = '/'): string
    {
        $site = rtrim((string) business('site_url', config('app.url')), '/');
        $path = '/'.ltrim($path, '/');

        // Normaliza barra final: /servicos/ e /servicos devem gerar o MESMO
        // canonical, senão o Google enxerga duas URLs para a mesma página.
        $path = $path === '/' ? '/' : rtrim($path, '/');

        if ($path === '/') {
            return $site.'/';
        }

        return $site.$path;
    }
}

if (! function_exists('wa_base')) {
    /** Prefixo para concatenar mensagem já encoded (compatível com rawurlencode nas views). */
    function wa_base(): string
    {
        return 'https://wa.me/'.business('whatsapp_number', '5541987933560').'?text=';
    }
}

if (! function_exists('business_asset_url')) {
    function business_asset_url(string $path): string
    {
        $site = rtrim((string) business('site_url', config('app.url')), '/');
        $path = ltrim($path, '/');

        return $site.'/'.$path;
    }
}

if (! function_exists('quote_vehicle_price_map')) {
    /**
     * Mapa pacote → tipo de veículo → preço numérico (apenas preços cadastrados).
     *
     * @return array<string, array{id: string, name: string, prices: array<string, int|null>}>
     */
    function quote_vehicle_price_map(): array
    {
        $packages = config('pricing.packages', []);
        $map = [];

        foreach ($packages as $package) {
            $prices = [
                'hatch' => null,
                'sedan' => null,
                'suv' => null,
                'pickup' => null,
                'large' => null,
            ];

            foreach ($package['precos'] ?? [] as $preco) {
                $label = mb_strtolower((string) ($preco['label'] ?? ''));
                $valor = isset($preco['valor']) ? (int) $preco['valor'] : null;

                if (str_contains($label, 'sed')) {
                    $prices['sedan'] = $valor;
                } elseif (str_contains($label, 'suv')) {
                    $prices['suv'] = $valor;
                }
            }

            $map[$package['id']] = [
                'id' => $package['id'],
                'name' => $package['nome'],
                'prices' => $prices,
            ];
        }

        return $map;
    }
}

if (! function_exists('array_filter_null')) {
    /** Remove chaves com valor null/string vazia de um array associativo (para JSON-LD). */
    function array_filter_null(array $data): array
    {
        $out = [];
        foreach ($data as $key => $value) {
            if ($value === null || $value === '') {
                continue;
            }
            if (is_array($value)) {
                if (array_is_list($value)) {
                    $out[$key] = array_values(array_filter(
                        $value,
                        fn ($v) => $v !== null && $v !== ''
                    ));
                } else {
                    $filtered = array_filter_null($value);
                    if ($filtered !== []) {
                        $out[$key] = $filtered;
                    }
                }

                continue;
            }
            $out[$key] = $value;
        }

        return $out;
    }
}
