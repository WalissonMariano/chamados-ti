<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    @include('layouts.partials.theme')
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Chamados</title>
    @vite(['resources/css/components/dashboard.css'])
</head>
<body class="dashboard-page">
    @include('layouts.partials.page-header', ['title' => 'Dashboard'])
    <div class="dashboard-container">

        <section class="dashboard-stats">
            <div class="dashboard-stat-card">
                <div class="dashboard-stat-icon dashboard-stat-icon--green">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                    </svg>
                </div>
                <div class="dashboard-stat-info">
                    <strong>{{ $stats['resolution_rate'] }}%</strong>
                    <span>Taxa de resolução</span>
                </div>
            </div>

            <div class="dashboard-stat-card">
                <div class="dashboard-stat-icon dashboard-stat-icon--gray">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>
                <div class="dashboard-stat-info">
                    <strong>{{ $stats['average_resolution'] }}</strong>
                    <span>Tempo médio</span>
                </div>
            </div>

            <div class="dashboard-stat-card">
                <div class="dashboard-stat-icon dashboard-stat-icon--green">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                </div>
                <div class="dashboard-stat-info">
                    <strong>{{ $stats['resolved_closed'] }}</strong>
                    <span>Resolvidas/Fechadas</span>
                </div>
            </div>

            <div class="dashboard-stat-card">
                <div class="dashboard-stat-icon dashboard-stat-icon--green">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                </div>
                <div class="dashboard-stat-info">
                    <strong>{{ $stats['active_users'] }}</strong>
                    <span>Usuários ativos</span>
                </div>
            </div>
        </section>

        <section class="dashboard-grid">
            <div class="dashboard-card">
                <h2>Chamados por status</h2>
                <div class="dashboard-donut-layout">
                    <div class="dashboard-donut-wrap">
                        <svg class="dashboard-donut" viewBox="0 0 120 120" aria-hidden="true">
                            <circle class="dashboard-donut-track" cx="60" cy="60" r="42"></circle>
                            @foreach ($statusDonut['slices'] as $slice)
                                @if ($slice['length'] > 0)
                                    <circle
                                        class="dashboard-slice dashboard-slice--{{ $slice['tone'] }}"
                                        cx="60"
                                        cy="60"
                                        r="42"
                                        stroke-dasharray="{{ $slice['length'] }} {{ $slice['rest'] }}"
                                        stroke-dashoffset="{{ $slice['offset'] }}"
                                    ></circle>
                                @endif
                            @endforeach
                        </svg>
                        <div class="dashboard-donut-total">
                            <strong>{{ $statusDonut['total'] }}</strong>
                            <span>{{ $statusDonut['total'] === 1 ? 'chamado' : 'chamados' }}</span>
                        </div>
                    </div>
                    <ul class="dashboard-legend">
                        @foreach ($statusDonut['slices'] as $slice)
                            <li>
                                <span class="dashboard-legend-swatch dashboard-slice--{{ $slice['tone'] }}"></span>
                                <span>{{ $slice['label'] }}</span>
                                <strong>{{ $slice['count'] }}</strong>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="dashboard-card">
                <div class="dashboard-card-header">
                    <h2>Volume dos últimos 6 meses</h2>
                </div>
                @if ($charts['volume']['has_data'])
                    <svg
                        class="dashboard-area"
                        viewBox="0 0 {{ $charts['volume']['width'] }} {{ $charts['volume']['height'] }}"
                        role="img"
                        aria-label="Volume dos últimos 6 meses"
                    >
                        <polygon class="dashboard-area-fill dashboard-area-fill--open" points="{{ $charts['volume']['abertas_area'] }}"></polygon>
                        <polyline class="dashboard-area-line dashboard-area-line--open" points="{{ $charts['volume']['abertas'] }}"></polyline>
                        <polygon class="dashboard-area-fill dashboard-area-fill--resolved" points="{{ $charts['volume']['resolvidas_area'] }}"></polygon>
                        <polyline class="dashboard-area-line dashboard-area-line--resolved" points="{{ $charts['volume']['resolvidas'] }}"></polyline>
                    </svg>
                    <div class="dashboard-area-labels">
                        @foreach ($charts['volume']['labels'] as $label)
                            <span>{{ $label }}</span>
                        @endforeach
                    </div>
                    <ul class="dashboard-legend dashboard-legend--inline">
                        <li>
                            <span class="dashboard-legend-swatch dashboard-slice--open"></span>
                            <span>Abertas</span>
                        </li>
                        <li>
                            <span class="dashboard-legend-swatch dashboard-slice--progress"></span>
                            <span>Resolvidas</span>
                        </li>
                    </ul>
                @else
                    <p class="dashboard-empty">Nenhum chamado nos últimos 6 meses.</p>
                @endif
            </div>

            <div class="dashboard-card dashboard-card--wide">
                <div class="dashboard-card-header">
                    <h2>Chamados por categoria</h2>
                </div>
                @if (count($charts['categorias']) > 0)
                    <div class="dashboard-bars">
                        @foreach ($charts['categorias'] as $categoria)
                            <div class="dashboard-bar-item">
                                <span class="dashboard-bar-label">{{ $categoria['label'] }}</span>
                                <div class="dashboard-bar-track">
                                    <div
                                        class="dashboard-bar-fill dashboard-bar-fill--{{ $categoria['tone'] }}"
                                        style="width: {{ $categoria['width'] }}%"
                                    ></div>
                                </div>
                                <span class="dashboard-bar-value">{{ $categoria['count'] }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="dashboard-empty">Nenhuma categoria com chamados.</p>
                @endif
            </div>

            <div class="dashboard-card dashboard-card--wide">
                <div class="dashboard-card-header">
                    <h2>Carga por responsável</h2>
                </div>
                @if (count($charts['responsaveis']) > 0)
                    <div class="dashboard-table-wrap">
                        <table class="dashboard-table">
                            <thead>
                                <tr>
                                    <th>Responsável</th>
                                    <th>Abertas</th>
                                    <th>Em andamento</th>
                                    <th>Tempo médio</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($charts['responsaveis'] as $responsavel)
                                    <tr>
                                        <td>{{ $responsavel['nome'] }}</td>
                                        <td>{{ $responsavel['abertas'] }}</td>
                                        <td>{{ $responsavel['em_andamento'] }}</td>
                                        <td>{{ $responsavel['tempo_medio'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="dashboard-empty">Nenhum responsável atribuído.</p>
                @endif
            </div>
        </section>
    </div>
</body>
</html>
