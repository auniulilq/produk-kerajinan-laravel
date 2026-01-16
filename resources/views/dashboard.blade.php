@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
        <div class="page-header">
            <h2 class="pageheader-title">Selamat Datang, {{ Auth::user()->name }}!</h2>
            <p class="pageheader-text">Ini adalah panel kendali UMKM Kerajinan Anda.</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5>Total Produk</h5>
                <h2>120</h2>
            </div>
        </div>
    </div>
</div>
@endsection