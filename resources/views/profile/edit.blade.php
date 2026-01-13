<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-pink-600 leading-tight">
            Daftar Menu
        </h2>
    </x-slot>

    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8">

        {{-- MAKANAN --}}
        <h4 class="text-lg font-bold mb-4">🍔 Makanan</h4>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 mb-10">
            @forelse ($makanan as $menu)
                <div class="bg-white rounded-xl shadow p-3 text-center">
                    @if ($menu->gambar)
                        <img src="{{ asset('storage/' . $menu->gambar) }}"
                             class="h-40 w-full object-cover rounded-lg mb-2">
                    @endif

                    <h6 class="font-semibold">{{ $menu->nama_menu }}</h6>
                    <p class="text-gray-600">
                        Rp {{ number_format($menu->harga, 0, ',', '.') }}
                    </p>
                </div>
            @empty
                <p class="text-gray-500">Belum ada menu makanan</p>
            @endforelse
        </div>

        {{-- MINUMAN --}}
        <h4 class="text-lg font-bold mb-4">🍹 Minuman</h4>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 mb-10">
            @forelse ($minuman as $menu)
                <div class="bg-white rounded-xl shadow p-3 text-center">
                    @if ($menu->gambar)
                        <img src="{{ asset('storage/' . $menu->gambar) }}"
                             class="h-40 w-full object-cover rounded-lg mb-2">
                    @endif

                    <h6 class="font-semibold">{{ $menu->nama_menu }}</h6>
                    <p class="text-gray-600">
                        Rp {{ number_format($menu->harga, 0, ',', '.') }}
                    </p>
                </div>
            @empty
                <p class="text-gray-500">Belum ada menu minuman</p>
            @endforelse
        </div>

        {{-- DESSERT --}}
        <h4 class="text-lg font-bold mb-4">🍰 Dessert</h4>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
            @forelse ($dessert as $menu)
                <div class="bg-white rounded-xl shadow p-3 text-center">
                    @if ($menu->gambar)
                        <img src="{{ asset('storage/' . $menu->gambar) }}"
                             class="h-40 w-full object-cover rounded-lg mb-2">
                    @endif

                    <h6 class="font-semibold">{{ $menu->nama_menu }}</h6>
                    <p class="text-gray-600">
                        Rp {{ number_format($menu->harga, 0, ',', '.') }}
                    </p>
                </div>
            @empty
                <p class="text-gray-500">Belum ada dessert</p>
            @endforelse
        </div>

    </div>
</x-app-layout>
