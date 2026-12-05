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
        <div class="sidebar-trigger" tabindex="0" aria-label="Buka navigasi" role="button"></div>
        <aside class="admin-sidebar" id="admin-sidebar">
            <a class="admin-brand" href="@yield('brand-href')" aria-label="KonsultasiSekolah">
                <span class="brand-mark" aria-hidden="true">K</span>
                <span>KonsultasiSekolah</span>
            </a>

            <p class="sidebar-label">Navigasi</p>
            <nav aria-label="@yield('nav-label', 'Navigasi utama')">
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
    <script>
        (function () {
            var shell = document.querySelector('.admin-shell');
            var trigger = document.querySelector('.sidebar-trigger');
            var sidebar = document.getElementById('admin-sidebar');
            if (!shell || !trigger || !sidebar) return;
            var closeTimer;
            function open() {
                clearTimeout(closeTimer);
                shell.classList.add('sidebar-open');
            }
            function close() {
                clearTimeout(closeTimer);
                closeTimer = setTimeout(function () {
                    shell.classList.remove('sidebar-open');
                }, 180);
            }
            trigger.addEventListener('mouseenter', open);
            sidebar.addEventListener('mouseenter', open);
            trigger.addEventListener('mouseleave', close);
            sidebar.addEventListener('mouseleave', close);
            trigger.addEventListener('focus', open);
            trigger.addEventListener('blur', close);
            sidebar.addEventListener('focusin', open);
            sidebar.addEventListener('focusout', function (e) {
                if (!sidebar.contains(e.relatedTarget)) close();
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
