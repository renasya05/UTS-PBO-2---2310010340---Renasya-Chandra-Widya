<div class="group bg-white/80 backdrop-blur rounded-2xl shadow 
            hover:shadow-xl transition overflow-hidden 
            border border-pink-100">

    <!-- GAMBAR -->
    <div class="relative">
        <img
            src="{{ $menu->gambar 
                ? asset('storage/' . $menu->gambar) 
                : 'https://via.placeholder.com/400x300?text=No+Image' }}"
            class="h-48 w-full object-cover group-hover:scale-105 transition duration-300"
            alt="{{ $menu->nama }}">

        @if($menu->category)
            <span class="absolute top-3 left-3 
                         bg-pink-500 text-white text-xs 
                         px-3 py-1 rounded-full shadow">
                {{ $menu->category->nama_kategori }}
            </span>
        @endif
    </div>

    <!-- KONTEN -->
    <div class="p-4 space-y-2">
        <h4 class="font-extrabold text-lg text-gray-800">
            {{ $menu->nama }}
        </h4>

        <p class="text-sm text-gray-600 line-clamp-2">
            {{ $menu->deskripsi ?? 'Tidak ada deskripsi' }}
        </p>

        <div class="pt-3 flex justify-between items-center">
            <span class="text-pink-600 font-extrabold text-lg">
                Rp {{ number_format($menu->harga, 0, ',', '.') }}
            </span>

            <a href="{{ route('menus.edit', $menu->id) }}"
               class="text-sm font-semibold 
                      text-white bg-gradient-to-r 
                      from-pink-500 to-rose-500 
                      hover:from-pink-600 hover:to-rose-600
                      px-4 py-1.5 rounded-lg transition">
                Edit
            </a>
        </div>
    </div>
</div>