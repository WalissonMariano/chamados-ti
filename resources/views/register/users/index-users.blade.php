@extends('layouts.index')

@section('title', 'Usuários')

@section('actions')
    <a href="{{ route('register.users.create') }}" class="index-page-btn">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        Novo usuário
    </a>
@endsection

@section('toolbar')
    <form method="GET" action="{{ route('register.users.index') }}" class="index-page-toolbar">
        <div class="index-page-search">
            <input
                type="search"
                name="search"
                value="{{ request('search') }}"
                placeholder="Buscar por nome ou e-mail..."
            >
        </div>
        <div class="index-page-select">
            <select name="group_id">
                <option value="">Todos os grupos</option>
                @foreach ($groups as $group)
                    <option value="{{ $group->id }}" @selected(request('group_id') == $group->id)>{{ $group->description }}</option>
                @endforeach
            </select>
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
    @if ($users->isEmpty())
        <div class="index-page-empty">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
            </svg>
            <h2>Nenhum usuário encontrado</h2>
            <p>
                @if (request()->hasAny(['search', 'group_id', 'status']))
                    Tente ajustar os filtros ou cadastre um novo usuário.
                @else
                    Ainda não há usuários cadastrados no sistema.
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
                        <th>E-mail</th>
                        <th>Grupo</th>
                        <th>Status</th>
                        <th>Cadastrado em</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td class="index-page-col--actions index-page-actions">
                                @include('layouts.partials.index-edit', [
                                    'href' => route('register.users.edit', $user),
                                    'label' => 'Editar usuário '.$user->name,
                                ])
                            </td>
                            <td>
                                <span class="index-page-title">{{ $user->name }}</span>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->group?->description ?? '—' }}</td>
                            <td>
                                @include('layouts.partials.badge', ['variant' => $user->is_active ? 'active' : 'inactive', 'label' => $user->is_active ? 'Ativo' : 'Inativo'])
                            </td>
                            <td>{{ $user->created_at?->format('d/m/Y') ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @include('layouts.partials.index-footer', ['records' => $users, 'label' => 'usuários'])
    @endif
@endsection
