@extends('layouts.app')

@section('content')
<style>
    .btn-pink { background-color:#ff4f9a; color:white; }
    .btn-pink:hover { background-color:#e74385; color:white; }
</style>

<div class="container py-4">

    {{-- JUDUL TENGAH --}}
    <h3 class="fw-bold text-pink text-center mb-3">Data Menu</h3>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <table class="table table-hover align-middle text-center">

                {{-- TOMBOL DI DALAM TABEL --}}
                <tr>
                    <td colspan="5" class="text-end pb-3">
                        <a href="{{ route('menus.create') }}" class="btn btn-pink">
                            Tambah Menu
                        </a>
                    </td>
                </tr>

                <thead class="table-light">
                    <tr>
                        <th>Nama Menu</th>
                        <th>Harga</th>
                        <th>Kategori</th>
                        <th>Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                @foreach ($menus as $m)
                <tr>
                    <td>{{ $m->nama_menu }}</td>
                    <td>Rp {{ number_format($m->harga) }}</td>
                    <td>{{ $m->category->nama_kategori }}</td>
                    <td>
                        @if ($m->gambar)
                            <img src="{{ asset('storage/'.$m->gambar) }}" width="80" class="rounded shadow">
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('menus.show', $m->id) }}" class="btn btn-info btn-sm">Detail</a>
                        <a href="{{ route('menus.edit', $m->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('menus.destroy', $m->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Yakin ingin menghapus?')" 
                                    class="btn btn-danger btn-sm">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach

            </table>

        </div>
    </div>
</div>
@endsection
