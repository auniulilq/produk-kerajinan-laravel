<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}">
    <link href="{{ asset('assets/vendor/fonts/circular-std/style.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/libs/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/fontawesome/css/fontawesome-all.css') }}">
    <title>Admin UMKM</title>
    
</head>
<body>
    <style>
    .dashboard-wrapper {
        display: flex;
        flex-direction: column;
        min-height: 100vh; /* Memastikan wrapper setinggi layar */
    }

    .dashboard-content {
        flex: 1; /* Mengisi ruang kosong agar footer terdorong ke bawah */
    }

    .footer {
        width: 100%;
        background-color: #fff;
        padding: 20px 0;
        border-top: 1px solid #e6e6f2;
    }
</style>
  <div class="dashboard-main-wrapper">
    @include('layouts.partials.navbar')
    @include('layouts.partials.sidebar')

    <div class="dashboard-wrapper">
        <div class="container-fluid dashboard-content">
            @yield('content')
        </div>
        
        @include('layouts.partials.footer')
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // 1. Notifikasi Global untuk Success/Error (Simpan & Update)
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });

    @if(session('success'))
        Toast.fire({
            icon: 'success',
            title: "{{ session('success') }}"
        });
    @endif

    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: "{{ session('error') }}"
        });
    @endif
@if ($errors->any())
    Swal.fire({
        icon: 'error',
        title: 'Form Belum Lengkap!',
        text: 'Silakan cek kembali inputan Anda.',
    });
@endif
    // 2. Konfirmasi Global untuk Aksi Hapus
    // Kita gunakan delegasi event agar bekerja pada semua tombol dengan class .btn-delete
    document.addEventListener('click', function (e) {
        if (e.target && e.target.classList.contains('btn-delete')) {
            e.preventDefault();
            const form = e.target.closest('form');
            
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data yang dihapus tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }
    });
</script>
    <script src="{{ asset('assets/vendor/jquery/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.js') }}"></script>
    <script src="{{ asset('assets/libs/js/main-js.js') }}"></script>
</body>
</html>