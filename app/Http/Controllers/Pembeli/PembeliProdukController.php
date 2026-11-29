<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Produk;
use Illuminate\View\View;

class PembeliProdukController extends Controller
{
    public function index(Request $request): View
    {
        $query = Produk::query();

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_produk', 'like', "%{$search}%");
        }

        // Filter Status (berdasarkan stok)
        if ($request->filled('status')) {
            if ($request->status === 'ready') {
                $query->where('stok', '>', 0);
            } elseif ($request->status === 'preorder') {
                $query->where('stok', '=', 0);
            }
        }

        // ✅ Ambil semua produk, urutkan dari terbaru
        $produk = $query->orderBy('created_at', 'desc')->get();

        return view('pages.pembeli.pembeli_produk', compact('produk'));
    }

    public function show(int $id): View
    {
        $produk = Produk::findOrFail($id);

        return view('pages.pembeli.detail_produk', compact('produk'));
    }
}