<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Kategori;

class MenuController extends Controller
{
    public function create()
    {
        $kategoris = Kategori::all();
        return view('menu.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_menu' => 'required|string|max:255',
            'harga' => 'required|integer|min:1',
            'stok' => 'required|integer|min:0',
            'id_kategori' => 'required|exists:kategoris,id_kategori',
            'status_menu' => 'required|in:aktif,nonaktif'
        ]);

        Menu::create($validatedData);

        return redirect()->route('dashboard')->with('success', 'Menu berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $menu = Menu::findOrFail($id);
        $kategoris = Kategori::all();
        return view('menu.edit', compact('menu', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);

        $validatedData = $request->validate([
            'nama_menu' => 'required|string|max:255',
            'harga' => 'required|integer|min:1',
            'stok' => 'required|integer|min:0',
            'id_kategori' => 'required|exists:kategoris,id_kategori',
            'status_menu' => 'required|in:aktif,nonaktif'
        ]);

        $menu->update($validatedData);

        return redirect()->route('dashboard')->with('success', 'Menu berhasil diupdate!');
    }

    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);
        
        // Cek apakah menu sudah dipakai di detail transaksi (proteksi)
        if ($menu->details()->exists()) {
            return redirect()->route('dashboard')->with('error', 'Menu tidak dapat dihapus karena sudah ada di histori transaksi!');
        }

        $menu->delete();
        return redirect()->route('dashboard')->with('success', 'Menu berhasil dihapus!');
    }
}