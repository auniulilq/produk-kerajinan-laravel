@extends('layouts.auth')

@section('content')
<div class="splash-container">
    <div class="card">
        <div class="card-header text-center">
            <h2 class="mb-1">Reset Password</h2>
            <p>Silakan buat password baru Anda.</p>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('password.store') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div class="form-group">
                    <input class="form-control form-control-lg" type="email" name="email" value="{{ old('email', $request->email) }}" required readonly>
                </div>
                <div class="form-group">
                    <input class="form-control form-control-lg" type="password" name="password" placeholder="Password Baru" required>
                </div>
                <div class="form-group">
                    <input class="form-control form-control-lg" type="password" name="password_confirmation" placeholder="Konfirmasi Password" required>
                </div>
                <div class="form-group pt-2">
                    <button class="btn btn-block btn-primary" type="submit">Update Password</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection