@extends('layouts.app')

@section('content')
<style>
    .btn-pink { background-color:#ff4f9a; color:white; }
    .btn-pink:hover { background-color:#e74385; color:white; }
</style>

<div class="container py-4">

    <h3 class="fw-bold mb-3">Edit Menu</h3>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <form action="{{ route('menus.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Menu</label>
                    <input type="text" name="nama_menu" class="form-control" value="{{ $menu->nama_menu }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control">{{ $menu->deskripsi }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="harga" class="form-control" value="{{ $menu->harga }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori_id" class="form-select" required>
                        @foreach ($categories as $c)
                            <option value="{{ $c->id }}" {{ $menu->kategori_id == $c->id ? 'selected' : '' }}>
                                {{ $c->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar Menu</label><br>
                    @if ($menu->gambar)
                        <img src="{{ asset('storage/'.$menu->gambar) }}" width="120" class="rounded mb-2 shadow">
                    @endif
                    <input type="file" name="gambar" class="form-control">
                </div>

                <button class="btn btn-pink">Update</button>
            </form>

        </div>
    </div>

</div>
@endsection