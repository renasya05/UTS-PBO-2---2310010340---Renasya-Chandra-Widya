@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold text-pink-600 mb-6">
    Tambah Menu
</h1>

<form action="{{ route('menus.store') }}"
      method="POST"
      enctype="multipart/form-data"
      class="bg-white p-6 rounded-xl shadow max-w-xl">

    @csrf

    <!-- Nama -->
    <div class="mb-4">
        <label class="block font-medium">Nama Menu</label>
        <input type="text" name="nama_menu"
               class="w-full border rounded p-2"
               required>
    </div>

    <!-- Kategori -->
    <div class="mb-4">
        <label class="block font-medium">Kategori</label>
        <select name="kategori_id" class="w-full border rounded p-2" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">
                    {{ $category->nama_kategori }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- Harga -->
    <div class="mb-4">
        <label class="block font-medium">Harga</label>
        <input type="number" name="harga"
               class="w-full border rounded p-2"
               required>
    </div>

    <!-- DESKRIPSI -->
    <div class="mb-4">
        <label class="block font-medium">Deskripsi</label>
        <textarea name="deskripsi"
                  class="w-full border rounded p-2"
                  rows="3"
                  placeholder="Contoh: Burger keju dengan saus spesial 🍔"></textarea>
    </div>

    <!-- Gambar -->
    <div class="mb-4">
        <label class="block font-medium">Gambar</label>
        <input type="file" name="gambar">
    </div>

    <button type="submit"
            style="background:pink;padding:10px 20px;border-radius:8px;">
        Simpan
    </button>

</form>

@endsection
