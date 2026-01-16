@extends('layouts.user')

@section('content')
<style>
    /* Efek Hover untuk Card */
    .product-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: none;
        border-radius: 15px;
        overflow: hidden;
    }
    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
    }
    .card-img-container {
        position: relative;
        overflow: hidden;
    }
    .card-img-top {
        transition: transform 0.5s ease;
    }
    .product-card:hover .card-img-top {
        transform: scale(1.1);
    }
    .btn-detail {
        border-radius: 8px;
        font-weight: 600;
        letter-spacing: 0.5px;
    }
    .price-tag {
        font-size: 1.1rem;
        font-weight: 700;
    }
    .hero-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 60px 0;
        border-radius: 0 0 50px 50px;
        margin-bottom: 40px;
    }
</style>

<div class="hero-section text-center">
    <div class="container">
        <h1 class="display-4 font-weight-bold">Katalog Kerajinan UMKM</h1>
        <p class="lead">Temukan produk kerajinan tangan terbaik dari pengrajin lokal berbakat.</p>
        
        <div class="row justify-content-center mt-4">
            <div class="col-md-6">
                <form action="{{ route('user.index') }}" method="GET">
                    <div class="input-group mb-3 shadow-lg rounded-pill overflow-hidden bg-white p-1">
                        <input type="text" name="search" class="form-control border-0 px-4" placeholder="Cari produk kerajinan..." value="{{ request('search') }}">
                        <div class="input-group-append">
                            <button class="btn btn-primary px-4 rounded-pill" type="submit">
                                <i class="fas fa-search mr-2"></i>Cari
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-center flex-wrap">
            <a href="{{ route('user.index') }}" class="btn {{ !request('category_id') ? 'btn-primary' : 'btn-outline-primary' }} m-1 rounded-pill px-4 shadow-sm">Semua</a>
            @foreach(\App\Models\Category::all() as $cat)
                <a href="{{ route('user.index', ['category_id' => $cat->id]) }}" 
                   class="btn {{ request('category_id') == $cat->id ? 'btn-primary' : 'btn-outline-primary' }} m-1 rounded-pill px-4 shadow-sm">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="row">
        @forelse($products as $product)
            <div class="col-6 col-md-4 col-lg-3 mb-4">
                <div class="card h-100 shadow-sm product-card">
                    <div class="card-img-container">
                        <img class="card-img-top" src="{{ asset('storage/' . $product->image) }}" 
                             alt="{{ $product->name }}" 
                             style="height:220px; object-fit:cover;" 
                             onerror="this.onerror=null;this.src='https://placehold.co/400x400?text=No+Image';">
                        
                        @if($product->stock <= 5 && $product->stock > 0)
                            <span class="badge badge-warning position-absolute" style="top:10px; right:10px;">Stok Terbatas</span>
                        @elseif($product->stock <= 0)
                            <span class="badge badge-danger position-absolute" style="top:10px; right:10px;">Habis</span>
                        @endif
                    </div>

                    <div class="card-body d-flex flex-column p-3">
                        <small class="text-uppercase text-muted font-weight-bold mb-1" style="font-size: 0.7rem;">
                            {{ $product->category->name ?? 'Kategori' }}
                        </small>
                        <h6 class="card-title font-weight-bold text-dark mb-2" style="height: 40px; overflow: hidden;">
                            {{ $product->name }}
                        </h6>
                        <p class="text-primary price-tag mb-3">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </p>
                        
                        <a href="{{ route('user.show', $product->slug) }}" class="btn btn-primary btn-block btn-detail mt-auto py-2 shadow-sm">
                            <i class="fas fa-eye mr-1"></i> Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="fas fa-search fa-4x text-light mb-3"></i>
                <h4 class="text-muted">Produk tidak ditemukan...</h4>
                <a href="{{ route('user.index') }}" class="btn btn-link">Lihat semua produk</a>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-5 mb-5">
        {{ $products->links('pagination::bootstrap-4') }}
    </div>
</div>
@endsection