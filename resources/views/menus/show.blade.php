@extends('layouts.app')

@section('content')
<style>
    .btn-pink { background-color:#ff4f9a; color:white; }
    .btn-pink:hover { background-color:#e74385; color:white; }
</style>

<div class="container py-4">

    <h3 class="fw-bold mb-3">Detail Menu</h3>

    <div class="card shadow-sm border-0 p-4">

        <p><strong>Nama Menu:</strong> {{ $menu->nama_menu }}</p>
        <p><strong>Deskripsi:</strong> {{ $menu->deskripsi }}</p>
        <p><strong>Harga:</strong> Rp {{ number_format($menu->harga) }}</p>
        <p><strong>Kategori:</strong> {{ $menu->category->nama_kategori }}</p>

        <p><strong>Gambar:</strong></p>
        @if ($menu->gambar)
            <img src="{{ asset('storage/'.$menu->gambar) }}" width="220" class="rounded shadow">
        @else
            <p class="text-muted fst-italic">Tidak ada gambar</p>
        @endif

    </div>

    <a href="{{ route('menus.index') }}" class="btn btn-secondary mt-3">Kembali</a>

</div>
@endsection