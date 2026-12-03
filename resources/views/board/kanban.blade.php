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
                    'title' => 'Erro ao gerar relatório de contas a pagar no módulo financeiro',
                    'description' => 'O relatório encerra com erro ao filtrar o período atual.',
                    'project' => 'ERP Financeiro',
                    'severity' => 'critical',
                    'date' => '12 mar',
                    'comments' => 4,
                    'attachments' => 2,
                    'progress' => '1/4',
                    'initials' => 'AL',
                ],
                [
                    'title' => 'Impressora de etiquetas offline na base regional',
                    'description' => 'A fila de impressão não responde desde a troca de rede.',
                    'project' => 'Suporte Field Service',
                    'severity' => 'low',
                    'date' => '18 mar',
                    'comments' => 1,
                    'attachments' => 0,
                    'progress' => '0/2',
                    'initials' => 'CN',
                ],
                [
                    'title' => 'Bloqueio indevido de domínio em filtro de conteúdo',
                    'description' => 'Sites internos entram na lista de bloqueio sem regra nova.',
                    'project' => 'Rede e Segurança',
                    'severity' => 'low',
                    'date' => '21 mar',
                    'comments' => 2,
                    'attachments' => 1,
                    'progress' => '1/3',
                    'initials' => 'BC',
                ],
            ],
        ],
        'in_progress' => [
            'label' => 'Em andamento',
            'cards' => [
                [
                    'title' => 'VPN corporativa não conecta após atualização do Windows',
                    'description' => 'O cliente fecha na autenticação depois do pacote de março.',
                    'project' => 'Rede e Segurança',
                    'severity' => 'high',
                    'date' => '9 mar',
                    'comments' => 6,
                    'attachments' => 1,
                    'progress' => '2/5',
                    'initials' => 'DA',
                ],
                [
                    'title' => 'Usuário sem permissão para aprovar lançamentos contábeis',
                    'description' => 'O perfil de aprovador não herda o grupo financeiro.',
                    'project' => 'ERP Financeiro',
                    'severity' => 'medium',
                    'date' => '14 mar',
                    'comments' => 3,
                    'attachments' => 0,
                    'progress' => '2/3',
                    'initials' => 'AL',
                ],
                [
                    'title' => 'Lentidão no fechamento do período contábil',
                    'description' => 'A rotina passa de quarenta minutos no último dia útil.',
                    'project' => 'ERP Financeiro',
                    'severity' => 'high',
                    'date' => '11 mar',
                    'comments' => 5,
                    'attachments' => 3,
                    'progress' => '3/6',
                    'initials' => 'BC',
                ],
            ],
        ],
        'resolved' => [
            'label' => 'Resolvida',
            'cards' => [
                [
                    'title' => 'Aplicativo mobile não sincroniza ordens de serviço em campo',
                    'description' => 'A sincronização volta depois da fila offline ser recriada.',
                    'project' => 'Suporte Field Service',
                    'severity' => 'high',
                    'date' => '4 mar',
                    'comments' => 2,
                    'attachments' => 1,
                    'progress' => '4/4',
                    'initials' => 'CN',
                ],
                [
                    'title' => 'Wi-Fi corporativo instável no 3º andar',
                    'description' => 'O ponto de acesso foi trocado e o sinal se estabilizou.',
                    'project' => 'Rede e Segurança',
                    'severity' => 'medium',
                    'date' => '2 mar',
                    'comments' => 1,
                    'attachments' => 0,
                    'progress' => '3/3',
                    'initials' => 'DA',
                ],
            ],
        ],
        'closed' => [
            'label' => 'Fechada',
            'cards' => [
                [
                    'title' => 'Solicitar liberação de porta no firewall para integração parceira',
                    'description' => 'A regra foi publicada e o parceiro confirmou o acesso.',
                    'project' => 'Rede e Segurança',
                    'severity' => 'medium',
                    'date' => '20 fev',
                    'comments' => 2,
                    'attachments' => 1,
                    'progress' => '2/2',
                    'initials' => 'BC',
                ],
                [
                    'title' => 'Renovação de certificado SSL do portal interno',
                    'description' => 'O certificado novo já está instalado no proxy.',
                    'project' => 'Rede e Segurança',
                    'severity' => 'medium',
                    'date' => '15 fev',
                    'comments' => 1,
                    'attachments' => 1,
                    'progress' => '3/3',
                    'initials' => 'AL',
                ],
                [
                    'title' => 'Criar conta de e-mail para novo colaborador',
                    'description' => 'A caixa foi criada e o acesso entregue ao gestor.',
                    'project' => 'Rede e Segurança',
                    'severity' => 'low',
                    'date' => '10 fev',
                    'comments' => 0,
                    'attachments' => 0,
                    'progress' => '1/1',
                    'initials' => 'CN',
                ],
            ],
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    @include('layouts.partials.theme')
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quadro — Chamados</title>
    @vite(['resources/css/components/kanban.css'])
</head>
<body class="kanban-page">
    @include('layouts.partials.page-header', ['title' => 'Quadro'])

    <div class="kanban-toolbar">
        <div class="kanban-toolbar-group">
            <button type="button" class="kanban-btn">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75" />
                </svg>
                Filtrar
            </button>
            <button type="button" class="kanban-btn">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5h18M6 12h12m-9 4.5h6" />
                </svg>
                Ordenar
            </button>
            <button type="button" class="kanban-btn">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m3.75 13.5 10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z" />
                </svg>
                Automatizar
            </button>
        </div>
        <div class="kanban-toolbar-group">
            <span class="kanban-toolbar-note">Atualizado há 3 dias</span>
            <div class="kanban-avatars" aria-hidden="true">
                <span>AL</span>
                <span>BC</span>
                <span>CN</span>
            </div>
            <button type="button" class="kanban-btn">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                </svg>
                3 dez 2026
            </button>
            <button type="button" class="kanban-btn">
                Importar / Exportar
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
            </button>
            <a href="{{ route('tasks.create') }}" class="kanban-btn kanban-btn--primary">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Nova tarefa
            </a>
        </div>
    </div>

    <div class="kanban-container">
        <div class="kanban-board">
            @foreach ($columns as $status => $column)
                <section class="kanban-column">
                    <div class="kanban-column-header">
                        <div class="kanban-column-title">
                            <svg class="kanban-status-icon kanban-status-icon--{{ $status }}" viewBox="0 0 14 14" aria-hidden="true">
                                <circle cx="7" cy="7" r="6" fill="none" stroke="currentColor" stroke-width="2"></circle>
                                @if ($status === 'closed')
                                    <path d="M4.5 7 6.2 8.7 9.5 5.2" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"></path>
                                @else
                                    <circle cx="7" cy="7" r="2" fill="none" stroke="currentColor" stroke-width="4" stroke-dasharray="{{ $status === 'open' ? '0 100' : ($status === 'in_progress' ? '2.2 100' : '4.2 100') }}" transform="rotate(-90 7 7)"></circle>
                                @endif
                            </svg>
                            <span>{{ $column['label'] }}</span>
                        </div>
                        <div class="kanban-column-actions">
                            <button type="button" class="kanban-icon-btn" aria-label="Adicionar na coluna {{ $column['label'] }}">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                            </button>
                            <button type="button" class="kanban-icon-btn" aria-label="Mais opções de {{ $column['label'] }}">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM12.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM18.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="kanban-column-cards">
                        @foreach ($column['cards'] as $card)
                            <article class="kanban-card">
                                <div class="kanban-card-body">
                                    <div class="kanban-card-heading">
                                        <span class="kanban-card-status">
                                            <svg class="kanban-status-icon kanban-status-icon--{{ $status }}" viewBox="0 0 14 14" aria-hidden="true">
                                                <circle cx="7" cy="7" r="6" fill="none" stroke="currentColor" stroke-width="2"></circle>
                                                @if ($status === 'closed')
                                                    <path d="M4.5 7 6.2 8.7 9.5 5.2" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"></path>
                                                @else
                                                    <circle cx="7" cy="7" r="2" fill="none" stroke="currentColor" stroke-width="4" stroke-dasharray="{{ $status === 'open' ? '0 100' : ($status === 'in_progress' ? '2.2 100' : '4.2 100') }}" transform="rotate(-90 7 7)"></circle>
                                                @endif
                                            </svg>
                                        </span>
                                        <h2 class="kanban-card-title">{{ $card['title'] }}</h2>
                                        <svg class="kanban-priority kanban-priority--{{ $card['severity'] }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                            @if ($card['severity'] === 'critical')
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />
                                            @elseif ($card['severity'] === 'high')
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                                            @elseif ($card['severity'] === 'medium')
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 16.5 12 21 3 16.5m18-9L12 3 3 7.5m18 0L12 12m9-4.5v9M3 7.5 12 12M3 7.5v9m9 4.5v-9" />
                                            @else
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14" />
                                            @endif
                                        </svg>
                                    </div>
                                    <p class="kanban-card-description">{{ $card['description'] }}</p>
                                    <div class="kanban-card-labels">
                                        @include('layouts.partials.badge', ['variant' => 'project', 'label' => $card['project']])
                                        @include('layouts.partials.badge', ['variant' => $card['severity'], 'label' => $severityLabels[$card['severity']]])
                                    </div>
                                </div>
                                <div class="kanban-card-footer">
                                    <div class="kanban-card-chips">
                                        <span class="kanban-chip">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                                            </svg>
                                            {{ $card['date'] }}
                                        </span>
                                        @if ($card['comments'] > 0)
                                            <span class="kanban-chip">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                                                </svg>
                                                {{ $card['comments'] }}
                                            </span>
                                        @endif
                                        @if ($card['attachments'] > 0)
                                            <span class="kanban-chip">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m18.375 12.739-7.693 7.693a4.5 4.5 0 0 1-6.364-6.364l10.94-10.94A3 3 0 1 1 19.5 7.372L8.552 18.32m.009-.01-.01.01m5.699-9.941-7.81 7.81a1.5 1.5 0 0 0 2.112 2.13" />
                                                </svg>
                                                {{ $card['attachments'] }}
                                            </span>
                                        @endif
                                        <span class="kanban-chip">
                                            <svg viewBox="0 0 16 16" aria-hidden="true">
                                                <circle cx="8" cy="8" r="6" fill="none" stroke="currentColor" stroke-width="2" opacity="0.35"></circle>
                                                <circle cx="8" cy="8" r="6" fill="none" stroke="currentColor" stroke-width="2" stroke-dasharray="18 38" transform="rotate(-90 8 8)"></circle>
                                            </svg>
                                            {{ $card['progress'] }}
                                        </span>
                                    </div>
                                    <span class="kanban-avatar" title="{{ $card['initials'] }}">{{ $card['initials'] }}</span>
                                </div>
                            </article>
                        @endforeach

                        <button type="button" class="kanban-add">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            Adicionar tarefa
                        </button>
                    </div>
                </section>
            @endforeach
        </div>

        <p class="kanban-preview-note">
            Dados de demonstração na view. Filtros, ordenação e os detalhes dos cartões ainda não vêm do banco.
        </p>
    </div>
</body>
</html>
