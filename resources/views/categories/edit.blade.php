<x-app-layout>
    <h2>Edit Kategori</h2>

    <form method="POST" action="{{ route('categories.update', $category) }}">
        @csrf
        @method('PUT')

        <input type="text" name="nama_kategori"
            value="{{ $category->nama_kategori }}" required>

        <br><br>
        <button>Update</button>
    </form>
</x-app-layout>
