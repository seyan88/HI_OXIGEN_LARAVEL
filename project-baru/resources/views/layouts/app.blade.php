<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - {{ config('app.name', 'Laravel') }}</title>
    
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}">
    @stack('styles')
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand">
            <img src="{{ asset('assets/img/logo.png') }}" alt="Logo" class="navbar-logo" onerror="this.style.display='none'">
            <span class="navbar-title">{{ config('app.name', 'Laravel') }}</span>
        </div>
        <div class="navbar-user">
            <span class="user-name">Sulastian Setiadi</span>
            <span class="user-role">({{ ucfirst($role ?? 'Ketua') }})</span>
            <a href="{{ url('/login') }}" class="btn-logout">Logout</a>
        </div>
    </nav>

    <div class="dashboard-wrapper" style="display: flex;">
        
        <aside class="sidebar">
            <ul class="sidebar-menu">
                {{-- Logika sederhana Blade untuk mengganti menu berdasarkan variabel $role --}}
                @if(($role ?? 'ketua') === 'staff')
                    <li class="{{ request()->is('staff/dashboard') ? 'active' : '' }}">
                        <a href="{{ url('staff/dashboard') }}">
                            <span class="icon">📊</span> <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="{{ request()->is('staff/mahasiswa*') ? 'active' : '' }}">
                        <a href="{{ url('staff/mahasiswa') }}">
                            <span class="icon">👥</span> <span>Data Mahasiswa</span>
                        </a>
                    </li>
                    <li class="{{ request()->is('staff/keanggotaan*') ? 'active' : '' }}">
                        <a href="{{ url('staff/keanggotaan') }}">
                            <span class="icon">📋</span> <span>Keanggotaan</span>
                        </a>
                    </li>
                    <li class="{{ request()->is('staff/absensi*') ? 'active' : '' }}">
                        <a href="{{ url('staff/absensi') }}">
                            <span class="icon">✅</span> <span>Absensi</span>
                        </a>
                    </li>
                @else
                    <li class="{{ request()->is('ketua/dashboard') ? 'active' : '' }}">
                        <a href="{{ url('ketua/dashboard') }}">
                            <span class="icon">📊</span> <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="menu-section">
                        <span>APPROVAL</span>
                    </li>
                    <li class="{{ request()->is('ketua/approval/absensi') ? 'active' : '' }}">
                        <a href="{{ url('ketua/approval/absensi') }}">
                            <span class="icon">✅</span> <span>Approval Absensi</span>
                        </a>
                    </li>
                    <li class="{{ request()->is('ketua/approval/status') ? 'active' : '' }}">
                        <a href="{{ url('ketua/approval/status') }}">
                            <span class="icon">📋</span> <span>Approval Status</span>
                        </a>
                    </li>
                    <li class="menu-section">
                        <span>MANAJEMEN</span>
                    </li>
                    <li class="{{ request()->is('ketua/periode*') ? 'active' : '' }}">
                        <a href="{{ url('ketua/periode') }}">
                            <span class="icon">📅</span> <span>Periode</span>
                        </a>
                    </li>
                    <li class="{{ request()->is('ketua/laporan*') ? 'active' : '' }}">
                        <a href="{{ url('ketua/laporan') }}">
                            <span class="icon">📄</span> <span>Laporan</span>
                        </a>
                    </li>
                @endif
            </ul>
        </aside>

        <main class="main-content" style="flex: 1; padding: 20px;">
            @yield('content')
        </main>

    </div>

    <footer class="footer">
        <p>&copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }} - Humaniora Internal. All rights reserved.</p>
    </footer>
    
    <script src="{{ asset('assets/js/validation.js') }}"></script>
    <script src="{{ asset('assets/js/dashboard.js') }}"></script>
    @stack('scripts')
</body>
</html>