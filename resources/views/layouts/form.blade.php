<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    @include('layouts.partials.theme')
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') — Chamados</title>
    @vite(['resources/css/components/form-page.css'])
</head>
<body class="form-page">
    @include('layouts.partials.page-header', ['title' => trim($__env->yieldContent('title'))])
    <div class="form-page-container">
        <div class="form-page-actions form-page-actions--top">
            <a href="@yield('back')" class="form-page-btn form-page-btn--secondary">Voltar</a>

            <div class="form-page-actions-group">
                @yield('actions')
            </div>
        </div>

        @if ($errors->any())
            <div class="form-page-alert form-page-alert--error">
                <strong>Verifique os campos abaixo:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>
