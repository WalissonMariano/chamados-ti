@extends('layouts.form')

@php
    $isEdit = isset($category);
@endphp

@section('title', $isEdit ? 'Editar categoria' : 'Nova categoria')
@section('back', route('register.categories.index'))

@section('actions')
    @if ($isEdit)
        <form
            method="POST"
            action="{{ route('register.categories.destroy', $category) }}"
            class="form-page-delete-form"
            onsubmit="return confirm('Tem certeza que deseja excluir esta categoria? Esta ação não pode ser desfeita.');"
        >
            @csrf
            @method('DELETE')
            <button type="submit" class="form-page-btn form-page-btn--danger">Excluir</button>
        </form>
    @endif
    <button type="submit" form="category-form" class="form-page-btn form-page-btn--primary">
        {{ $isEdit ? 'Salvar alterações' : 'Cadastrar categoria' }}
    </button>
@endsection

@section('content')
    <form
        id="category-form"
        method="POST"
        action="{{ $isEdit ? route('register.categories.update', $category) : route('register.categories.store') }}"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <section class="form-page-section">
            <h2 class="form-page-section-title">Dados da categoria</h2>
            <div class="form-page-grid">
                <div class="form-page-field">
                    <label for="name">Nome</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $category->name ?? '') }}"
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
                            @checked(old('is_active', $category->is_active ?? true))
                        >
                        <span>Categoria ativa</span>
                    </label>
                </div>
            </div>
        </section>
    </form>

    @if ($isEdit)
        @include('histories.partials.audit-list', ['histories' => $histories ?? collect()])
    @endif
@endsection
