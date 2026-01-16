@extends('layouts.auth')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .splash-container {
        width: 100%;
        max-width: 450px;
        padding: 15px;
    }
    .card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        overflow: hidden;
    }
    .card-header {
        background: white;
        border-bottom: none;
        padding: 40px 20px 20px;
    }
    .splash-description {
        font-size: 1.2rem;
        font-weight: 700;
        color: #4a5568;
        display: block;
        margin-top: 10px;
        letter-spacing: 1px;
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
    .btn-register {
        background: linear-gradient(to right, #667eea, #764ba2);
        border: none;
        border-radius: 12px;
        padding: 14px;
        font-weight: 700;
        font-size: 1.1rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: transform 0.2s;
    }
    .btn-register:hover {
        transform: translateY(-2px);
        box-shadow: 0 7px 14px rgba(0,0,0,0.1);
        opacity: 0.9;
    }
    .card-footer {
        background-color: #f8fafc;
        border-top: 1px solid #edf2f7;
        padding: 20px;
    }
    .footer-link {
        color: #667eea;
        font-weight: 600;
        text-decoration: none;
    }
    .footer-link:hover {
        text-decoration: underline;
    }
</style>

<div class="splash-container">
    <div class="card">
        <div class="card-header text-center">
            <h3 class="mb-1 font-weight-bold" style="color: #2d3748;">Handicraft Store</h3>
            <span class="splash-description text-muted">Aplikasi Pengelola UMKM</span>
        </div>
        <div class="card-body px-4 py-4">
            <form action="{{ route('register') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="small font-weight-bold text-muted">NAMA LENGKAP</label>
                    <input class="form-control form-control-lg" type="text" name="name" placeholder="Masukkan nama anda" required autofocus>
                </div>
                
                <div class="form-group">
                    <label class="small font-weight-bold text-muted">ALAMAT EMAIL</label>
                    <input class="form-control form-control-lg" type="email" name="email" placeholder="email@contoh.com" required>
                </div>
                
                <div class="row">
                    <div class="form-group col-md-6">
                        <label class="small font-weight-bold text-muted">PASSWORD</label>
                        <input class="form-control form-control-lg" type="password" name="password" placeholder="******" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label class="small font-weight-bold text-muted">KONFIRMASI</label>
                        <input class="form-control form-control-lg" type="password" name="password_confirmation" placeholder="******" required>
                    </div>
                </div>

                <div class="form-group mt-4">
                    <button type="submit" class="btn btn-primary btn-block btn-register text-white">
                        Daftar Sekarang <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                </div>
            </form>
        </div>
        <div class="card-footer text-center">
            <p class="mb-0 text-muted">Sudah punya akun? <a href="{{ route('login') }}" class="footer-link">Masuk di sini</a></p>
        </div>
    </div>
</div>
@endsection