<?php

return [

    [
        'id' => 'monthly',
        'title' => 'Manutenção Mensal',
        'frequency' => '1 atendimento por mês',
        'description' =>
            'Para quem utiliza o carro no dia a dia e deseja realizar uma manutenção completa uma vez por mês.',
        'benefits' => [
            'Um atendimento mensal',
            'Lavagem externa de manutenção',
            'Limpeza interna de manutenção',
            'Limpeza de rodas e pneus',
            'Acabamento final',
            'Agendamento prioritário',
        ],
        'price' => null,
        'featured' => false,
        'badge' => null,
        'whatsapp_message' =>
            'Olá! Vi o Plano Manutenção Mensal no site da Murilo Detail e gostaria de conhecer os valores, os serviços incluídos e os horários disponíveis.',
    ],

    [
        'id' => 'biweekly',
        'title' => 'Cuidado Quinzenal',
        'frequency' => '2 atendimentos por mês',
        'description' =>
            'Para veículos de uso frequente ou clientes que desejam manter o carro limpo com intervalos menores.',
        'benefits' => [
            'Dois atendimentos por mês',
            'Limpeza de manutenção',
            'Cuidados externos e internos',
            'Intervalo reduzido entre os atendimentos',
            'Agendamento organizado antecipadamente',
        ],
        'price' => null,
        'featured' => true,
        'badge' => 'Mais completo',
        'whatsapp_message' =>
            'Olá! Vi o Plano Cuidado Quinzenal no site da Murilo Detail e gostaria de conhecer os valores, os serviços incluídos e os horários disponíveis.',
    ],

    [
        'id' => 'quarterly',
        'title' => 'Proteção Trimestral',
        'frequency' => 'Atendimento periódico',
        'description' =>
            'Para acompanhar periodicamente o estado da pintura, dos vidros e dos acabamentos do veículo.',
        'benefits' => [
            'Atendimento periódico',
            'Avaliação da proteção existente',
            'Lavagem detalhada',
            'Revisão dos acabamentos',
            'Reaplicação de proteção quando necessária e contratada',
        ],
        'price' => null,
        'featured' => false,
        'badge' => null,
        'whatsapp_message' =>
            'Olá! Vi o Plano Proteção Trimestral no site da Murilo Detail e gostaria de conhecer os valores, os serviços incluídos e os horários disponíveis.',
    ],

];
