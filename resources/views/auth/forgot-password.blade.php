@extends('layouts.auth') {{-- Menggunakan layout polos yang kita buat sebelumnya --}}

@section('content')
<div class="splash-container">
    <div class="card">
        <div class="card-header text-center">
            <h2 class="mb-1">Lupa Password?</h2>
            <p>Masukkan email Anda untuk menerima link reset password.</p>
        </div>
        <div class="card-body">
            @if (session('status'))
                <div class="alert alert-success" role="alert">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="form-group">
                    <input class="form-control form-control-lg" type="email" name="email" placeholder="Alamat Email" required autofocus>
                </div>
                <div class="form-group pt-2">
                    <button class="btn btn-block btn-primary" type="submit">Kirim Link Reset</button>
                </div>
            </form>
        </div>
        <div class="card-footer bg-white">
            <p>Kembali ke <a href="{{ route('login') }}" class="text-secondary">Login.</a></p>
        </div>
    </div>
</div>
@endsection