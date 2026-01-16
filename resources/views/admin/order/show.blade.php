@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-xl-12">
        <div class="page-header">
            <h2 class="pageheader-title">Detail Pemesanan #{{ $order->id }}</h2>
        </div>
    </div>
</div>

<div class="row">
    {{-- SISI KIRI: INFORMASI PESANAN --}}
    <div class="col-xl-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Informasi Lengkap Pesanan</h5>
                {{-- Badge Status Dinamis --}}
                @php
                    $badgeColor = [
                        'Diproses' => 'primary',
                        'Dikirim' => 'info',
                        'Selesai' => 'success',
                        'Dibatalkan' => 'danger'
                    ][$order->status] ?? 'secondary';
                @endphp
                <span class="badge badge-{{ $badgeColor }} px-3 py-2">
                    <i class="fas fa-info-circle mr-1"></i> {{ $order->status }}
                </span>
            </div>
            
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-4 text-muted">Akun Pemesan</dt>
                    <dd class="col-sm-8">{{ $order->user->name }} ({{ $order->user->email }})</dd>

                    <hr class="col-12">

                    <dt class="col-sm-4">Nama Penerima</dt>
                    <dd class="col-sm-8 font-weight-bold text-dark">{{ $order->customer_name }}</dd>

                    <dt class="col-sm-4">No. HP / WhatsApp</dt>
                    <dd class="col-sm-8">
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->phone_number) }}" target="_blank" class="btn btn-sm btn-success py-0">
                            <i class="fab fa-whatsapp"></i> {{ $order->phone_number }}
                        </a>
                    </dd>

                    <dt class="col-sm-4">Alamat Pengiriman</dt>
                    <dd class="col-sm-8">{{ $order->address }}</dd>

                    <hr class="col-12">

                    <dt class="col-sm-4 text-muted">Produk</dt>
                    <dd class="col-sm-8">{{ $order->product->name }} (x{{ $order->quantity }})</dd>

                    <dt class="col-sm-4">Total Harga</dt>
                    <dd class="col-sm-8 text-primary font-weight-bold" style="font-size: 1.2rem;">
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </dd>
                </dl>

                <hr>

                {{-- FORM UPDATE STATUS (Hanya muncul jika tidak dibatalkan) --}}
                @if($order->status !== 'Dibatalkan')
                    <form action="{{ route('orders.update', $order->id) }}" method="POST" class="mt-3">
                        @csrf
                        @method('PUT')
                        <div class="form-group d-flex align-items-center">
                            <label class="mr-3 font-weight-bold">Ubah Status:</label>
                            <select name="status" class="form-control w-auto mr-2">
                                <option value="Diproses" @selected($order->status=='Diproses')>Diproses</option>
                                <option value="Dikirim" @selected($order->status=='Dikirim')>Dikirim</option>
                                <option value="Selesai" @selected($order->status=='Selesai')>Selesai</option>
                            </select>
                            <button type="submit" class="btn btn-primary px-4 shadow-sm">Simpan Perubahan</button>
                        </div>
                    </form>

                    {{-- TOMBOL PEMBATALAN --}}
                    <div class="mt-5 pt-3 border-top">
                        <h6 class="text-danger font-weight-bold">Pembatalan Pesanan</h6>
                        <p class="text-muted small">Klik tombol di bawah jika pesanan tidak valid atau stok habis. Stok akan otomatis kembali ke gudang.</p>
                        <form action="{{ route('admin.orders.cancel', $order->id) }}" method="POST" onsubmit="return confirm('Batalkan pesanan ini? Stok produk akan bertambah kembali.')">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="fas fa-times-circle"></i> Batalkan Pesanan Ini
                            </button>
                        </form>
                    </div>
                @else
                    {{-- Tampilan jika sudah dibatalkan --}}
                    <div class="alert alert-danger mt-4 border-0 shadow-sm">
                        <i class="fas fa-ban mr-2"></i> <strong>Pesanan Dibatalkan.</strong> Transaksi ini sudah tidak aktif dan stok telah dikembalikan.
                    </div>
                @endif
            </div>

            <div class="card-footer bg-white">
                <a href="{{ route('orders.index') }}" class="btn btn-secondary shadow-sm">
                    <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                </a>
            </div>
        </div>
    </div>

    {{-- SISI KANAN: BUKTI PEMBAYARAN --}}
    <div class="col-xl-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white text-center">
                <h5 class="mb-0">Bukti Pembayaran</h5>
            </div>
            <div class="card-body text-center">
                @if($order->payment_proof)
                    <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank">
                        <img src="{{ asset('storage/' . $order->payment_proof) }}" 
                             alt="Bukti Bayar" 
                             class="img-fluid rounded border shadow-sm"
                             style="max-height: 450px; cursor: zoom-in;">
                    </a>
                    <p class="text-muted mt-3 small"><i class="fas fa-search-plus"></i> Klik gambar untuk melihat ukuran penuh</p>
                @else
                    <div class="py-5 bg-light rounded border border-dashed">
                        <i class="fas fa-image-slash fa-3x text-muted mb-3 d-block"></i>
                        <p class="text-muted mb-0 font-italic">Pembeli belum mengunggah bukti pembayaran.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection