<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Category;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    /**
     * TAMPILKAN SEMUA MENU (DIPISAH PER KATEGORI)
     */
    public function index()
    {
        $makanan = Menu::with('category')
            ->whereHas('category', function ($q) {
                $q->where('nama_kategori', 'Makanan');
            })
            ->get();

        $minuman = Menu::with('category')
            ->whereHas('category', function ($q) {
                $q->where('nama_kategori', 'Minuman');
            })
            ->get();

        $dessert = Menu::with('category')
            ->whereHas('category', function ($q) {
                $q->where('nama_kategori', 'Dessert');
            })
            ->get();

        return view('menus.index', compact('makanan', 'minuman', 'dessert'));
    }

    /**
     * FORM TAMBAH MENU
     */
    public function create()
    {
        $categories = Category::orderBy('nama_kategori')->get();
        return view('menus.create', compact('categories'));
    }

    /**
     * SIMPAN MENU BARU
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_menu'   => 'required|string|max:255',
            'kategori_id' => 'required|exists:categories,id',
            'harga'       => 'required|numeric|min:0',
            'deskripsi'   => 'nullable|string',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $gambarPath = null;

        // Upload gambar menu (opsional)
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('menus', 'public');
        }

        Menu::create([
            'nama_menu'   => $request->nama_menu,
            'category_id' => $request->kategori_id,
            'harga'       => $request->harga,
            'deskripsi'   => $request->deskripsi,
            'gambar'      => $gambarPath,
        ]);

        return redirect()
            ->route('menus.index')
            ->with('success', 'Menu berhasil ditambahkan 💗');
    }

    /**
     * DETAIL MENU
     */
    public function show(Menu $menu)
    {
        // Pastikan kategori ikut ter-load
        $menu->load('category');

        return view('menus.show', compact('menu'));
    }

    /**
     * FORM EDIT MENU
     */
    public function edit(Menu $menu)
    {
        $categories = Category::orderBy('nama_kategori')->get();
        return view('menus.edit', compact('menu', 'categories'));
    }

    /**
     * UPDATE MENU
     */
    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'nama_menu'   => 'required|string|max:255',
            'kategori_id' => 'required|exists:categories,id',
            'harga'       => 'required|numeric|min:0',
            'deskripsi'   => 'nullable|string',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Jika upload gambar baru
        if ($request->hasFile('gambar')) {
            $menu->gambar = $request->file('gambar')->store('menus', 'public');
        }

        $menu->update([
            'nama_menu'   => $request->nama_menu,
            'category_id' => $request->kategori_id,
            'harga'       => $request->harga,
            'deskripsi'   => $request->deskripsi,
            'gambar'      => $menu->gambar,
        ]);

        return redirect()
            ->route('menus.index')
            ->with('success', 'Menu berhasil diperbarui 💗');
    }

    /**
     * HAPUS MENU
     */
    public function destroy(Menu $menu)
    {
        $menu->delete();

        return redirect()
            ->route('menus.index')
            ->with('success', 'Menu berhasil dihapus 💗');
    }
}
