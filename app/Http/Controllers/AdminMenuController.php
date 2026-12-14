<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminMenuController extends Controller
{
    // Menampilkan daftar menu
    public function index()
{
    $menus = Menu::latest()->get();

    return view('admin.menu.index', compact('menus'));
}

    // Menampilkan form tambah menu
    public function create()
    {
        return view('admin.menu.create');
    }

    // Menyimpan menu baru
    public function store(Request $request)
    {
        $request->validate([
            'gambar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'nama_menu' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'required|string',
        ]);

        $gambar = $request->file('gambar');
        $namaGambar = time() . '_' . $gambar->getClientOriginalName();

        $gambar->move(public_path('images/menus'), $namaGambar);

        Menu::create([
            'gambar' => $namaGambar,
            'nama_menu' => $request->nama_menu,
            'kategori' => $request->kategori,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu berhasil ditambahkan!');
    }

    // Menampilkan form edit
    public function edit(string $id)
    {
        $menu = Menu::findOrFail($id);

        return view('admin.menu.edit', compact('menu'));
    }

    // Memperbarui menu
    public function update(Request $request, string $id)
    {
        $menu = Menu::findOrFail($id);

        $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nama_menu' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'required|string',
        ]);

        $data = $request->only([
            'nama_menu',
            'kategori',
            'harga',
            'deskripsi',
        ]);

        if ($request->hasFile('gambar')) {
            $gambarLama = public_path('images/menus/' . $menu->gambar);

            if (File::exists($gambarLama)) {
                File::delete($gambarLama);
            }

            $gambar = $request->file('gambar');
            $namaGambar = time() . '_' . $gambar->getClientOriginalName();

            $gambar->move(public_path('images/menus'), $namaGambar);

            $data['gambar'] = $namaGambar;
        }

        $menu->update($data);

        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu berhasil diperbarui!');
    }

    // Menghapus menu
    public function destroy(string $id)
    {
        $menu = Menu::findOrFail($id);

        $gambarLama = public_path('images/menus/' . $menu->gambar);

        if (File::exists($gambarLama)) {
            File::delete($gambarLama);
        }

        $menu->delete();

        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu berhasil dihapus!');
    }

    // Export menu ke PDF
    public function exportPdf()
{
    $menus = Menu::orderBy('id', 'asc')->get();

    $pdf = Pdf::loadView('admin.menu.pdf', compact('menus'))
        ->setPaper('a4', 'landscape');

    return $pdf->download('Laporan-Menu-Velora-Restaurant.pdf');
}
}
