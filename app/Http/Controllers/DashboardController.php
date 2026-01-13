<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
   public function index()
{
    return view('dashboard', [
        'totalMenu' => Menu::count(),

        'totalMakanan' => Menu::whereHas('category', function ($q) {
            $q->where('nama_kategori', 'Makanan');
        })->count(),

        'totalMinuman' => Menu::whereHas('category', function ($q) {
            $q->where('nama_kategori', 'Minuman');
        })->count(),

        'totalDessert' => Menu::whereHas('category', function ($q) {
            $q->where('nama_kategori', 'Dessert');
        })->count(),
    ]);
}

}
