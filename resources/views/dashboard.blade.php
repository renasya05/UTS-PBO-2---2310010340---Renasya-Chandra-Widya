@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold text-pink-600 mb-6">
    Dashboard 🌸
</h1>

{{-- CARD TOTAL --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">

    {{-- Makanan --}}
    <div class="bg-white rounded-xl shadow p-6 border-l-8 border-pink-400">
        <p class="text-gray-500">Total Makanan</p>
        <h2 class="text-3xl font-bold text-pink-600">
            {{ $totalMakanan }}
        </h2>
    </div>

    {{-- Minuman --}}
    <div class="bg-white rounded-xl shadow p-6 border-l-8 border-rose-400">
        <p class="text-gray-500">Total Minuman</p>
        <h2 class="text-3xl font-bold text-rose-500">
            {{ $totalMinuman }}
        </h2>
    </div>

    {{-- Dessert --}}
    <div class="bg-white rounded-xl shadow p-6 border-l-8 border-fuchsia-400">
        <p class="text-gray-500">Total Dessert</p>
        <h2 class="text-3xl font-bold text-fuchsia-500">
            {{ $totalDessert }}
        </h2>
    </div>

</div>

{{-- CHART --}}
<div class="bg-white rounded-xl shadow p-6">
    <h2 class="text-lg font-semibold text-gray-700 mb-4">
        Grafik Menu
    </h2>

    <canvas id="menuChart"></canvas>
</div>

{{-- CHART JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('menuChart');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Makanan', 'Minuman', 'Dessert'],
            datasets: [{
                label: 'Jumlah Menu',
                data: @json([
                    $totalMakanan,
                    $totalMinuman,
                    $totalDessert
                ]),
                backgroundColor: [
                    '#f472b6',
                    '#fb7185',
                    '#f9a8d4'
                ],
                borderRadius: 10
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
</script>

@endsection
