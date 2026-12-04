@extends('layouts.index')

@section('title', 'Projetos')

@section('actions')
    <a href="{{ route('register.projects.create') }}" class="index-page-btn">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        Novo projeto
    </a>
@endsection

@section('toolbar')
    <form method="GET" action="{{ route('register.projects.index') }}" class="index-page-toolbar">
        <div class="index-page-search">
            <input
                type="search"
                name="search"
                value="{{ request('search') }}"
                placeholder="Buscar por nome..."
            >
        </div>
        <div class="index-page-select">
            <select name="status">
                <option value="">Todos os status</option>
                <option value="active" @selected(request('status') === 'active')>Ativo</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Inativo</option>
            </select>
        </div>
        <button type="submit" class="index-page-btn index-page-btn--secondary">Filtrar</button>
    </form>
@endsection

@section('content')
    @if ($projects->isEmpty())
        <div class="index-page-empty">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z" />
            </svg>
            <h2>Nenhum projeto encontrado</h2>
            <p>
                @if (request()->hasAny(['search', 'status']))
                    Tente ajustar os filtros ou cadastre um novo projeto.
                @else
                    Ainda não há projetos cadastrados no sistema.
                @endif
            </p>
        </div>
    @else
        <div class="index-page-table-wrap">
            <table class="index-page-table">
                <thead>
                    <tr>
                        <th class="index-page-col--actions"></th>
                        <th>Nome</th>
                        <th>Usuários</th>
                        <th>Tarefas</th>
                        <th>Status</th>
                        <th>Cadastrado em</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($projects as $project)
                        <tr>
                            <td class="index-page-col--actions index-page-actions">
                                @include('layouts.partials.index-edit', [
                                    'href' => route('register.projects.edit', $project),
                                    'label' => 'Editar projeto '.$project->name,
                                ])
                            </td>
                            <td>
                                <span class="index-page-title">{{ $project->name }}</span>
                            </td>
                            <td>{{ $project->users_count }}</td>
                            <td>{{ $project->tasks_count }}</td>
                            <td>
                                @include('layouts.partials.badge', ['variant' => $project->is_active ? 'active' : 'inactive', 'label' => $project->is_active ? 'Ativo' : 'Inativo'])
                            </td>
                            <td>{{ $project->created_at?->format('d/m/Y') ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @include('layouts.partials.index-footer', ['records' => $projects, 'label' => 'projetos'])
    @endif
@endsection
