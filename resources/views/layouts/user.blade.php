<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem UMKM Kerajinan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <style>
        /* CSS Tambahan agar footer benar-benar di bawah */
        body { 
            background-color: #f8f9fa; 
        }
        
        /* Memastikan footer tetap di bawah meski konten sedikit */
        .footer {
            background-color: #fff;
            padding: 20px 0;
            border-top: 1px solid #e6e6f2;
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand font-weight-bold" href="{{ route('user.index') }}">
                <i class="fas fa-store mr-2"></i>Toko Kerajinan
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav ml-auto align-items-center">
                    @auth
                        @if(auth()->user()->role === 'user')
                            <a class="nav-link" href="{{ route('orders.me') }}">
                                <i class="fas fa-shopping-bag mr-1"></i> Pesanan Saya
                            </a>
                        @endif
                        @if(auth()->user()->role === 'admin')
                            <a class="nav-link" href="{{ route('products.index') }}">
                                <i class="fas fa-user-shield mr-1"></i> Kelola Admin
                            </a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="ml-2">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm ml-2">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </button>
                        </form>
                    @else
                        <a class="nav-link" href="{{ route('login') }}">Login</a>
                        <a class="nav-link btn btn-light text-primary btn-sm ml-lg-2 px-3" href="{{ route('register') }}">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1 mb-5">
        @yield('content')
    </main>