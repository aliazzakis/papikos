<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - PAPiKOS</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    
    @stack('styles')
</head>
<body>
    <div class="app-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-brand">
                    <div class="sidebar-brand-icon">🏠</div>
                    <div>
                        <div class="sidebar-brand-text">PAPiKOS</div>
                        <div class="sidebar-brand-subtitle">Kos Noor Residence</div>
                    </div>
                </div>
            </div>
            
            <nav class="sidebar-nav">
                <div class="nav-section-title">Menu Utama</div>
                
                <div class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <span class="nav-link-icon">📊</span>
                        Dashboard
                    </a>
                </div>
                
                <div class="nav-item">
                    <a href="{{ route('kamar.index') }}" class="nav-link {{ request()->routeIs('kamar.*') ? 'active' : '' }}">
                        <span class="nav-link-icon">🚪</span>
                        Data Kamar
                    </a>
                </div>
                
                @if(auth()->user()->isAdmin())
                    <div class="nav-section-title">Kelola Data</div>
                    
                    <div class="nav-item">
                        <a href="{{ route('penghuni.index') }}" class="nav-link {{ request()->routeIs('penghuni.*') ? 'active' : '' }}">
                            <span class="nav-link-icon">👥</span>
                            Data Penghuni
                        </a>
                    </div>
                    
                    <div class="nav-item">
                        <a href="{{ route('sewa.index') }}" class="nav-link {{ request()->routeIs('sewa.*') ? 'active' : '' }}">
                            <span class="nav-link-icon">📋</span>
                            Sewa Kamar
                        </a>
                    </div>
                    
                    <div class="nav-section-title">Transaksi</div>
                    
                    <div class="nav-item">
                        <a href="{{ route('pembayaran.index') }}" class="nav-link {{ request()->routeIs('pembayaran.index') ? 'active' : '' }}">
                            <span class="nav-link-icon">💰</span>
                            Pembayaran Masuk
                        </a>
                    </div>
                    
                    <div class="nav-item">
                        <a href="{{ route('pengaduan.index') }}" class="nav-link {{ request()->routeIs('pengaduan.index') || request()->routeIs('pengaduan.tanggapi') ? 'active' : '' }}">
                            <span class="nav-link-icon">📩</span>
                            Pengaduan
                        </a>
                    </div>
                @else
                    <div class="nav-section-title">Pembayaran</div>
                    
                    <div class="nav-item">
                        <a href="{{ route('pembayaran.histori') }}" class="nav-link {{ request()->routeIs('pembayaran.histori') ? 'active' : '' }}">
                            <span class="nav-link-icon">📜</span>
                            Riwayat Pembayaran
                        </a>
                    </div>
                    
                    <div class="nav-item">
                        <a href="{{ route('pembayaran.create') }}" class="nav-link {{ request()->routeIs('pembayaran.create') ? 'active' : '' }}">
                            <span class="nav-link-icon">💳</span>
                            Bayar Kos
                        </a>
                    </div>
                    
                    <div class="nav-section-title">Pengaduan</div>
                    
                    <div class="nav-item">
                        <a href="{{ route('pengaduan.saya') }}" class="nav-link {{ request()->routeIs('pengaduan.saya') ? 'active' : '' }}">
                            <span class="nav-link-icon">📋</span>
                            Pengaduan Saya
                        </a>
                    </div>
                    
                    <div class="nav-item">
                        <a href="{{ route('pengaduan.create') }}" class="nav-link {{ request()->routeIs('pengaduan.create') ? 'active' : '' }}">
                            <span class="nav-link-icon">✏️</span>
                            Buat Pengaduan
                        </a>
                    </div>
                @endif
            </nav>
        </aside>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Navbar -->
            <header class="top-navbar">
                <h1 class="page-title">@yield('title', 'Dashboard')</h1>
                
                <div class="user-menu">
                    <div class="user-info">
                        <div class="user-name">{{ auth()->user()->nama }}</div>
                        <div class="user-role">{{ auth()->user()->role }}</div>
                    </div>
                    <div class="user-avatar">
                        {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
                    </div>
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm">
                            🚪 Logout
                        </button>
                    </form>
                </div>
            </header>
            
            <!-- Page Content -->
            <main class="page-content">
                @if(session('success'))
                    <div class="alert alert-success fade-in">
                        ✅ {{ session('success') }}
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="alert alert-danger fade-in">
                        ❌ {{ session('error') }}
                    </div>
                @endif
                
                @if($errors->any())
                    <div class="alert alert-danger fade-in">
                        <ul style="margin: 0; padding-left: 20px;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                @yield('content')
            </main>
        </div>
    </div>
    
    @stack('scripts')
</body>
</html>
