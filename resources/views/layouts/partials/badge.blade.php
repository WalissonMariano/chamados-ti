@php
    $badgeTones = [
        'open' => 'green',
        'active' => 'green',
        'public' => 'green',
        'in_progress' => 'blue',
        'medium' => 'amber',
        'high' => 'orange',
        'critical' => 'red',
    ];

    $badgeIcons = [
        'open' => 'clock',
        'in_progress' => 'refresh',
        'resolved' => 'check',
        'active' => 'check',
        'public' => 'check',
        'closed' => 'minus',
        'low' => 'minus',
        'inactive' => 'minus',
        'private' => 'minus',
        'medium' => 'dot',
        'high' => 'arrow-up',
        'critical' => 'alert',
    ];

    $badgeTone = $badgeTones[$variant] ?? 'neutral';
    $badgeIcon = $badgeIcons[$variant] ?? 'dot';
@endphp
<span class="app-badge app-badge--{{ $badgeTone }}{{ ($dot ?? false) ? ' app-badge--dot' : '' }}">
    @if ($dot ?? false)
        <span class="app-badge-dot" aria-hidden="true"></span>
    @else
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
        @if ($badgeIcon === 'clock')
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
        @elseif ($badgeIcon === 'refresh')
            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
        @elseif ($badgeIcon === 'check')
            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
        @elseif ($badgeIcon === 'minus')
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14" />
        @elseif ($badgeIcon === 'arrow-up')
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
        @elseif ($badgeIcon === 'alert')
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
        @else
            <circle cx="12" cy="12" r="3" fill="currentColor" stroke="none" />
        @endif
    </svg>
    @endif
    {{ $label }}
</span>
