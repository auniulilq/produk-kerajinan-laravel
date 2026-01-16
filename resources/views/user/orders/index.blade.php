@extends('layouts.user')

@section('content')
<style>
    .order-card {
        transition: all 0.3s ease;
        border-radius: 12px;
        border: 1px solid #eee;
        background: #fff;
    }
    .order-card:hover {
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        border-color: #007bff;
    }
    .status-badge {
        font-size: 0.75rem;
        padding: 5px 12px;
        border-radius: 50px;
        font-weight: 600;
        text-transform: uppercase;
    }
    .product-img-mini {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 10px;
    }
    .btn-action {
        border-radius: 8px;
        font-weight: 500;
    }
    .empty-state {
        padding: 80px 0;
    }
</style>

<div class="container mt-5 pb-5">
    {{-- HEADER SECTION --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <div>
            <h2 class="font-weight-bold text-dark"><i class="fas fa-shopping-bag text-primary mr-2"></i>Riwayat Pesanan</h2>
            <p class="text-muted mb-0">Kelola dan pantau status pesanan kerajinan Anda.</p>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="{{ route('user.index') }}" class="btn btn-primary shadow-sm px-4 btn-action">
                <i class="fas fa-plus mr-2"></i> Belanja Lagi
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    {{-- FILTER & SEARCH SECTION --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('orders.me') }}" class="row g-2 align-items-center">
                <div class="col-md-5 mb-2 mb-md-0">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                        </div>
                        <input type="text" name="search" class="form-control border-0 bg-light" placeholder="Cari nama produk..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-4 mb-2 mb-md-0">
                    <select name="status" class="form-control border-0 bg-light">
                        <option value="">Semua Status</option>
                        <option value="Diproses" @selected(request('status')=='Diproses')>🟡 Diproses</option>
                        <option value="Dikirim" @selected(request('status')=='Dikirim')>🔵 Dikirim</option>
                        <option value="Selesai" @selected(request('status')=='Selesai')>🟢 Selesai</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-dark btn-block btn-action">Filter Pesanan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ORDER LIST (GRID SYSTEM) --}}
    <div class="row">
        @forelse($orders as $order)
            <div class="col-12 mb-3">
                <div class="card order-card shadow-sm border-0">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            {{-- Info Tanggal & Status --}}
                            <div class="col-12 d-flex justify-content-between mb-3 pb-2 border-bottom">
                                <div>
                                    <span class="text-muted small"><i class="far fa-calendar-alt mr-1"></i> {{ $order->created_at->format('d M Y, H:i') }}</span>
                                </div>
                                <div>
                                    @php
                                        $badgeClass = [
                                            'Diproses' => 'bg-warning text-dark',
                                            'Dikirim'  => 'bg-primary text-white',
                                            'Selesai'  => 'bg-success text-white',
                                            'Dibatalkan' => 'bg-danger text-white'
                                        ][$order->status] ?? 'bg-secondary text-white';
                                    @endphp
                                    <span class="status-badge {{ $badgeClass }}">{{ $order->status }}</span>
                                </div>
                            </div>

                            {{-- Info Produk --}}
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <img src="{{ asset('storage/' . ($order->product->image ?? '')) }}" 
                                         class="product-img-mini mr-3 shadow-sm border"
                                         onerror="this.onerror=null;this.src='https://placehold.co/100x100?text=No+Img';">
                                    <div>
                                        <h5 class="font-weight-bold mb-1">{{ $order->product->name ?? 'Produk dihapus' }}</h5>
                                        <p class="text-muted small mb-0">Penerima: <strong>{{ $order->customer_name }}</strong></p>
                                        <p class="text-muted small mb-0">{{ $order->quantity }} Barang x Rp {{ number_format($order->product->price ?? 0, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                            </div>

                            {{-- Total Harga --}}
                            <div class="col-md-3 text-md-center mt-3 mt-md-0 border-left border-right">
                                <p class="text-muted small mb-1">Total Belanja</p>
                                <h5 class="font-weight-bold text-primary">Rp {{ number_format(($order->product->price ?? 0) * $order->quantity, 0, ',', '.') }}</h5>
                            </div>

                            {{-- Aksi --}}
                            <div class="col-md-3 text-md-right mt-3 mt-md-0">
                                @if($order->payment_proof)
                                    <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" class="btn btn-outline-info btn-sm btn-block mb-2 btn-action">
                                        <i class="fas fa-file-invoice mr-1"></i> Bukti Bayar
                                    </a>
                                @endif
                                <a href="{{ route('user.show', $order->product->slug ?? '#') }}" class="btn btn-light btn-sm btn-block btn-action">
                                    Beli Lagi
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            {{-- EMPTY STATE --}}
            <div class="col-12 text-center empty-state">
                <img src="https://cdn-icons-png.flaticon.com/512/2038/2038854.png" width="120" class="mb-4 opacity-50" style="filter: grayscale(1);">
                <h4 class="text-muted font-weight-bold">Belum Ada Pesanan</h4>
                <p class="text-muted">Sepertinya Anda belum memesan kerajinan apapun hari ini.</p>
                <a href="{{ route('user.index') }}" class="btn btn-primary btn-lg px-5 shadow btn-action">Cari Produk</a>
            </div>
        @endforelse
    </div>

    {{-- PAGINATION --}}
    <div class="mt-4 d-flex justify-content-center">
        {{ $orders->appends(request()->query())->links('pagination::bootstrap-4') }}
    </div>
</div>
@endsection