@php
    $severityLabels = [
        'low' => 'Baixa',
        'medium' => 'Média',
        'high' => 'Alta',
        'critical' => 'Crítica',
    ];

    $columns = [
        'open' => [
            'label' => 'Aberta',
            'cards' => [
                [
                    'code' => '2',
                    'title' => 'Erro ao gerar relatório de contas a pagar no módulo financeiro',
                    'project' => 'ERP Financeiro',
                    'severity' => 'critical',
                ],
                [
                    'code' => '6',
                    'title' => 'Impressora de etiquetas offline na base regional',
                    'project' => 'Suporte Field Service',
                    'severity' => 'low',
                ],
                [
                    'code' => '13',
                    'title' => 'Bloqueio indevido de domínio em filtro de conteúdo',
                    'project' => 'Rede e Segurança',
                    'severity' => 'low',
                ],
            ],
        ],
        'in_progress' => [
            'label' => 'Em andamento',
            'cards' => [
                [
                    'code' => '1',
                    'title' => 'VPN corporativa não conecta após atualização do Windows',
                    'project' => 'Rede e Segurança',
                    'severity' => 'high',
                ],
                [
                    'code' => '5',
                    'title' => 'Usuário sem permissão para aprovar lançamentos contábeis',
                    'project' => 'ERP Financeiro',
                    'severity' => 'medium',
                ],
                [
                    'code' => '8',
                    'title' => 'Lentidão no fechamento do período contábil',
                    'project' => 'ERP Financeiro',
                    'severity' => 'high',
                ],
            ],
        ],
        'resolved' => [
            'label' => 'Resolvida',
            'cards' => [
                [
                    'code' => '3',
                    'title' => 'Aplicativo mobile não sincroniza ordens de serviço em campo',
                    'project' => 'Suporte Field Service',
                    'severity' => 'high',
                ],
                [
                    'code' => '10',
                    'title' => 'Wi-Fi corporativo instável no 3º andar',
                    'project' => 'Rede e Segurança',
                    'severity' => 'medium',
                ],
            ],
        ],
        'closed' => [
            'label' => 'Fechada',
            'cards' => [
                [
                    'code' => '4',
                    'title' => 'Solicitar liberação de porta no firewall para integração parceira',
                    'project' => 'Rede e Segurança',
                    'severity' => 'medium',
                ],
                [
                    'code' => '7',
                    'title' => 'Renovação de certificado SSL do portal interno',
                    'project' => 'Rede e Segurança',
                    'severity' => 'medium',
                ],
                [
                    'code' => '16',
                    'title' => 'Criar conta de e-mail para novo colaborador',
                    'project' => 'Rede e Segurança',
                    'severity' => 'low',
                ],
            ],
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quadro — Chamados</title>
    @vite(['resources/css/components/kanban.css'])
</head>
<body class="kanban-page">
    <div class="kanban-container">
        <header class="kanban-header">
            <h1>Quadro</h1>
            <p>Visualização Kanban dos chamados por status. Preview estático — sem persistência.</p>
        </header>

        <div class="kanban-board">
            @foreach ($columns as $status => $column)
                <section class="kanban-column">
                    <div class="kanban-column-header">
                        <div class="kanban-column-title">
                            <span class="kanban-column-dot kanban-column-dot--{{ $status }}"></span>
                            {{ $column['label'] }}
                        </div>
                        <span class="kanban-column-count">{{ count($column['cards']) }}</span>
                    </div>

                    <div class="kanban-column-cards">
                        @foreach ($column['cards'] as $card)
                            <article class="kanban-card">
                                <span class="kanban-card-code">#{{ $card['code'] }}</span>
                                <h2 class="kanban-card-title">{{ $card['title'] }}</h2>
                                <div class="kanban-card-meta">
                                    <span class="kanban-card-project" title="{{ $card['project'] }}">
                                        {{ $card['project'] }}
                                    </span>
                                    <span class="kanban-badge kanban-badge--{{ $card['severity'] }}">
                                        {{ $severityLabels[$card['severity']] ?? $card['severity'] }}
                                    </span>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>

        <p class="kanban-preview-note">
            Dados de demonstração na view. Drag-and-drop e integração com o banco ficam para uma próxima etapa.
        </p>
    </div>
</body>
</html>
