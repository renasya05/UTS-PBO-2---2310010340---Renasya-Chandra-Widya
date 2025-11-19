@extends('layouts.app')

@section('content')
<div class="container">

    <div class="card shadow-sm border-0" style="max-width: 600px; margin: auto;">
        <div class="card-header text-white" style="background-color: #ff69b4;">
            <h3 class="mb-0">Tambah Kategori</h3>
        </div>

        <div class="card-body">

            <form action="{{ route('categories.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Kategori</label>
                    <input type="text" class="form-control border-pink" 
                           name="nama_kategori" required>
                </div>

                <button class="btn text-white" style="background-color: #ff1493;">
                    Simpan
                </button>

                <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>

{{-- tambahan sedikit CSS pink --}}
<style>
    .border-pink {
        border: 2px solid #ff69b4 !important;
    }
</style>

@endsection