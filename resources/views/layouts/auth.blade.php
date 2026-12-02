<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | KonsultasiSekolah</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    @stack('styles')
</head>
<body class="@yield('body-class')">
<div class="login-page">
    <section class="login-left">
        @yield('left-panel')
    </section>

    <section class="login-right">
        @yield('right-panel')
    </section>
</div>
@stack('scripts')
</body>
</html>
