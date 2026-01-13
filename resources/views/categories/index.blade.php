<x-app-layout>
    <h2>Data Kategori</h2>

    <a href="{{ route('categories.create') }}">+ Tambah Kategori</a>

    <table border="1" cellpadding="10">
        <tr>
            <th>No</th>
            <th>Nama Kategori</th>
            <th>Aksi</th>
        </tr>

        @foreach ($categories as $cat)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $cat->nama_kategori }}</td>
            <td>
                <a href="{{ route('categories.edit', $cat) }}">Edit</a>

                <form action="{{ route('categories.destroy', $cat) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Yakin?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</x-app-layout>
