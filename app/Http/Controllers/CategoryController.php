<?php

namespace App\Http\Controllers;

use App\Models\Kategori; // Pastikan model Category sudah ada
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Menampilkan halaman manajemen kategori (Read)
    public function index()
    {
        $categories = Kategori::all();
        return view('pages.admin.categories', compact('categories')); 
        // Sesuaikan 'admin.categories' dengan lokasi file blade Anda
    }

    // Menyimpan kategori baru (Create)
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        Kategori::create([
            'nama' => $request->nama
        ]);

        return redirect()->back()->with('success', 'Kategori berhasil ditambahkan!');
    }

    // Memperbarui data kategori (Update)
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        $category = Kategori::findOrFail($id);
        $category->update([
            'nama' => $request->nama
        ]);

        return redirect()->back()->with('success', 'Kategori berhasil diperbarui!');
    }

    // Menghapus kategori (Delete)
    public function destroy($id)
    {
        $category = Kategori::findOrFail($id);
        $category->delete();

        return redirect()->back()->with('success', 'Kategori berhasil dihapus!');
    }
}