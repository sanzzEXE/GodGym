<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GodGym — @yield('title', 'Dashboard')</title>

    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;700&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">

    <link href="{{ asset('css/gym.css') }}" rel="stylesheet">
</head>
<body>

<aside class="sidebar">

    <div class="sidebar-logo">
        <span>⚡</span> GodGYm
    </div>

    <!-- DASHBOARD -->
    <a href="/"
       class="nav-item {{ request()->is('/') ? 'active' : '' }}">
        <span>🏠</span> Dashboard
    </a>

  
    <div class="nav-divider"></div>

    <div class="sidebar-footer">

        <!-- GANTI WARNA -->
        <a href="#"
           onclick="toggleTheme()"
           class="nav-item">
            <span>🎨</span> Theme
        </a>

        <!-- KELUAR -->
        <a href="/"
           class="nav-item">
            <span>🚪</span> Keluar
        </a>

    </div>

</aside>

<div class="main-wrapper">

    @if(session('success'))
        <div class="alert alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            ✗ {{ session('error') }}
        </div>
    @endif

    @yield('content')

</div>

<!-- DARK/LIGHT MODE -->
<script>
function toggleTheme() {
    document.body.classList.toggle('light-mode');
}
</script>

</body>
</html>