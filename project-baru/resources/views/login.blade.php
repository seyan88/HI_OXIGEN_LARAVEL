<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - {{ config('app.name', 'HI-Oxigen Laravel') }}</title>
    
    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <div class="login-header">
                <img src="{{ asset('assets/img/logo.png') }}" alt="Logo" class="logo" onerror="this.style.display='none'">
                <h1>{{ config('app.name', 'HI-Oxigen Laravel') }}</h1>
                <p>Sistem Manajemen Keanggotaan & Absensi</p>
            </div>
            
            {{-- 
            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif 
            --}}
            
            <form class="login-form">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required autofocus>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <div style="display: flex; gap: 10px; margin-top: 15px;">
                    <a href="{{ url('/ketua/dashboard') }}" class="btn btn-primary" style="flex: 1; text-align: center; text-decoration: none;">Login Ketua</a>
                    
                    <a href="{{ url('/staff/dashboard') }}" class="btn" style="flex: 1; text-align: center; text-decoration: none; background-color: #6c757d; color: white; border: none; border-radius: 4px; cursor: pointer; padding: 10px;">Login Staff</a>
                </div>
            </form>
            
            <div class="login-footer">
                <p>&copy; {{ date('Y') }} Humaniora Internal</p>
            </div>
        </div>
    </div>
    
    <script src="{{ asset('assets/js/auth.js') }}"></script>
</body>
</html>