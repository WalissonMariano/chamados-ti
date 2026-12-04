@extends('layouts.form')

@php
    $isEdit = isset($project);
@endphp

@section('title', $isEdit ? 'Editar projeto' : 'Novo projeto')
@section('back', route('register.projects.index'))

@section('actions')
    @if ($isEdit)
        <form
            method="POST"
            action="{{ route('register.projects.destroy', $project) }}"
            class="form-page-delete-form"
            onsubmit="return confirm('Tem certeza que deseja excluir este projeto? Esta ação não pode ser desfeita.');"
        >
            @csrf
            @method('DELETE')
            <button type="submit" class="form-page-btn form-page-btn--danger">Excluir</button>
        </form>
    @endif
    <button type="submit" form="project-form" class="form-page-btn form-page-btn--primary">
        {{ $isEdit ? 'Salvar alterações' : 'Cadastrar projeto' }}
    </button>
@endsection

@section('content')
    <form
        id="project-form"
        method="POST"
        action="{{ $isEdit ? route('register.projects.update', $project) : route('register.projects.store') }}"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <section class="form-page-section">
            <h2 class="form-page-section-title">Dados do projeto</h2>
            <div class="form-page-grid">
                <div class="form-page-field">
                    <label for="name">Nome</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $project->name ?? '') }}"
                        class="@error('name') is-invalid @enderror"
                        required
                    >
                    @error('name')
                        <span class="form-page-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-page-field form-page-field--full">
                    <input type="hidden" name="is_active" value="0">
                    <label class="form-page-checkbox">
                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            @checked(old('is_active', $project->is_active ?? true))
                        >
                        <span>Projeto ativo</span>
                    </label>
                </div>
            </div>
        </section>
    </form>

    @if ($isEdit)
        @include('histories.partials.audit-list', ['histories' => $histories ?? collect()])
    @endif
@endsection
