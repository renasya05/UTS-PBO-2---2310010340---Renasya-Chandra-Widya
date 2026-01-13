@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h2 class="fw-bold mb-4">🍽️ Daftar Menu</h2>

    {{-- ================= MAKANAN ================= --}}
    <h4 class="mt-4">🍔 Makanan</h4>
    <div class="row">
        @forelse ($makanan as $menu)
            <div class="col-md-3 mb-4">
                <div class="card h-100 shadow-sm border-0">

                    {{-- GAMBAR --}}
                    @php
                        $gambarMenu = $menu->gambar;
                        $gambarKategori = $menu->category->gambar ?? null;
                    @endphp

                    @if ($gambarMenu)
                        <img src="{{ asset('storage/'.$gambarMenu) }}"
                             class="card-img-top"
                             style="height:180px;object-fit:cover;">
                    @elseif ($gambarKategori)
                        <img src="{{ asset('storage/'.$gambarKategori) }}"
                             class="card-img-top"
                             style="height:180px;object-fit:cover;">
                    @else
                        <div class="d-flex align-items-center justify-content-center bg-light"
                             style="height:180px;">
                            <span class="text-muted">No Image</span>
                        </div>
                    @endif

                    <div class="card-body text-center">
                        <h6 class="fw-bold">{{ $menu->nama_menu }}</h6>
                        <p class="text-muted mb-1">
                            Rp {{ number_format($menu->harga, 0, ',', '.') }}
                        </p>
                        <span class="badge bg-pink">
                            {{ $menu->category->nama_kategori ?? '-' }}
                        </span>
                    </div>

                </div>
            </div>
        @empty
            <p class="text-muted ms-3">Belum ada menu makanan</p>
        @endforelse
    </div>

    {{-- ================= MINUMAN ================= --}}
    <h4 class="mt-4">🍹 Minuman</h4>
    <div class="row">
        @forelse ($minuman as $menu)
            <div class="col-md-3 mb-4">
                <div class="card h-100 shadow-sm border-0">

                    @php
                        $gambarMenu = $menu->gambar;
                        $gambarKategori = $menu->category->gambar ?? null;
                    @endphp

                    @if ($gambarMenu)
                        <img src="{{ asset('storage/'.$gambarMenu) }}"
                             class="card-img-top"
                             style="height:180px;object-fit:cover;">
                    @elseif ($gambarKategori)
                        <img src="{{ asset('storage/'.$gambarKategori) }}"
                             class="card-img-top"
                             style="height:180px;object-fit:cover;">
                    @else
                        <div class="d-flex align-items-center justify-content-center bg-light"
                             style="height:180px;">
                            <span class="text-muted">No Image</span>
                        </div>
                    @endif

                    <div class="card-body text-center">
                        <h6 class="fw-bold">{{ $menu->nama_menu }}</h6>
                        <p class="text-muted mb-1">
                            Rp {{ number_format($menu->harga, 0, ',', '.') }}
                        </p>
                        <span class="badge bg-pink">
                            {{ $menu->category->nama_kategori ?? '-' }}
                        </span>
                    </div>

                </div>
            </div>
        @empty
            <p class="text-muted ms-3">Belum ada menu minuman</p>
        @endforelse
    </div>

    {{-- ================= DESSERT ================= --}}
    <h4 class="mt-4">🍰 Dessert</h4>
    <div class="row">
        @forelse ($dessert as $menu)
            <div class="col-md-3 mb-4">
                <div class="card h-100 shadow-sm border-0">

                    @php
                        $gambarMenu = $menu->gambar;
                        $gambarKategori = $menu->category->gambar ?? null;
                    @endphp

                    @if ($gambarMenu)
                        <img src="{{ asset('storage/'.$gambarMenu) }}"
                             class="card-img-top"
                             style="height:180px;object-fit:cover;">
                    @elseif ($gambarKategori)
                        <img src="{{ asset('storage/'.$gambarKategori) }}"
                             class="card-img-top"
                             style="height:180px;object-fit:cover;">
                    @else
                        <div class="d-flex align-items-center justify-content-center bg-light"
                             style="height:180px;">
                            <span class="text-muted">No Image</span>
                        </div>
                    @endif

                    <div class="card-body text-center">
                        <h6 class="fw-bold">{{ $menu->nama_menu }}</h6>
                        <p class="text-muted mb-1">
                            Rp {{ number_format($menu->harga, 0, ',', '.') }}
                        </p>
                        <span class="badge bg-pink">
                            {{ $menu->category->nama_kategori ?? '-' }}
                        </span>
                    </div>

                </div>
            </div>
        @empty
            <p class="text-muted ms-3">Belum ada dessert</p>
        @endforelse
    </div>

</div>

<style>
.bg-pink {
    background-color: #ff4f9a;
    color: #fff;
}
</style>
@endsection
