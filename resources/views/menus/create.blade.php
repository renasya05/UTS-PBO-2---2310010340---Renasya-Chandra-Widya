@extends('layouts.app')

@section('content')
<style>
    .btn-pink { background-color:#ff4f9a; color:white; }
    .btn-pink:hover { background-color:#e74385; color:white; }
</style>

<div class="container py-4">

    <h3 class="fw-bold mb-3">Tambah Menu</h3>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <form action="{{ route('menus.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Menu</label>
                    <input type="text" name="nama_menu" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="harga" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori_id" class="form-select" required>
                        <option value="">-- Pilih --</option>
                        @foreach ($categories as $c)
                            <option value="{{ $c->id }}">{{ $c->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar Menu</label>
                    <input type="file" name="gambar" class="form-control">
                </div>

                <button class="btn btn-pink">Simpan</button>
            </form>

        </div>
    </div>
</div>
@endsection