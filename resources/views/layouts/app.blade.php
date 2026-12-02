<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | KonsultasiSekolah</title>
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
    @stack('styles')
</head>
<body class="@yield('body-class', 'admin-dashboard student-dashboard')">
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <a class="admin-brand" href="@yield('brand-href')">
                <span class="brand-mark">K</span>
                <span>KonsultasiSekolah</span>
            </a>

            <p class="sidebar-label">Menu utama</p>
            <nav aria-label="@yield('nav-label', 'Navigasi')">
                @yield('sidebar-nav')
            </nav>

            <div class="student-sidebar-footer">
                <div class="student-sidebar-user">
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>@yield('user-role-label')</span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="student-logout" type="submit">
                        <x-icon name="logout" />
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <main class="admin-main admin-overview">
            @yield('content')
        </main>
    </div>
    @stack('scripts')
</body>
</html>
