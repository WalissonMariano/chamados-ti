@php
    $severityLabels = [
        'low' => 'Baixa',
        'medium' => 'Média',
        'high' => 'Alta',
        'critical' => 'Crítica',
    ];

    $statusUrlTemplate = url('/tasks/__TASK__/status');
@endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    @include('layouts.partials.theme')
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Quadro — Chamados</title>
    @vite(['resources/css/components/kanban.css'])
</head>
<body class="kanban-page">
    @include('layouts.partials.page-header', ['title' => 'Quadro'])

    <div class="kanban-toolbar">
        <div class="kanban-toolbar-group">
            @if (session('success'))
                <span class="kanban-toolbar-note">{{ session('success') }}</span>
            @endif
        </div>
        <div class="kanban-toolbar-group">
            <a href="{{ route('tasks.create', ['from_board' => 1]) }}" class="kanban-btn kanban-btn--primary">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Nova tarefa
            </a>
        </div>
    </div>

    <div class="kanban-container">
        <div
            class="kanban-board"
            data-status-url-template="{{ $statusUrlTemplate }}"
        >
            @foreach ($columns as $status => $column)
                <section class="kanban-column" data-status="{{ $status }}">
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
                            <span class="kanban-column-count">{{ $column['tasks']->count() }}</span>
                        </div>
                    </div>

                    <div class="kanban-column-cards">
                        @forelse ($column['tasks'] as $task)
                            @php
                                $assigneeInitials = collect(explode(' ', $task->assignee?->name ?? ''))
                                    ->filter()
                                    ->take(2)
                                    ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                                    ->join('');
                                $description = \Illuminate\Support\Str::limit($task->description ?? '', 120);
                            @endphp
                            <article
                                class="kanban-card"
                                draggable="true"
                                data-task-id="{{ $task->id }}"
                                data-status="{{ $task->status }}"
                            >
                                <a href="{{ route('tasks.edit', $task) }}" class="kanban-card-link">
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
                                            <div class="kanban-card-heading-text">
                                                <span class="kanban-card-code">#{{ $task->code }}</span>
                                                <h2 class="kanban-card-title">{{ $task->title }}</h2>
                                            </div>
                                            <svg class="kanban-priority kanban-priority--{{ $task->severity }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                                @if ($task->severity === 'critical')
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />
                                                @elseif ($task->severity === 'high')
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                                                @elseif ($task->severity === 'medium')
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 16.5 12 21 3 16.5m18-9L12 3 3 7.5m18 0L12 12m9-4.5v9M3 7.5 12 12M3 7.5v9m9 4.5v-9" />
                                                @else
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14" />
                                                @endif
                                            </svg>
                                        </div>
                                        @if ($description !== '')
                                            <p class="kanban-card-description">{{ $description }}</p>
                                        @endif
                                        <div class="kanban-card-labels">
                                            @include('layouts.partials.badge', ['variant' => 'project', 'label' => $task->project?->name ?? '—'])
                                            @if ($task->category)
                                                @include('layouts.partials.badge', ['variant' => 'neutral', 'label' => $task->category->name])
                                            @endif
                                            @include('layouts.partials.badge', ['variant' => $task->severity, 'label' => $severityLabels[$task->severity] ?? $task->severity])
                                        </div>
                                    </div>
                                    <div class="kanban-card-footer">
                                        <div class="kanban-card-chips">
                                            <span class="kanban-chip">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                                                </svg>
                                                {{ $task->requested_at?->format('d M') ?? '—' }}
                                            </span>
                                            @if ($task->notes_count > 0)
                                                <span class="kanban-chip">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                                                    </svg>
                                                    {{ $task->notes_count }}
                                                </span>
                                            @endif
                                            @if ($task->attachment)
                                                <span class="kanban-chip">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="m18.375 12.739-7.693 7.693a4.5 4.5 0 0 1-6.364-6.364l10.94-10.94A3 3 0 1 1 19.5 7.372L8.552 18.32m.009-.01-.01.01m5.699-9.941-7.81 7.81a1.5 1.5 0 0 0 2.112 2.13" />
                                                    </svg>
                                                    1
                                                </span>
                                            @endif
                                        </div>
                                        @if ($assigneeInitials !== '')
                                            <span class="kanban-avatar" title="{{ $task->assignee?->name }}">{{ $assigneeInitials }}</span>
                                        @endif
                                    </div>
                                </a>
                            </article>
                        @empty
                            <p class="kanban-column-empty">Nenhuma tarefa</p>
                        @endforelse
                    </div>
                </section>
            @endforeach
        </div>
    </div>

    <script>
        (() => {
            const board = document.querySelector('.kanban-board');
            if (!board) {
                return;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            const statusUrlTemplate = board.dataset.statusUrlTemplate;
            let draggedCard = null;
            let sourceColumn = null;
            let suppressClick = false;

            function updateColumnCount(column) {
                const count = column.querySelectorAll('.kanban-card').length;
                const badge = column.querySelector('.kanban-column-count');
                if (badge) {
                    badge.textContent = String(count);
                }

                const cards = column.querySelector('.kanban-column-cards');
                let empty = cards.querySelector('.kanban-column-empty');
                if (count === 0 && !empty) {
                    empty = document.createElement('p');
                    empty.className = 'kanban-column-empty';
                    empty.textContent = 'Nenhuma tarefa';
                    cards.appendChild(empty);
                }
                if (count > 0 && empty) {
                    empty.remove();
                }
            }

            function statusUrl(taskId) {
                return statusUrlTemplate.replace('__TASK__', String(taskId));
            }

            board.querySelectorAll('.kanban-card').forEach((card) => {
                card.addEventListener('dragstart', (event) => {
                    draggedCard = card;
                    sourceColumn = card.closest('.kanban-column');
                    card.classList.add('is-dragging');
                    event.dataTransfer.effectAllowed = 'move';
                    event.dataTransfer.setData('text/plain', card.dataset.taskId);
                });

                card.addEventListener('dragend', () => {
                    card.classList.remove('is-dragging');
                    board.querySelectorAll('.kanban-column').forEach((column) => {
                        column.classList.remove('is-drop-target');
                    });
                    draggedCard = null;
                    sourceColumn = null;
                });

                card.addEventListener('click', (event) => {
                    if (suppressClick) {
                        event.preventDefault();
                        suppressClick = false;
                    }
                });
            });

            board.querySelectorAll('.kanban-column').forEach((column) => {
                const cards = column.querySelector('.kanban-column-cards');

                column.addEventListener('dragover', (event) => {
                    event.preventDefault();
                    column.classList.add('is-drop-target');
                    event.dataTransfer.dropEffect = 'move';
                });

                column.addEventListener('dragleave', (event) => {
                    if (!column.contains(event.relatedTarget)) {
                        column.classList.remove('is-drop-target');
                    }
                });

                column.addEventListener('drop', async (event) => {
                    event.preventDefault();
                    column.classList.remove('is-drop-target');

                    if (!draggedCard || !csrfToken) {
                        return;
                    }

                    const nextStatus = column.dataset.status;
                    const previousStatus = draggedCard.dataset.status;

                    if (nextStatus === previousStatus) {
                        return;
                    }

                    const empty = cards.querySelector('.kanban-column-empty');
                    if (empty) {
                        empty.remove();
                    }

                    cards.prepend(draggedCard);
                    draggedCard.dataset.status = nextStatus;
                    updateColumnCount(column);
                    if (sourceColumn) {
                        updateColumnCount(sourceColumn);
                    }

                    suppressClick = true;

                    try {
                        const response = await fetch(statusUrl(draggedCard.dataset.taskId), {
                            method: 'PUT',
                            headers: {
                                'Content-Type': 'application/json',
                                Accept: 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            body: JSON.stringify({ status: nextStatus }),
                        });

                        if (!response.ok) {
                            throw new Error('Falha ao atualizar status');
                        }
                    } catch (error) {
                        if (sourceColumn) {
                            sourceColumn.querySelector('.kanban-column-cards').prepend(draggedCard);
                            draggedCard.dataset.status = previousStatus;
                            updateColumnCount(column);
                            updateColumnCount(sourceColumn);
                        }
                    }
                });
            });
        })();
    </script>
</body>
</html>
