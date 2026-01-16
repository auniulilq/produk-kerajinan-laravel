@extends('layouts.auth')

@section('content')
<style>
    /* Latar belakang dengan gradasi yang identik dengan register */
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .splash-container {
        width: 100%;
        max-width: 420px;
        padding: 15px;
    }
    .card {
        border: none;
        border-radius: 25px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        overflow: hidden;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
    }
    .card-header {
        background: white;
        border-bottom: none;
        padding: 45px 20px 10px;
    }
    .logo-title {
        color: #2d3748;
        font-size: 1.8rem;
        letter-spacing: 2px;
        text-transform: uppercase;
    }
    .splash-description {
        color: #718096;
        font-weight: 500;
        margin-top: 10px;
        display: block;
    }
    .form-control-lg {
        border-radius: 12px;
        font-size: 1rem;
        background-color: #f7fafc;
        border: 2px solid #edf2f7;
        padding: 12px 20px;
        transition: all 0.3s ease;
    }
    .form-control-lg:focus {
        background-color: #fff;
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    }
    .btn-login {
        background: linear-gradient(to right, #667eea, #764ba2);
        border: none;
        border-radius: 12px;
        padding: 14px;
        font-weight: 700;
        font-size: 1.1rem;
        letter-spacing: 1px;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 15px rgba(102, 126, 234, 0.3);
        color: white;
    }
    .footer-link {
        color: #667eea;
        font-weight: 600;
        transition: color 0.2s;
    }
    .footer-link:hover {
        color: #764ba2;
        text-decoration: none;
    }
    .custom-control-input:checked ~ .custom-control-label::before {
        background-color: #667eea;
        border-color: #667eea;
    }
</style>

<div class="splash-container">
    <div class="card">
        <div class="card-header text-center">
            <h2 class="logo-title font-weight-bold mb-0">UMKM <span class="text-primary">KERAJINAN</span></h2>
            <span class="splash-description">Selamat Datang Kembali!</span>
        </div>
        <div class="card-body p-4">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group mb-4">
                    <label class="small font-weight-bold text-muted mb-2">EMAIL</label>
                    <div class="input-group">
                        <input class="form-control form-control-lg" name="email" type="email" placeholder="Masukkan email anda" required autocomplete="off">
                    </div>
                </div>
                
                <div class="form-group mb-3">
                    <label class="small font-weight-bold text-muted mb-2">PASSWORD</label>
                    <input class="form-control form-control-lg" name="password" type="password" placeholder="******" required>
                </div>
                
                <div class="form-group d-flex justify-content-between align-items-center mb-4">
                    <div class="custom-control custom-checkbox">
                        <input class="custom-control-input" type="checkbox" name="remember" id="remember">
                        <label class="custom-control-label text-muted small" for="remember">Ingat Saya</label>
                    </div>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="small footer-link text-decoration-none">Lupa Password?</a>
                    @endif
                </div>

                <button type="submit" class="btn btn-primary btn-lg btn-block btn-login shadow-sm">
                    MASUK SEKARANG <i class="fas fa-sign-in-alt ml-2"></i>
                </button>
            </form>
        </div>
        <div class="card-footer bg-light border-0 py-3 text-center">
            <span class="text-muted small">Belum punya akun?</span> 
            <a href="{{ route('register') }}" class="footer-link small ml-1">Daftar Sekarang</a>
        </div>
    </div>
</div>
@endsection