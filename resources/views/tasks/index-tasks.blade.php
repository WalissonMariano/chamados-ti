@extends('layouts.index')

@php
    $statusLabels = [
        'open' => 'Aberta',
        'in_progress' => 'Em andamento',
        'resolved' => 'Resolvida',
        'closed' => 'Fechada',
    ];

    $severityLabels = [
        'low' => 'Baixa',
        'medium' => 'Média',
        'high' => 'Alta',
        'critical' => 'Crítica',
    ];

    $visibilityLabels = [
        'public' => 'Pública',
        'private' => 'Privada',
    ];
@endphp

@section('title', 'Tarefas')

@section('actions')
    <a href="{{ route('tasks.create') }}" class="index-page-btn">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        Nova tarefa
    </a>
@endsection

@section('toolbar')
    <form method="GET" action="{{ route('tasks.index') }}" class="index-page-toolbar">
        <div class="index-page-search">
            <input
                type="search"
                name="search"
                value="{{ request('search') }}"
                placeholder="Buscar por código ou título..."
            >
        </div>
        <div class="index-page-select">
            <select name="status">
                <option value="">Todos os status</option>
                @foreach ($statusLabels as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="index-page-select">
            <select name="severity">
                <option value="">Todas as gravidades</option>
                @foreach ($severityLabels as $value => $label)
                    <option value="{{ $value }}" @selected(request('severity') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="index-page-select">
            <select name="visibility">
                <option value="">Todas as visibilidades</option>
                @foreach ($visibilityLabels as $value => $label)
                    <option value="{{ $value }}" @selected(request('visibility') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="index-page-btn index-page-btn--secondary">Filtrar</button>
    </form>
@endsection

@section('content')
    @if ($tasks->isEmpty())
        <div class="index-page-empty">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15a2.25 2.25 0 0 1 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z" />
            </svg>
            <h2>Nenhuma tarefa encontrada</h2>
            <p>
                @if (request()->hasAny(['search', 'status', 'severity', 'visibility']))
                    Tente ajustar os filtros ou cadastre uma nova tarefa.
                @else
                    Ainda não há tarefas cadastradas no sistema.
                @endif
            </p>
        </div>
    @else
        <div class="index-page-table-wrap">
            <table class="index-page-table">
                <thead>
                    <tr>
                        <th class="index-page-col--actions"></th>
                        <th>Código</th>
                        <th class="index-page-col--title">Título</th>
                        <th>Projeto</th>
                        <th>Categoria</th>
                        <th>Solicitante</th>
                        <th>Responsável</th>
                        <th>Gravidade</th>
                        <th>Visibilidade</th>
                        <th>Status</th>
                        <th>Solicitada em</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tasks as $task)
                        <tr>
                            <td class="index-page-col--actions index-page-actions">
                                @include('layouts.partials.index-edit', [
                                    'href' => route('tasks.edit', $task),
                                    'label' => 'Editar tarefa #'.$task->code,
                                ])
                            </td>
                            <td>
                                <span class="index-page-code">#{{ $task->code }}</span>
                            </td>
                            <td class="index-page-col--title">
                                <span class="index-page-title">{{ $task->title }}</span>
                            </td>
                            <td>{{ $task->project?->name ?? '—' }}</td>
                            <td>{{ $task->category?->name ?? '—' }}</td>
                            <td>{{ $task->reporter?->name ?? '—' }}</td>
                            <td>
                                @if ($task->assignee)
                                    {{ $task->assignee->name }}
                                @else
                                    <span class="index-page-muted">Não atribuído</span>
                                @endif
                            </td>
                            <td>
                                @include('layouts.partials.badge', ['variant' => $task->severity, 'label' => $severityLabels[$task->severity] ?? $task->severity])
                            </td>
                            <td>
                                @include('layouts.partials.badge', ['variant' => $task->visibility ?? 'public', 'label' => $visibilityLabels[$task->visibility] ?? $task->visibility])
                            </td>
                            <td>
                                @include('layouts.partials.badge', ['variant' => $task->status, 'label' => $statusLabels[$task->status] ?? $task->status])
                            </td>
                            <td>
                                {{ $task->requested_at?->format('d/m/Y H:i') ?? '—' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @include('layouts.partials.index-footer', ['records' => $tasks, 'label' => 'tarefas'])
    @endif
@endsection
