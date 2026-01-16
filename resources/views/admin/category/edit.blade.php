@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <h5 class="card-header">Edit Kategori</h5>
            <div class="card-body">
                <form action="{{ route('categories.update', $category->id) }}" method="POST">
                    @csrf
                    @method('PUT') {{-- PENTING: Laravel butuh ini untuk proses Update --}}
                    
                    <div class="form-group">
                        <label>Nama Kategori</label>        
                        <input type="text" name="name" class="form-control" value="{{ $category->name }}" required>
                    </div>

                    <div class="row pt-2 mt-1">
                        <div class="col-sm-12">
                            <p class="text-right">
                                <button type="submit" class="btn btn-primary">Update Kategori</button>
                                <a href="{{ route('categories.index') }}" class="btn btn-secondary">Batal</a>
                            </p>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection