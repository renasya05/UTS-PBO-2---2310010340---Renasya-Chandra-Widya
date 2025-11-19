@extends('layouts.app')

@section('content')
<div class="container">

    <div class="text-center mb-4">
        <h2 class="fw-bold text-pink">🍽️ Dashboard Restoran</h2>
        <p class="text-muted">Selamat datang di sistem manajemen restoran.</p>
    </div>

    <div class="row">

        <div class="col-md-6">
            <div class="card shadow-sm mb-3" style="border-left: 8px solid #ff7eb9;">
                <div class="card-body">
                    <h5 class="card-title">Jumlah Menu</h5>
                    <h3>{{ $totalMenu ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm mb-3" style="border-left: 8px solid #ff7eb9;">
                <div class="card-body">
                    <h5 class="card-title">Jumlah Kategori</h5>
                    <h3>{{ $totalKategori ?? 0 }}</h3>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection