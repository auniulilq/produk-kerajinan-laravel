@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
        <div class="page-header">
            <h2 class="pageheader-title">Data Kategori Kerajinan</h2>
            <p class="pageheader-text">Manajemen kategori kerajinan</p>
        </div>
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-4">
        <form action="{{ route('categories.index') }}" method="GET" class="d-flex">
            <input type="text" name="search" class="form-control" placeholder="Cari kategori..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-primary ml-2">Cari</button>
            @if(request('search'))
                <a href="{{ route('categories.index') }}" class="btn btn-secondary ml-1">Reset</a>
            @endif
        </form>
    </div>
</div>

<div class="row">
    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Daftar Kategori</h5>
                <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm">Tambah Kategori</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered first">
                        <thead>
                            <tr>
                                <th width="50px">No</th>
                                <th>Nama Kategori</th>
                                <th width="200px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $key => $cat)
                            <tr>
                                {{-- Penomoran otomatis menyesuaikan halaman --}}
                                <td>{{ $categories->firstItem() + $key }}</td>
                                <td>{{ $cat->name }}</td>
                                <td>
                                    <a href="{{ route('categories.edit', $cat->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    
                                    <form action="{{ route('categories.destroy', $cat->id) }}" method="POST" style="display:inline" class="delete-form">
                                        @csrf 
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">Data kategori tidak ditemukan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION DI BAWAH TABEL --}}
                <div class="mt-4 d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small mb-0">
                            Menampilkan {{ $categories->firstItem() ?? 0 }} sampai {{ $categories->lastItem() ?? 0 }} dari {{ $categories->total() }} kategori
                        </p>
                    </div>
                    <div>
                        {{ $categories->appends(request()->query())->links('pagination::bootstrap-4') }}
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Konfirmasi hapus sederhana
    $('.delete-form').submit(function(e){
        return confirm('Apakah Anda yakin ingin menghapus kategori ini? Menghapus kategori mungkin akan berpengaruh pada produk terkait.');
    });
</script>
@endpush