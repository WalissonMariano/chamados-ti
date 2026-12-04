@extends('layouts.index')

@section('title', 'Categorias')

@section('actions')
    <a href="{{ route('register.categories.create') }}" class="index-page-btn">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        Nova categoria
    </a>
@endsection

@section('toolbar')
    <form method="GET" action="{{ route('register.categories.index') }}" class="index-page-toolbar">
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
    @if ($categories->isEmpty())
        <div class="index-page-empty">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
            </svg>
            <h2>Nenhuma categoria encontrada</h2>
            <p>
                @if (request()->hasAny(['search', 'status']))
                    Tente ajustar os filtros ou cadastre uma nova categoria.
                @else
                    Ainda não há categorias cadastradas no sistema.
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
                        <th>Status</th>
                        <th>Cadastrado em</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td class="index-page-col--actions index-page-actions">
                                @include('layouts.partials.index-edit', [
                                    'href' => route('register.categories.edit', $category),
                                    'label' => 'Editar categoria '.$category->name,
                                ])
                            </td>
                            <td>
                                <span class="index-page-title">{{ $category->name }}</span>
                            </td>
                            <td>
                                @include('layouts.partials.badge', ['variant' => $category->is_active ? 'active' : 'inactive', 'label' => $category->is_active ? 'Ativo' : 'Inativo'])
                            </td>
                            <td>{{ $category->created_at?->format('d/m/Y') ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @include('layouts.partials.index-footer', ['records' => $categories, 'label' => 'categorias'])
    @endif
@endsection
