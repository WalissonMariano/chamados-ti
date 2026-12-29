@extends('layouts.form')

@section('title', 'Configurações')
@section('back', route('home'))

@section('actions')
    <button type="submit" form="settings-form" class="form-page-btn form-page-btn--primary">
        Salvar alterações
    </button>
@endsection

@section('content')
    @if (session('success'))
        <div class="form-page-alert form-page-alert--success">
            {{ session('success') }}
        </div>
    @endif

    <form
        id="settings-form"
        method="POST"
        action="{{ route('settings.update') }}"
    >
        @csrf
        @method('PUT')

        <section class="form-page-section">
            <h2 class="form-page-section-title">Ambiente</h2>
            <div class="form-page-grid">
                <div class="form-page-field form-page-field--full">
                    <input type="hidden" name="is_production" value="0">
                    <label class="form-page-checkbox">
                        <input
                            type="checkbox"
                            name="is_production"
                            value="1"
                            @checked(old('is_production', $setting->is_production))
                        >
                        <span>Sistema em produção</span>
                    </label>
                    <p class="form-page-hint">
                        Em produção, o login não exibe o e-mail e a senha padrão. Em desenvolvimento, as credenciais de demonstração aparecem na tela.
                    </p>
                </div>
            </div>
        </section>
    </form>

    @include('histories.partials.audit-list', ['histories' => $histories ?? collect()])
@endsection
