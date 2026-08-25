<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Protege a consolidação do domínio canônico e a hierarquia declarada ao Google.
 *
 * Motivo: o site já foi indexado em hosts diferentes (www / sem www / http), o que
 * fez o Google exibir páginas soltas em vez de um resultado principal. Uma regressão
 * aqui é silenciosa — o site continua funcionando e o SEO degrada sem aviso.
 */
class CanonicalUrlTest extends TestCase
{
    public function test_www_is_redirected_to_the_canonical_host(): void
    {
        config(['business.site_url' => 'https://murilodetail.com.br']);

        $this->get('https://www.murilodetail.com.br/servicos')
            ->assertRedirect('https://murilodetail.com.br/servicos');
    }

    public function test_redirect_to_canonical_host_is_permanent(): void
    {
        config(['business.site_url' => 'https://murilodetail.com.br']);

        $this->get('https://www.murilodetail.com.br/')->assertStatus(301);
    }

    public function test_request_already_on_canonical_host_is_not_redirected(): void
    {
        config(['business.site_url' => 'https://murilodetail.com.br']);

        $this->get('https://murilodetail.com.br/servicos')->assertOk();
    }

    /** Sem domínio real configurado (dev/local), o middleware não pode interferir. */
    public function test_localhost_is_never_redirected(): void
    {
        config(['business.site_url' => 'http://localhost']);

        $this->get('http://localhost/servicos')->assertOk();
    }

    /** Redirecionar POST descartaria o corpo da requisição (formulário de contato). */
    public function test_post_requests_are_not_redirected(): void
    {
        config(['business.site_url' => 'https://murilodetail.com.br']);

        $response = $this->post('https://www.murilodetail.com.br/contato', [
            'nome' => 'Teste',
            'mensagem' => 'Mensagem de teste do formulário de contato.',
        ]);

        // 302 = back() do controller (formulário processado).
        // 301 significaria que o middleware engoliu o POST e perdeu o corpo.
        $response->assertStatus(302);
        $response->assertSessionHas('contato_ok');
    }

    public function test_internal_pages_declare_a_breadcrumb_back_to_home(): void
    {
        foreach (['/servicos', '/sobre', '/contato', '/politicas-de-atendimento'] as $path) {
            $response = $this->get($path);

            $response->assertOk();
            $response->assertSee('"@type":"BreadcrumbList"', false);
            $response->assertSee('"@type":"WebPage"', false);
        }
    }

    public function test_service_pages_declare_breadcrumb_and_service_schema(): void
    {
        $response = $this->get('/servicos/limpeza-motor-curitiba');

        $response->assertOk();
        $response->assertSee('"@type":"BreadcrumbList"', false);
        $response->assertSee('"@type":"Service"', false);
    }

    public function test_every_public_page_has_exactly_one_canonical_tag(): void
    {
        $paths = [
            '/',
            '/servicos',
            '/servicos/lavagem-detalhada-curitiba',
            '/sobre',
            '/contato',
            '/politicas-de-atendimento',
        ];

        foreach ($paths as $path) {
            $html = $this->get($path)->assertOk()->getContent();

            $this->assertSame(
                1,
                substr_count($html, 'rel="canonical"'),
                "A página {$path} deve declarar exatamente um canonical."
            );
        }
    }

    /** /servicos e /servicos/ precisam gerar o mesmo canonical, senão viram URLs concorrentes. */
    public function test_trailing_slash_does_not_create_a_second_canonical_url(): void
    {
        config(['business.site_url' => 'https://murilodetail.com.br']);

        $this->assertSame(absolute_url('/servicos'), absolute_url('/servicos/'));
        $this->assertSame('https://murilodetail.com.br/servicos', absolute_url('/servicos/'));
        $this->assertSame('https://murilodetail.com.br/', absolute_url('/'));
    }
}
