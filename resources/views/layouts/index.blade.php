<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    @include('layouts.partials.theme')
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') — Chamados</title>
    @vite(['resources/css/components/index-page.css'])
</head>
<body class="index-page">
    @include('layouts.partials.page-header', ['title' => trim($__env->yieldContent('title'))])
    <div class="index-page-container">
        @hasSection('actions')
            <div class="index-page-actions">
                @yield('actions')
            </div>
        @endif

        @if (session('success'))
            <div class="index-page-alert index-page-alert--success">
                {{ session('success') }}
            </div>
        @endif

        @yield('toolbar')

        <div class="index-page-card">
            @yield('content')
        </div>
    </div>
</body>
</html>
