@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-xl-12">
        <div class="page-header">
            <h2 class="pageheader-title">Data Pemesanan</h2>
            <p class="pageheader-text">Kelola semua pesanan dari pengguna</p>
        </div>
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-8">
        <form method="GET" class="form-inline">
            <input type="text" name="search" class="form-control" placeholder="Cari pelanggan/produk..." value="{{ request('search') }}">
            <select name="status" class="form-control ml-2">
                <option value="">Semua Status</option>
                <option value="Diproses" {{ request('status')=='Diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="Dikirim" {{ request('status')=='Dikirim' ? 'selected' : '' }}>Dikirim</option>
                <option value="Selesai" {{ request('status')=='Selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
            <button class="btn btn-primary ml-2" type="submit">Filter</button>
            @if(request()->has('search') || request()->has('status'))
                <a href="{{ route('orders.index') }}" class="btn btn-secondary ml-1">Reset</a>
            @endif
        </form>
    </div>
</div>

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Daftar Pesanan</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th width="50px">No</th>
                                <th>Nama Pelanggan</th> 
                                <th>Produk</th>
                                <th>Total</th>
                                <th class="text-center">Bukti Bayar</th> 
                                <th>Status</th>
                                <th width="100px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $key => $order)
                            <tr>
                                {{-- Penomoran urut berdasarkan pagination --}}
                                <td>{{ $orders->firstItem() + $key }}</td>
                                <td>
                                    <strong>{{ $order->customer_name }}</strong><br>
                                    <small class="text-muted">{{ $order->phone_number }}</small>
                                </td>
                                <td>{{ $order->product->name }} <small>(x{{ $order->quantity }})</small></td>
                                <td class="font-weight-bold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    @if($order->payment_proof)
                                        <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank">
                                            <img src="{{ asset('storage/' . $order->payment_proof) }}" 
                                                 style="width: 45px; height: 45px; object-fit: cover;" 
                                                 class="rounded border shadow-sm">
                                        </a>
                                    @else
                                        <span class="badge badge-light text-muted border">Belum ada</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-{{ $order->status == 'Selesai' ? 'success' : ($order->status == 'Dikirim' ? 'info' : 'primary') }}">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-info btn-block">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">Data pesanan tidak ditemukan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Bagian Pagination --}}
                <div class="mt-4 d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small">
                            Menampilkan {{ $orders->firstItem() ?? 0 }} sampai {{ $orders->lastItem() ?? 0 }} dari {{ $orders->total() }} pesanan
                        </p>
                    </div>
                    <div>
                        {{ $orders->appends(request()->query())->links('pagination::bootstrap-4') }}
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection