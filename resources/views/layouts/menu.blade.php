<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    @include('layouts.partials.theme')
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('layouts.partials.favicon')
    <title>Chamados</title>
    @vite(['resources/css/layouts/menu.css'])
</head>
<body class="app-layout">
    <div class="app-shell">
        <aside class="app-sidebar" id="sidebar">
            <div class="app-sidebar-header">
                <div class="app-sidebar-logo">
                    <img
                        src="{{ asset('images/logo_tickets_menu.svg') }}"
                        alt="Chamados.TI"
                        class="app-sidebar-logo-img"
                    >
                </div>
            </div>

            <nav class="app-sidebar-nav">
                <a href="{{ route('home') }}" class="app-nav-link is-active" data-frame-link target="content-frame">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                    </svg>
                    Home
                </a>
                <a href="{{ route('dashboard') }}" class="app-nav-link" data-frame-link target="content-frame">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                    </svg>
                    Dashboard
                </a>
                <a href="{{ route('tasks.index') }}" class="app-nav-link" data-frame-link target="content-frame">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15a2.25 2.25 0 0 1 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" />
                    </svg>
                    Tarefas
                </a>
                @if (auth()->user()->loadMissing('group')->canAssignTasks())
                    <a href="{{ route('board') }}" class="app-nav-link" data-frame-link target="content-frame">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 4.5v15m6-15v15m-10.875 0h15.75c.621 0 1.125-.504 1.125-1.125V5.625c0-.621-.504-1.125-1.125-1.125H4.125C3.504 4.5 3 5.004 3 5.625v12.75c0 .621.504 1.125 1.125 1.125Z" />
                        </svg>
                        Quadro
                    </a>
                @endif
                <a href="#" class="app-nav-link" id="report-nav-link">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                    Relatório
                </a>

                @if (auth()->user()->loadMissing('group')->isAdmin())
                    <div class="app-nav-group" id="register-nav-group">
                        <button type="button" class="app-nav-link app-nav-toggle" id="register-toggle" aria-expanded="false">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 6.75h15M4.5 12h15m-15 5.25h15" />
                            </svg>
                            Cadastros
                            <svg class="app-nav-chevron" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>
                        <div class="app-nav-submenu" id="register-submenu">
                            <a href="{{ route('register.users.index') }}" class="app-nav-sublink" data-frame-link target="content-frame">
                                Usuários
                            </a>
                            <a href="{{ route('register.groups.index') }}" class="app-nav-sublink" data-frame-link target="content-frame">
                                Grupos
                            </a>
                            <a href="{{ route('register.projects.index') }}" class="app-nav-sublink" data-frame-link target="content-frame">
                                Projetos
                            </a>
                            <a href="{{ route('register.categories.index') }}" class="app-nav-sublink" data-frame-link target="content-frame">
                                Categorias
                            </a>
                            <a href="{{ route('register.histories.index') }}" class="app-nav-sublink" data-frame-link target="content-frame">
                                Histórico
                            </a>
                        </div>
                    </div>
                @endif

                @if (auth()->user()->loadMissing('group')->isAdmin())
                    <a href="{{ route('settings.edit') }}" class="app-nav-link" data-frame-link target="content-frame">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 0 1 0 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 0 1 0-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                        Configurações
                    </a>
                @endif
            </nav>

            <div class="app-sidebar-footer">
                <div class="app-user-menu">
                    <button type="button" class="app-user-info" id="user-toggle" aria-expanded="false">
                        <div class="app-user-avatar">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</div>
                        <div class="app-user-details">
                            <strong>{{ auth()->user()->name }}</strong>
                            <span>{{ auth()->user()->email }}</span>
                        </div>
                    </button>

                    <nav class="app-user-submenu" id="user-submenu" aria-label="Menu do usuário">
                        <p class="app-user-submenu-title">Minha conta</p>
                        <a href="{{ route('account.index') }}" class="app-user-submenu-link" data-frame-link target="content-frame">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                            Ver conta
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="app-user-submenu-link app-user-submenu-link--danger">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                                </svg>
                                Sair
                            </button>
                        </form>
                    </nav>
                </div>
            </div>
        </aside>

        <div class="app-sidebar-overlay" id="sidebar-overlay"></div>

        <main class="app-main">
            <header class="app-topbar">
                <button class="app-menu-toggle" id="menu-toggle" type="button" aria-label="Abrir menu">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
            </header>

            <div class="app-content">
                <iframe
                    id="content-frame"
                    name="content-frame"
                    class="app-iframe"
                    src="{{ route('home') }}"
                    title="Conteúdo principal"
                ></iframe>
            </div>
        </main>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        const menuToggle = document.getElementById('menu-toggle');
        const navLinks = document.querySelectorAll('.app-nav-link[data-frame-link]');
        const subLinks = document.querySelectorAll('.app-nav-sublink[data-frame-link]');
        const userFrameLinks = document.querySelectorAll('.app-user-submenu-link[data-frame-link]');
        const registerNavGroup = document.getElementById('register-nav-group');
        const registerToggle = document.getElementById('register-toggle');
        const registerSubmenu = document.getElementById('register-submenu');
        const reportLink = document.getElementById('report-nav-link');

        function clearNavActive() {
            navLinks.forEach(l => l.classList.remove('is-active'));
            subLinks.forEach(l => l.classList.remove('is-active'));
            reportLink?.classList.remove('is-active');
            registerNavGroup?.classList.remove('is-active');
        }

        function openRegisterSubmenu() {
            if (!registerNavGroup || !registerToggle) {
                return;
            }

            registerNavGroup.classList.add('is-open');
            registerToggle.setAttribute('aria-expanded', 'true');
        }

        function closeRegisterSubmenu() {
            if (!registerNavGroup || !registerToggle) {
                return;
            }

            registerNavGroup.classList.remove('is-open');
            registerToggle.setAttribute('aria-expanded', 'false');
        }

        if (registerToggle && registerNavGroup) {
            registerToggle.addEventListener('click', () => {
                const isOpen = registerNavGroup.classList.toggle('is-open');
                registerToggle.setAttribute('aria-expanded', String(isOpen));
            });
        }

        function closeSidebar() {
            sidebar.classList.remove('is-open');
            overlay.classList.remove('is-visible');
        }

        menuToggle.addEventListener('click', () => {
            sidebar.classList.toggle('is-open');
            overlay.classList.toggle('is-visible');
        });

        overlay.addEventListener('click', closeSidebar);

        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                clearNavActive();
                link.classList.add('is-active');
                closeRegisterSubmenu();
                closeSidebar();
            });
        });

        reportLink?.addEventListener('click', (event) => {
            event.preventDefault();
            clearNavActive();
            reportLink.classList.add('is-active');
            closeRegisterSubmenu();
            closeSidebar();
        });

        subLinks.forEach(link => {
            link.addEventListener('click', () => {
                clearNavActive();
                link.classList.add('is-active');
                registerNavGroup?.classList.add('is-active');
                openRegisterSubmenu();
                closeSidebar();
            });
        });

        userFrameLinks.forEach(link => {
            link.addEventListener('click', () => {
                clearNavActive();
                closeUserSubmenu();
                closeSidebar();
            });
        });

        const userToggle = document.getElementById('user-toggle');
        const userSubmenu = document.getElementById('user-submenu');

        function closeUserSubmenu() {
            userSubmenu.classList.remove('is-open');
            userToggle.setAttribute('aria-expanded', 'false');
        }

        userToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = userSubmenu.classList.toggle('is-open');
            userToggle.setAttribute('aria-expanded', String(isOpen));
        });

        userSubmenu.addEventListener('click', (e) => {
            e.stopPropagation();
        });

        document.addEventListener('click', closeUserSubmenu);
    </script>
</body>
</html>
