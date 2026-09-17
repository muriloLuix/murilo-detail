<?php

return [

    'disclaimer' => 'Valores válidos para veículos em condição normal de uso. Veículos excessivamente sujos poderão ter acréscimo mediante avaliação.',

    'packages' => [
        [
            'id' => 'pacote-essencial',
            'nome' => 'Pacote Essencial',
            'destaque' => false,
            'imagem' => 'images/servicos/pacoteEssencial.webp',
            'subtitulo' => 'Manutenção prática para o dia a dia com visual limpo e acabamento bem feito.',
            'precos' => [
                ['label' => 'Sedã', 'valor' => 100],
                ['label' => 'SUV', 'valor' => 130],
            ],
            'inclui' => [
                'Pré-lavagem',
                'Aplicação de snow foam',
                'Lavagem externa completa',
                'Limpeza de rodas e pneus',
                'Aspiração interna',
                'Limpeza básica de painel e console',
                'Limpeza dos vidros',
                'Aplicação de cera líquida',
                'Pretinho nos pneus',
                'Aromatização leve',
            ],
            'rodape_ideal' => 'Ideal para manutenção e limpeza do dia a dia.',
            'rodape_tempo' => 'Tempo médio: 1h30 a 3h',
            'wa_msg' => 'Oi! Quero agendar o Pacote Essencial. Meu carro: ____. (Sedã ou SUV?)',
        ],
        [
            'id' => 'pacote-completo',
            'nome' => 'Pacote Completo',
            'destaque' => true,
            'badge' => 'Mais escolhido',
            'imagem' => 'images/servicos/pacoteCompleto.webp',
            'subtitulo' => 'Detalhamento interno mais profundo com acabamento superior e atenção aos detalhes.',
            'precos' => [
                ['label' => 'Sedã', 'valor' => 180],
                ['label' => 'SUV', 'valor' => 230],
            ],
            'inclui' => [
                'Tudo do Pacote Essencial',
                'Limpeza detalhada interna',
                'Limpeza de portas e laterais',
                'Limpeza refinada de painel, volante e console',
                'Limpeza de saídas de ar',
                'Limpeza detalhada de cantos',
                'Acabamento interno premium',
                'Atenção extra aos detalhes',
            ],
            'rodape_ideal' => 'Ideal para quem quer aparência renovada e acabamento acima da média.',
            'rodape_tempo' => 'Tempo médio: 3h a 5h',
            'wa_msg' => 'Oi! Quero agendar o Pacote Completo. Meu carro: ____. (Sedã ou SUV?)',
        ],
        [
            'id' => 'pacote-premium',
            'nome' => 'Pacote Premium',
            'destaque' => false,
            'imagem' => 'images/servicos/pacotePremium.webp',
            'subtitulo' => 'Mais tempo de serviço, acabamento refinado e foco total nos detalhes do veículo.',
            'precos' => [
                ['label' => 'Sedã', 'valor' => 280],
                ['label' => 'SUV', 'valor' => 350],
            ],
            'inclui' => [
                'Tudo do Pacote Completo',
                'Limpeza profunda de emblemas e frestas',
                'Limpeza refinada de rodas',
                'Tratamento mais completo de pneus e plásticos',
                'Finalização premium',
                'Maior nível de detalhamento visual',
                'Atenção minuciosa em acabamento',
            ],
            'rodape_ideal' => 'Ideal para clientes exigentes e veículos que precisam de atenção especial.',
            'rodape_tempo' => 'Tempo: sob avaliação',
            'wa_msg' => 'Oi! Quero agendar o Pacote Premium. Meu carro: ____. (Sedã ou SUV?)',
        ],
    ],

    'adicionais' => [
        ['nome' => 'Higienização de bancos', 'valor' => 'a partir de R$ 80', 'slug' => 'higienizacao-interna-curitiba'],
        ['nome' => 'Remoção de pelos', 'valor' => 'a partir de R$ 40', 'slug' => 'higienizacao-interna-curitiba'],
        ['nome' => 'Hidratação de couro', 'valor' => 'a partir de R$ 50', 'slug' => 'higienizacao-interna-curitiba'],
        ['nome' => 'Lavagem de motor', 'valor' => 'a partir de R$ 50', 'slug' => 'limpeza-motor-curitiba'],
        ['nome' => 'Cristalização de para-brisa', 'valor' => 'a partir de R$ 40', 'slug' => 'protecao-pintura-automotiva-curitiba'],
        ['nome' => 'Busca e entrega do veículo', 'valor' => 'conforme a região'],
    ],

];
