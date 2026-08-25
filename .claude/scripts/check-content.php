<?php

/**
 * Valida a integridade dos dados de conteúdo (config/*.php) usados pelas
 * páginas de serviço, pacotes e SEO. Não modifica nada — apenas relata.
 *
 * Uso: php .claude/scripts/check-content.php
 */

require __DIR__.'/../../vendor/autoload.php';

$app = require __DIR__.'/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$errors = [];
$warnings = [];

function publicFileExists(string $relativePath): bool
{
    return is_file(public_path(ltrim($relativePath, '/')));
}

// 1) config/seo-services.php
$services = config('seo-services', []);
$requiredFields = ['slug', 'name', 'short_name', 'title', 'meta_description', 'h1', 'intro', 'benefits', 'how', 'when', 'care', 'area', 'wa_message', 'image', 'image_alt'];

foreach ($services as $key => $service) {
    foreach ($requiredFields as $field) {
        if (! array_key_exists($field, $service)) {
            $errors[] = "seo-services.{$key}: campo obrigatório ausente '{$field}'";
        }
    }

    if (($service['slug'] ?? null) !== $key) {
        $errors[] = "seo-services.{$key}: campo 'slug' ('{$service['slug']}') não bate com a chave do array ('{$key}')";
    }

    foreach ($service['related'] ?? [] as $relatedSlug) {
        if (! isset($services[$relatedSlug])) {
            $errors[] = "seo-services.{$key}: related '{$relatedSlug}' não existe em config/seo-services.php";
        }
    }

    if (! empty($service['image']) && ! publicFileExists($service['image'])) {
        $errors[] = "seo-services.{$key}: imagem '{$service['image']}' não encontrada em public/";
    }
}

// 2) config/pricing.php — pacotes
$packages = config('pricing.packages', []);
foreach ($packages as $package) {
    $id = $package['id'] ?? '(sem id)';
    if (! empty($package['imagem']) && ! publicFileExists($package['imagem'])) {
        $errors[] = "pricing.packages.{$id}: imagem '{$package['imagem']}' não encontrada em public/";
    }
    if (empty($package['precos'])) {
        $warnings[] = "pricing.packages.{$id}: sem preços cadastrados";
    }
}

// 3) config/pricing.php — adicionais (slug deve existir em seo-services quando presente)
$adicionais = config('pricing.adicionais', []);
foreach ($adicionais as $extra) {
    $nome = $extra['nome'] ?? '(sem nome)';
    if (! empty($extra['slug']) && ! isset($services[$extra['slug']])) {
        $errors[] = "pricing.adicionais.{$nome}: slug '{$extra['slug']}' não existe em config/seo-services.php";
    }
}

// 4) config/maintenance-plans.php — forma básica
$plans = config('maintenance-plans', []);
foreach ($plans as $plan) {
    $id = $plan['id'] ?? '(sem id)';
    foreach (['title', 'frequency', 'description', 'benefits', 'whatsapp_message'] as $field) {
        if (! array_key_exists($field, $plan)) {
            $errors[] = "maintenance-plans.{$id}: campo obrigatório ausente '{$field}'";
        }
    }
}

// 5) config/business.php — imagens referenciadas
foreach (['logo_path', 'og_image_path'] as $key) {
    $path = config("business.{$key}");
    if ($path && ! publicFileExists($path)) {
        $errors[] = "business.{$key}: arquivo '{$path}' não encontrado em public/";
    }
}

echo "== Verificação de conteúdo (config/*.php) ==\n\n";

if ($warnings !== []) {
    echo 'Avisos ('.count($warnings)."):\n";
    foreach ($warnings as $w) {
        echo "  - {$w}\n";
    }
    echo "\n";
}

if ($errors === []) {
    echo "OK — nenhum problema encontrado.\n";
    exit(0);
}

echo 'Problemas encontrados ('.count($errors)."):\n";
foreach ($errors as $e) {
    echo "  - {$e}\n";
}

exit(1);
