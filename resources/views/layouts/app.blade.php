<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Football Association Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --sidebar-width: 260px; --navy: #102a43; --navy-light: #183b56; --page-bg: #f3f6fa; }
        body { min-height: 100vh; background: var(--page-bg); color: #243b53; }
        .app-sidebar { position: fixed; inset: 0 auto 0 0; z-index: 1030; width: var(--sidebar-width); padding: 28px 18px; background: var(--navy); color: #fff; }
        .brand { display: flex; align-items: center; gap: 12px; padding: 0 12px 30px; color: #fff; text-decoration: none; font-weight: 700; font-size: 1.05rem; }
        .brand-mark { display: grid; width: 40px; height: 40px; place-items: center; border-radius: 12px; background: #24a879; font-size: 1.25rem; }
        .nav-label { margin: 12px 12px 10px; color: #9fb3c8; font-size: .7rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .app-nav .nav-link { display: flex; align-items: center; gap: 12px; margin: 4px 0; padding: 12px; border-radius: 10px; color: #d9e2ec; font-weight: 500; }
        .app-nav .nav-link:hover, .app-nav .nav-link.active { background: var(--navy-light); color: #fff; }
        .nav-icon { width: 22px; text-align: center; font-size: 1.05rem; }
        .app-main { min-height: 100vh; margin-left: var(--sidebar-width); }
        .topbar { display: flex; align-items: center; justify-content: space-between; min-height: 76px; padding: 0 36px; background: #fff; border-bottom: 1px solid #e5eaf0; }
        .main-content { padding: 28px 36px 48px; }
        .main-content > .container-fluid.p-0 { padding: 24px !important; border: 1px solid #e5eaf0; border-radius: 16px; background: #fff; box-shadow: 0 4px 18px rgba(16, 42, 67, .04); }
        .page-heading { margin-bottom: 24px; }
        .page-heading h1 { margin-bottom: 6px; color: var(--navy); font-size: 1.65rem; font-weight: 700; }
        .page-heading p { margin: 0; color: #627d98; }
        .content-card { padding: 24px; border: 1px solid #e5eaf0; border-radius: 16px; background: #fff; box-shadow: 0 4px 18px rgba(16, 42, 67, .04); }
        .table { margin-bottom: 0; }
        @media (max-width: 767.98px) {
            :root { --sidebar-width: 0px; }
            .app-sidebar { position: relative; width: 100%; padding: 14px 16px; }
            .brand { padding: 0 4px 12px; }
            .nav-label { display: none; }
            .app-nav { flex-direction: row; flex-wrap: wrap; }
            .app-nav .nav-link { margin: 2px; padding: 9px 10px; font-size: .9rem; }
            .app-main { margin-left: 0; }
            .topbar { min-height: 60px; padding: 0 18px; }
            .main-content { padding: 22px 16px 36px; }
            .main-content > .container-fluid.p-0 { padding: 18px !important; }
            .content-card { padding: 18px; }
        }
    </style>
</head>
<body>
    <aside class="app-sidebar">
        <a class="brand" href="{{ route('dashboard') }}">
            <span class="brand-mark" aria-hidden="true">⚽</span>
            <span>Egyptian Football<br>Association</span>
        </a>
        <div class="nav-label">Workspace</div>
        <nav class="nav flex-column app-nav" aria-label="Main navigation">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <span class="nav-icon" aria-hidden="true">⌂</span> Dashboard
            </a>
            <a class="nav-link {{ request()->routeIs('clubs.*') ? 'active' : '' }}" href="{{ route('clubs.index') }}">
                <span class="nav-icon" aria-hidden="true">◉</span> Clubs
            </a>
            <a class="nav-link {{ request()->routeIs('players.*') ? 'active' : '' }}" href="{{ route('players.index') }}">
                <span class="nav-icon" aria-hidden="true">♟</span> Players
            </a>
            <a class="nav-link {{ request()->routeIs('coaches.*') ? 'active' : '' }}" href="{{ route('coaches.index') }}">
                <span class="nav-icon" aria-hidden="true">▣</span> Coaches
            </a>

            
        <a class="nav-link {{ request()->routeIs('matches.*') ? 'active' : '' }}" href="{{ route('matches.index') }}">
                <span class="nav-icon" aria-hidden="true">⚔</span> Matches
        </a>
        </nav>
    </aside>

    <div class="app-main">
        <header class="topbar">
            <span class="fw-semibold">Football Management</span>
            <span class="text-secondary small">Administration</span>
        </header>
        <main class="main-content">
            @yield('content')
        </main>
    </div>
</body>
</html>
