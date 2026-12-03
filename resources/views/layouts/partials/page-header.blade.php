<header class="page-header">
    <h1>{{ $title }}</h1>
    <div class="page-header-actions">
        @isset($slot)
            {{ $slot }}
        @endisset
        @include('layouts.partials.theme-toggle')
    </div>
</header>
