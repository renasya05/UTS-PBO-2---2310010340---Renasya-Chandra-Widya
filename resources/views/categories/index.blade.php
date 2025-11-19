@extends('layouts.app')

@section('content')
<style>
    .btn-pink { background-color:#ff4f9a; color:white; }
    .btn-pink:hover { background-color:#e74385; color:white; }
</style>

<div class="container py-4">

    {{-- JUDUL TENGAH --}}
    <h3 class="fw-bold text-pink text-center mb-3">Data Kategori</h3>

    {{-- WRAPPER UNTUK MENENGAHKAN CARD --}}
    <div class="d-flex justify-content-center">

        <div class="card shadow-sm border-0" style="width: 60%;">

            <div class="card-body">

                <table class="table table-hover align-middle text-center">

                    {{-- TOMBOL DI DALAM TABEL --}}
                    <tr>
                        <td colspan="3" class="text-end pb-3">
                            <a href="{{ route('categories.create') }}" class="btn btn-pink">
                                Tambah Kategori
                            </a>
                        </td>
                    </tr>

                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nama Kategori</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    @foreach ($categories as $c)
                    <tr>
                        <td>{{ $c->id }}</td>
                        <td>{{ $c->nama_kategori }}</td>

                        <td>
                            <a href="{{ route('categories.edit', $c->id) }}" 
                               class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('categories.destroy', $c->id) }}" 
                                  method="POST" class="d-inline">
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

    </div>{{-- END WRAPPER --}}

</div>
@endsection
