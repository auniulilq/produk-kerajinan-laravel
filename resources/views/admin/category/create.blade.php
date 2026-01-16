@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-xl-12">
        <div class="section-block">
            <h3 class="section-title">Tambah Kategori Kerajinan</h3>
        </div>
        
        <div class="card">
            <h5 class="card-header">Form Input Kategori</h5>
            <div class="card-body">
                {{-- Menampilkan Error jika ada --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Nama Kategori</label>        
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Anyaman Rotan" value="{{ old('name') }}" required>
                    </div>

                    <div class="row pt-2 mt-1">
                        <div class="col-sm-12">
                            <p class="text-right">
                                <button type="submit" class="btn btn-space btn-primary">Simpan Kategori</button>
                                <a href="{{ route('categories.index') }}" class="btn btn-space btn-secondary">Batal</a>
                            </p>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection