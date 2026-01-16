@extends('layouts.user')

@section('content')
<div class="container mt-5 pb-5">
    <div class="row">
        {{-- SISI KIRI: GAMBAR PRODUK --}}
        <div class="col-md-4 text-center">
            <div class="sticky-top" style="top: 20px;">
                <img src="{{ asset('storage/' . $product->image) }}" 
                     alt="{{ $product->name }}" 
                     style="width: 100%; max-width: 300px; height: 300px; object-fit: cover; border-radius: 15px;"
                     class="shadow-sm border"
                     onerror="this.onerror=null;this.src='https://placehold.co/300x300?text=No+Image';">
                
                <div class="mt-3">
                    <span class="badge badge-info px-3 py-2">{{ $product->category->name }}</span>
                    <p class="text-muted mt-2">Stok Tersedia: <strong>{{ $product->stock }}</strong></p>
                </div>
            </div>
        </div>

        {{-- SISI KANAN: DETAIL & FORM --}}
        <div class="col-md-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0">
                    <li class="breadcrumb-item"><a href="{{ route('user.index') }}">Katalog</a></li>
                    <li class="breadcrumb-item active">{{ $product->category->name }}</li>
                </ol>
            </nav>
            
            <h2 class="font-weight-bold">{{ $product->name }}</h2>
            <h3 class="text-primary mb-4">Rp {{ number_format($product->price, 0, ',', '.') }}</h3>
            
            <div class="card border-0 mb-4">
                <div class="card-body p-0">
                    <h5 class="font-weight-bold">Deskripsi Produk</h5>
                    <p class="text-justify text-secondary">{{ $product->description }}</p>
                </div>
            </div>

            <hr>

            @auth
            <div class="card shadow-sm border-0">
                <div class="card-body bg-light rounded">
                    <h5 class="card-title font-weight-bold mb-4">
                        <i class="fas fa-file-invoice-dollar mr-2"></i>Form Pemesanan & Pembayaran
                    </h5>

                    {{-- BOX INSTRUKSI PEMBAYARAN --}}
                    <div class="alert alert-info border-0 shadow-sm mb-4">
                        <h6 class="font-weight-bold"><i class="fas fa-university mr-2"></i> Instruksi Pembayaran:</h6>
                        <p class="mb-2 small">Silakan transfer sesuai total harga ke rekening di bawah ini:</p>
                        <div class="bg-white p-3 rounded border">
                            <div class="d-flex justify-content-between align-items-center">
                                <span><strong>Bank BCA</strong></span>
                                <span class="text-primary font-weight-bold" style="font-size: 1.1rem;">1234-567-890</span>
                            </div>
                            <div class="d-flex justify-content-between mt-1">
                                <span>Atas Nama:</span>
                                <strong>PT Kerajinan UMKM</strong>
                            </div>
                        </div>
                        <p class="mt-2 mb-0 small text-danger font-italic">*Pesanan hanya akan dikirim setelah bukti transfer diunggah.</p>
                    </div>
                    
                    <form action="{{ route('orders.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label class="font-weight-bold">Nama Penerima</label>
                                <input type="text" name="customer_name" class="form-control" placeholder="Nama Lengkap" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="font-weight-bold">No. HP / WhatsApp</label>
                                <input type="text" name="phone_number" class="form-control" placeholder="Contoh: 08123456789" required>
                            </div>
                        </div>

                        <div class="row align-items-end">
                            <div class="form-group col-md-4">
                                <label class="font-weight-bold">Jumlah Beli</label>
                                <input type="number" id="qtyInput" name="quantity" class="form-control" min="1" max="{{ $product->stock }}" value="1" required>
                            </div>
                            <div class="form-group col-md-8 text-right">
                                <label class="text-muted mb-0">Total yang Harus Dibayar:</label>
                                <h3 class="text-success font-weight-bold" id="totalDisplay">Rp {{ number_format($product->price, 0, ',', '.') }}</h3>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Alamat Pengiriman</label>
                            <textarea name="address" class="form-control" rows="3" placeholder="Alamat Lengkap Pengiriman" required></textarea>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Upload Bukti Pembayaran</label>
                            <div class="custom-file">
                                <input type="file" name="payment_proof" class="custom-file-input" id="payment_proof" accept="image/*" required>
                                <label class="custom-file-label" for="payment_proof">Pilih foto bukti transfer...</label>
                            </div>
                            <small class="text-muted">Format: JPG, PNG, JPEG. Maks: 2MB</small>
                        </div>

                        <div class="mt-4">
                            @if($product->stock > 0)
                                <button type="submit" class="btn btn-success btn-lg px-5 shadow-sm">
                                    <i class="fas fa-shopping-cart mr-2"></i>Konfirmasi & Pesan
                                </button>
                            @else
                                <button class="btn btn-danger btn-lg disabled" disabled>Stok Habis</button>
                            @endif
                            <a href="{{ route('user.index') }}" class="btn btn-outline-secondary btn-lg">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
            @else
            <div class="alert alert-warning shadow-sm border-0 py-4">
                <div class="text-center">
                    <i class="fas fa-lock fa-2x mb-3 text-warning"></i>
                    <h5>Ingin memesan produk ini?</h5>
                    <p>Silakan <a href="{{ route('login') }}" class="font-weight-bold">Login</a> atau <a href="{{ route('register') }}" class="font-weight-bold">Daftar</a> terlebih dahulu.</p>
                </div>
            </div>
            @endauth
        </div>
    </div>
</div>

{{-- SCRIPT HITUNG TOTAL OTOMATIS --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const price = {{ $product->price }};
        const qtyInput = document.getElementById('qtyInput');
        const totalDisplay = document.getElementById('totalDisplay');

        // Update total saat jumlah berubah
        qtyInput.addEventListener('input', function() {
            let total = price * this.value;
            totalDisplay.innerText = 'Rp ' + total.toLocaleString('id-ID');
        });

        // Menampilkan nama file yang dipilih pada input bootstrap
        document.querySelector('.custom-file-input').addEventListener('change', function(e) {
            let fileName = e.target.files[0].name;
            let nextSibling = e.target.nextElementSibling;
            nextSibling.innerText = fileName;
        });
    });
</script>
@endsection