<?php

namespace Tests\Feature;

use Tests\TestCase;

class SeoPagesTest extends TestCase
{
    public function test_home_page_has_seo_basics(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Murilo Detail | Estética Automotiva no Novo Mundo, Curitiba', false);
        $response->assertSee('Estética Automotiva no', false);
        $response->assertSee('application/ld+json', false);
        $response->assertSee('"@type":"AutoWash"', false);
    }

    public function test_service_pages_are_reachable(): void
    {
        $slugs = [
            'lavagem-detalhada-curitiba',
            'higienizacao-interna-curitiba',
            'protecao-pintura-automotiva-curitiba',
            'limpeza-motor-curitiba',
        ];

        foreach ($slugs as $slug) {
            $response = $this->get('/servicos/'.$slug);
            $response->assertOk();
            $response->assertSee('<h1', false);
            $response->assertSee('Agendar atendimento pelo WhatsApp', false);
        }
    }

    public function test_unknown_service_returns_404(): void
    {
        $this->get('/servicos/servico-inexistente')->assertNotFound();
    }

    public function test_sitemap_includes_service_urls(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $response->assertSee('/servicos/lavagem-detalhada-curitiba', false);
        $response->assertSee('/servicos/higienizacao-interna-curitiba', false);
    }

    public function test_robots_txt_points_to_sitemap(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertOk();
        $response->assertSee('Sitemap:', false);
        $response->assertSee('/sitemap.xml', false);
        $response->assertSee('Allow: /', false);
    }

    public function test_public_pages_respond_successfully(): void
    {
        foreach (['/', '/servicos', '/sobre', '/contato', '/politicas-de-atendimento'] as $path) {
            $this->get($path)->assertOk();
        }
    }
}
