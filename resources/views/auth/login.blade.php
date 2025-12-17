<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PAPiKOS</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    <div class="login-wrapper">
        <div class="login-card slide-up">
            <div class="login-logo">
                <div class="login-logo-icon">🏠</div>
                <h1 class="login-title">PAPiKOS</h1>
                <p class="login-subtitle">Kos Noor - Portal Penghuni</p>
            </div>
            
            @if($errors->has('login'))
                <div class="alert alert-danger">
                    ❌ {{ $errors->first('login') }}
                </div>
            @endif
            
            <form method="POST" action="{{ url('/login') }}" class="login-form">
                @csrf
                
                <div class="form-group">
                    <label class="form-label">Username</label>
                    <input 
                        type="text" 
                        name="username" 
                        class="form-control" 
                        placeholder="Masukkan username"
                        value="{{ old('username') }}"
                        required 
                        autofocus
                    >
                </div>
                
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input 
                        type="password" 
                        name="password" 
                        class="form-control" 
                        placeholder="Masukkan password"
                        required
                    >
                </div>
                
                <button type="submit" class="btn btn-primary">
                    🔐 Masuk
                </button>
            </form>
            
            <div class="login-footer">
                &copy; {{ date('Y') }} PAPiKOS - Kos Noor Luxury Residence
            </div>
        </div>
    </div>
</body>
</html>
