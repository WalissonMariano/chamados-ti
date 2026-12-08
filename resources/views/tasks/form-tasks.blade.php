@php
    $isEdit = isset($task);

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

    $reporterName = $isEdit
        ? ($task->reporter?->name ?? '—')
        : auth()->user()->name;

    $fromBoard = ! $isEdit && ($fromBoard ?? false);

    $assigneeName = $isEdit
        ? ($task->assignee?->name ?? 'Não atribuído')
        : ($fromBoard ? auth()->user()->name : 'Não atribuído');

    $requestedAtDisplay = $isEdit
        ? ($task->requested_at?->format('d/m/Y H:i') ?? '—')
        : now()->format('d/m/Y H:i');

    $resolvedAtDisplay = ($isEdit && $task->resolved_at)
        ? $task->resolved_at->format('d/m/Y H:i')
        : '—';

    $statusDisplay = $statusLabels[$isEdit ? $task->status : 'open'] ?? 'Aberta';

    $canAssignTasks = auth()->user()->loadMissing('group')->canAssignTasks();
    $isTaskLocked = $isEdit && ($task->status ?? 'open') !== 'open';
    $severityDisplay = $severityLabels[$isEdit ? ($task->severity ?? 'medium') : 'medium'] ?? 'Média';
    $visibilityDisplay = $visibilityLabels[$isEdit ? ($task->visibility ?? 'public') : 'public'] ?? 'Pública';
    $projectName = $isEdit ? ($task->project?->name ?? '—') : null;
    $categoryName = $isEdit ? ($task->category?->name ?? '—') : null;

    $showNotes = $isEdit && ($task->status ?? 'open') !== 'open';
    $notesLocked = $isEdit && ($task->status ?? '') === 'closed';

    $isAssignedToMe = $isEdit && (int) ($task->assignee_id ?? 0) === (int) auth()->id();

    $showAssignToMe = $canAssignTasks && ! $fromBoard && (
        $isEdit
            ? ($task->status ?? 'open') === 'open' && ! $isAssignedToMe
            : true
    );

    $showResolve = $canAssignTasks && $isEdit && ($task->status ?? '') === 'in_progress';
    $showClose = $isEdit && ($task->status ?? '') === 'resolved';
    $showSaveTask = ! $isTaskLocked;
    $showDelete = $isEdit && auth()->user()->loadMissing('group')->canDeleteTask($task);
@endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    @include('layouts.partials.theme')
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $isEdit ? 'Editar tarefa' : 'Nova tarefa' }} — Chamados</title>
    @vite(['resources/css/components/form-page.css'])
</head>
<body class="form-page">
    @include('layouts.partials.page-header', ['title' => $isEdit ? 'Editar tarefa' : 'Nova tarefa'])
    <div class="form-page-container">
        <div class="form-page-actions form-page-actions--top">
            <a href="{{ $fromBoard ? route('board') : route('tasks.index') }}" class="form-page-btn form-page-btn--secondary">Voltar</a>

            <div class="form-page-actions-group">
                @if ($showDelete)
                    <form
                        method="POST"
                        action="{{ route('tasks.destroy', $task) }}"
                        class="form-page-delete-form"
                        onsubmit="return confirm('Tem certeza que deseja excluir esta tarefa? Esta ação não pode ser desfeita.');"
                    >
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="form-page-btn form-page-btn--danger">Excluir</button>
                    </form>
                @endif
                @if ($showAssignToMe)
                    <button
                        type="submit"
                        form="task-form"
                        name="assign_to_me"
                        value="1"
                        class="form-page-btn form-page-btn--secondary"
                    >
                        Atribuir a mim
                    </button>
                @endif
                @if ($showResolve)
                    <button
                        type="submit"
                        form="task-form"
                        name="mark_resolved"
                        value="1"
                        class="form-page-btn form-page-btn--secondary"
                    >
                        Resolvido
                    </button>
                @endif
                @if ($showClose)
                    <button
                        type="submit"
                        form="task-form"
                        name="mark_closed"
                        value="1"
                        class="form-page-btn form-page-btn--secondary"
                    >
                        Fechar tarefa
                    </button>
                @endif
                @if ($showSaveTask)
                    <button type="submit" form="task-form" class="form-page-btn form-page-btn--primary">
                        {{ $isEdit ? 'Salvar alterações' : 'Cadastrar tarefa' }}
                    </button>
                @endif
            </div>
        </div>

        @if (session('success'))
                <div class="form-page-alert form-page-alert--success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->getBag('default')->any())
                <div class="form-page-alert form-page-alert--error">
                    <strong>Verifique os campos abaixo:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                id="task-form"
                method="POST"
                action="{{ $isEdit ? route('tasks.update', $task) : route('tasks.store') }}"
                enctype="multipart/form-data"
            >
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                @if ($fromBoard)
                    <input type="hidden" name="from_board" value="1">
                @endif

                @if ($isTaskLocked)
                    <input type="hidden" name="project_id" value="{{ $task->project_id }}">
                    <input type="hidden" name="category_id" value="{{ $task->category_id }}">
                    <input type="hidden" name="severity" value="{{ $task->severity }}">
                    <input type="hidden" name="visibility" value="{{ $task->visibility }}">
                    <input type="hidden" name="title" value="{{ $task->title }}">
                    <input type="hidden" name="description" value="{{ $task->description }}">
                @endif

                <section class="form-page-section">
                    <h2 class="form-page-section-title">Dados do chamado</h2>
                    <div class="form-page-grid form-page-grid--cols-3">
                        <div class="form-page-field">
                            <label>Código</label>
                            <p class="form-page-value">#{{ $isEdit ? $task->code : ($nextCode ?? '—') }}</p>
                            @unless ($isEdit)
                                <span class="form-page-hint">Próximo número sequencial do sistema (atribuído ao salvar).</span>
                            @endunless
                        </div>

                        <div class="form-page-field">
                            <label for="project_id">Projeto</label>
                            @if ($isTaskLocked)
                                <p class="form-page-value">{{ $projectName }}</p>
                            @else
                                <select
                                    id="project_id"
                                    name="project_id"
                                    class="@error('project_id') is-invalid @enderror"
                                    required
                                >
                                    <option value="">Selecione um projeto</option>
                                    @foreach ($projects as $project)
                                        <option
                                            value="{{ $project->id }}"
                                            @selected(old('project_id', $task->project_id ?? '') == $project->id)
                                        >
                                            {{ $project->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('project_id')
                                    <span class="form-page-error">{{ $message }}</span>
                                @enderror
                            @endif
                        </div>

                        <div class="form-page-field">
                            <label for="category_id">Categoria</label>
                            @if ($isTaskLocked)
                                <p class="form-page-value">{{ $categoryName }}</p>
                            @else
                                <select
                                    id="category_id"
                                    name="category_id"
                                    class="@error('category_id') is-invalid @enderror"
                                    required
                                >
                                    <option value="">Selecione uma categoria</option>
                                    @foreach ($categories as $category)
                                        <option
                                            value="{{ $category->id }}"
                                            @selected(old('category_id', $task->category_id ?? '') == $category->id)
                                        >
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <span class="form-page-error">{{ $message }}</span>
                                @enderror
                            @endif
                        </div>

                        <div class="form-page-field">
                            <label for="severity">Gravidade</label>
                            @if ($isTaskLocked)
                                @include('layouts.partials.badge', ['variant' => $task->severity ?? 'medium', 'label' => $severityDisplay, 'dot' => true])
                            @else
                                <select
                                    id="severity"
                                    name="severity"
                                    class="@error('severity') is-invalid @enderror"
                                    required
                                >
                                    @foreach ($severityLabels as $value => $label)
                                        <option
                                            value="{{ $value }}"
                                            @selected(old('severity', $task->severity ?? 'medium') === $value)
                                        >
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('severity')
                                    <span class="form-page-error">{{ $message }}</span>
                                @enderror
                            @endif
                        </div>

                        <div class="form-page-field">
                            <label for="visibility">Visibilidade</label>
                            @if ($isTaskLocked)
                                <p class="form-page-value">{{ $visibilityDisplay }}</p>
                            @else
                                <select
                                    id="visibility"
                                    name="visibility"
                                    class="@error('visibility') is-invalid @enderror"
                                    required
                                >
                                    @foreach ($visibilityLabels as $value => $label)
                                        <option
                                            value="{{ $value }}"
                                            @selected(old('visibility', $isEdit ? ($task->visibility ?? 'public') : 'public') === $value)
                                        >
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('visibility')
                                    <span class="form-page-error">{{ $message }}</span>
                                @enderror
                            @endif
                        </div>

                        <div class="form-page-field">
                            <label>Status</label>
                            @include('layouts.partials.badge', ['variant' => $isEdit ? $task->status : 'open', 'label' => $statusDisplay, 'dot' => true])
                        </div>

                        <div class="form-page-field">
                            <label>Solicitante</label>
                            <p class="form-page-value">{{ $reporterName }}</p>
                        </div>

                        <div class="form-page-field">
                            <label>Responsável</label>
                            <p class="form-page-value">{{ $assigneeName }}</p>
                        </div>

                        <div class="form-page-field">
                            <label>Data da solicitação</label>
                            <p class="form-page-value">{{ $requestedAtDisplay }}</p>
                        </div>

                        <div class="form-page-field">
                            <label>Data da resolução</label>
                            <p class="form-page-value">{{ $resolvedAtDisplay }}</p>
                        </div>

                        <div class="form-page-divider" aria-hidden="true"></div>

                        <div class="form-page-field form-page-field--full">
                            <label for="title">Título</label>
                            @if ($isTaskLocked)
                                <p class="form-page-value">{{ $task->title }}</p>
                            @else
                                <input
                                    type="text"
                                    id="title"
                                    name="title"
                                    value="{{ old('title', $task->title ?? '') }}"
                                    class="@error('title') is-invalid @enderror"
                                    required
                                >
                                @error('title')
                                    <span class="form-page-error">{{ $message }}</span>
                                @enderror
                            @endif
                        </div>

                        <div class="form-page-field form-page-field--full">
                            <label for="description">Descrição</label>
                            @if ($isTaskLocked)
                                <p class="form-page-value form-page-value--block">{{ $task->description }}</p>
                            @else
                                <textarea
                                    id="description"
                                    name="description"
                                    rows="5"
                                    class="@error('description') is-invalid @enderror"
                                    required
                                >{{ old('description', $task->description ?? '') }}</textarea>
                                @error('description')
                                    <span class="form-page-error">{{ $message }}</span>
                                @enderror
                            @endif
                        </div>

                        <div class="form-page-field form-page-field--full">
                            <label for="attachment">Anexo</label>
                            @if ($isTaskLocked)
                                @if ($task->attachment)
                                    <p class="form-page-value">
                                        <a href="{{ asset('storage/' . $task->attachment) }}" target="_blank" rel="noopener">
                                            {{ basename($task->attachment) }}
                                        </a>
                                    </p>
                                @else
                                    <p class="form-page-value">Nenhum anexo</p>
                                @endif
                            @else
                                <input
                                    type="file"
                                    id="attachment"
                                    name="attachment"
                                    class="form-page-file @error('attachment') is-invalid @enderror"
                                >
                                <span class="form-page-hint">Opcional. Formatos: PDF, imagens, Word, Excel, ZIP (máx. 10 MB).</span>
                                @if ($isEdit && $task->attachment)
                                    <div class="form-page-current-file">
                                        <span>Anexo atual:</span>
                                        <a href="{{ asset('storage/' . $task->attachment) }}" target="_blank" rel="noopener">
                                            {{ basename($task->attachment) }}
                                        </a>
                                    </div>
                                @endif
                                @error('attachment')
                                    <span class="form-page-error">{{ $message }}</span>
                                @enderror
                            @endif
                        </div>
                    </div>
                </section>
            </form>

        @if ($showNotes)
            <section class="form-page-section">
                <h2 class="form-page-section-title">Anotações</h2>
                @if (session('notes_success'))
                    <div class="form-page-alert form-page-alert--success">
                        {{ session('notes_success') }}
                    </div>
                @endif

                @if ($errors->getBag('notes')->any())
                    <div class="form-page-alert form-page-alert--error">
                        <strong>Verifique as anotações abaixo:</strong>
                        <ul>
                            @foreach ($errors->getBag('notes')->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($notesLocked)
                    @include('task-notes.form-repeater-task-notes', [
                        'users' => $users,
                        'taskNotes' => $taskNotes ?? [],
                        'task' => $task,
                        'errorBag' => 'notes',
                        'notesLocked' => true,
                        'noteHistories' => $noteHistories ?? collect(),
                    ])
                @else
                    <form
                        id="task-notes-form"
                        method="POST"
                        action="{{ route('tasks.notes.update', $task) }}"
                        enctype="multipart/form-data"
                    >
                        @csrf
                        @method('PUT')

                        @include('task-notes.form-repeater-task-notes', [
                            'users' => $users,
                            'taskNotes' => $taskNotes ?? [],
                            'task' => $task,
                            'errorBag' => 'notes',
                            'notesLocked' => false,
                            'noteHistories' => $noteHistories ?? collect(),
                        ])

                        <div class="form-page-actions form-page-actions--section">
                            <button type="submit" class="form-page-btn form-page-btn--primary">
                                Salvar anotações
                            </button>
                        </div>
                    </form>
                @endif
            </section>
        @endif

        @if ($isEdit)
            @include('histories.partials.audit-list', ['histories' => $histories ?? collect()])
        @endif
    </div>
</body>
</html>
