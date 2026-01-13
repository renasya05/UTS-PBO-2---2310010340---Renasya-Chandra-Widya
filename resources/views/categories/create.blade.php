<x-app-layout>
    <h2>Tambah Kategori</h2>

    <form method="POST" action="{{ route('categories.store') }}">
        @csrf

        <input type="text" name="nama_kategori" placeholder="Nama Kategori" required>

        <br><br>
        <button>Simpan</button>
    </form>
</x-app-layout>
