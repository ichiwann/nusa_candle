<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pesanan;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\DetailPesanan;
use App\Models\Transaksi;
use App\Models\Keranjang;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;

class PembeliPesananController extends Controller
{
    public function index(Request $request): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Base query: hanya pesanan milik user ini
        $baseQuery = Pesanan::with(['detailPesanan.produk'])
            ->where('id_user', $user->id_user);

        // Search (berlaku ke kedua section)
        if ($request->filled('search')) {
            $search = $request->search;
            $baseQuery->where('id_pesanan', 'like', "%{$search}%");
        }

        // ✅ Query terpisah: Pesanan Aktif (5 per halaman)
        $pesananAktif = (clone $baseQuery)
            ->whereNotIn('status_pesanan', ['selesai', 'dibatalkan'])
            ->orderBy('created_at', 'desc')
            ->paginate(5, ['*'], 'aktif_page')
            ->withQueryString();

        // ✅ Query terpisah: Riwayat Pesanan (4 per halaman)
        $riwayatPesanan = (clone $baseQuery)
            ->whereIn('status_pesanan', ['selesai', 'dibatalkan'])
            ->orderBy('created_at', 'desc')
            ->paginate(4, ['*'], 'riwayat_page')
            ->withQueryString();

        return view('pages.pembeli.pembeli_pesanan', compact(
            'pesananAktif',
            'riwayatPesanan'
        ));
    }

    public function reorder(int $id): \Illuminate\Http\RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $pesanan = Pesanan::with('detailPesanan')
            ->where('id_pesanan', $id)
            ->where('id_user', $user->id_user)
            ->firstOrFail();

        // Tambahkan semua item dari pesanan lama ke keranjang
        foreach ($pesanan->detailPesanan as $detail) {
            $existing = Keranjang::where('id_user', $user->id_user)
                ->where('id_produk', $detail->id_produk)
                ->first();

            if ($existing) {
                $existing->increment('jumlah', $detail->jumlah);
            } else {
                Keranjang::create([
                    'id_user' => $user->id_user,
                    'id_produk' => $detail->id_produk,
                    'jumlah' => $detail->jumlah,
                ]);
            }
        }

        return redirect()->route('keranjang.index')->with('success', 'Produk dari pesanan sebelumnya berhasil ditambahkan ke keranjang.');
    }

    public function showCheckout(): View | RedirectResponse
    {
        $user = Auth::user();

        $keranjangItems = Keranjang::with('produk')
            ->where('id_user', $user->id_user)
            ->get();

        if ($keranjangItems->isEmpty()) {
            return redirect()->route('produk.index')
                ->withErrors(['checkout' => 'Keranjang Anda kosong.']);
        }

        // Hitung total
        $totalHargaProduk = 0;
        foreach ($keranjangItems as $item) {
            $totalHargaProduk += ($item->produk->harga * $item->jumlah);
        }

        $ongkir = 15000;
        $packaging = 5000;
        $totalBelanja = $totalHargaProduk + $ongkir + $packaging;

        return view('pages.pembeli.pembeli_checkout', compact(
            'keranjangItems',
            'totalHargaProduk',
            'ongkir',
            'packaging',
            'totalBelanja'
        ));
    }

    /**
     * Proses checkout setelah user pilih metode pembayaran
     */
    public function checkout(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'metode_pembayaran' => ['required', 'in:bca,mandiri,gopay,dana,shopeepay,cod'],
            'selected' => ['required', 'array', 'min:1'],
            'selected.*' => ['integer', 'exists:keranjang,id_keranjang'],
        ]);

        $user = Auth::user();

        // Ambil HANYA item yang dicentang DAN milik user ini
        $keranjangItems = Keranjang::with('produk')
            ->where('id_user', $user->id_user)
            ->whereIn('id_keranjang', $validated['selected'])
            ->get();

        if ($keranjangItems->isEmpty()) {
            return back()->withErrors(['checkout' => 'Tidak ada item yang dipilih.']);
        }

        // Validasi stok (hanya untuk item terpilih)
        foreach ($keranjangItems as $item) {
            if ($item->produk->stok < $item->jumlah) {
                return back()->withErrors([
                    'checkout' => "Stok {$item->produk->nama_produk} tidak mencukupi. Tersedia: {$item->produk->stok}, Diminta: {$item->jumlah}"
                ]);
            }
        }

        // Hitung total dari item terpilih saja
        $totalHargaProduk = 0;
        foreach ($keranjangItems as $item) {
            $totalHargaProduk += ($item->produk->harga * $item->jumlah);
        }

        $ongkir = 15000;
        $packaging = 5000;
        $totalBelanja = $totalHargaProduk + $ongkir + $packaging;

        DB::beginTransaction();
        try {
            $statusPesanan = $validated['metode_pembayaran'] === 'cod'
                ? 'diproses'
                : 'menunggu_pembayaran';

            $pesanan = Pesanan::create([
                'id_user' => $user->id_user,
                'total_harga' => $totalBelanja,
                'status_pesanan' => $statusPesanan,
            ]);

            foreach ($keranjangItems as $item) {
                DetailPesanan::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'id_produk' => $item->id_produk,
                    'jumlah' => $item->jumlah,
                    'harga_satuan' => $item->produk->harga,
                ]);

                // Kurangi stok hanya untuk item terpilih
                $item->produk->decrement('stok', $item->jumlah);
            }

            $transaksi = Transaksi::create([
                'id_pesanan' => $pesanan->id_pesanan,
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'status_pembayaran' => 'menunggu',
            ]);

            // Hapus HANYA item yang dicentang — sisanya tetap di keranjang
            Keranjang::where('id_user', $user->id_user)
                ->whereIn('id_keranjang', $validated['selected'])
                ->delete();

            DB::commit();

            if ($validated['metode_pembayaran'] === 'cod') {
                return redirect()->route('pembeli.pesanan.show', $pesanan->id_pesanan)
                    ->with('success', 'Pesanan COD berhasil dibuat! Pesanan akan segera diproses.');
            }

            return redirect()->route('pembeli.transaksi.show', $transaksi->id_transaksi)
                ->with('success', 'Pesanan berhasil dibuat! Silakan bayar dan unggah bukti pembayarannya.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['checkout' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    public function show(int $id): View
    {
        $user = Auth::user();

        $pesanan = Pesanan::with(['detailPesanan.produk', 'transaksi'])
            ->where('id_pesanan', $id)
            ->where('id_user', $user->id_user)
            ->firstOrFail();

        return view('pages.pembeli.pembeli_detail_pesanan', compact('pesanan'));
    }

    /**
     * ✅ Pembeli menyelesaikan pesanan — hanya saat status "dikirim".
     */
    public function selesai(int $id): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $pesanan = Pesanan::with('transaksi')
            ->where('id_pesanan', $id)
            ->where('id_user', $user->id_user)
            ->firstOrFail();

        if ($pesanan->status_pesanan !== 'dikirim') {
            return back()->withErrors(['selesai' => 'Pesanan hanya bisa diselesaikan setelah statusnya "Dikirim".']);
        }

        DB::beginTransaction();
        try {
            $pesanan->update(['status_pesanan' => 'selesai']);

            // ✅ COD: pembayaran dianggap lunas saat barang diterima & dibayar
            $transaksi = $pesanan->transaksi->first();
            if ($transaksi && $transaksi->metode_pembayaran === 'cod') {
                $transaksi->update(['status_pembayaran' => 'berhasil']);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['selesai' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }

        return redirect()->route('pembeli.pesanan.show', $pesanan->id_pesanan)
            ->with('success', 'Terima kasih! Pesanan telah diselesaikan.');
    }

    /**
     * ✅ Pembeli membatalkan pesanan — hanya saat masih menunggu_pembayaran
     *    (belum dikonfirmasi / belum diproses penjual).
     */
    public function batalkan(int $id): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $pesanan = Pesanan::with(['detailPesanan.produk', 'transaksi'])
            ->where('id_pesanan', $id)
            ->where('id_user', $user->id_user)
            ->firstOrFail();

        if ($pesanan->status_pesanan !== 'menunggu_pembayaran') {
            return back()->withErrors(['batalkan' => 'Pesanan hanya dapat dibatalkan sebelum dikonfirmasi/diproses penjual.']);
        }

        DB::beginTransaction();
        try {
            $pesanan->update(['status_pesanan' => 'dibatalkan']);

            // ✅ Kembalikan stok produk yang tadi dipotong saat checkout
            foreach ($pesanan->detailPesanan as $detail) {
                if ($detail->produk) {
                    $detail->produk->increment('stok', $detail->jumlah);
                }
            }

            // ✅ Tandai transaksi yang masih menunggu sebagai gagal (batal)
            foreach ($pesanan->transaksi as $trx) {
                if ($trx->status_pembayaran === 'menunggu') {
                    $trx->update(['status_pembayaran' => 'gagal']);
                }
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['batalkan' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }

        return redirect()->route('pembeli.pesanan.show', $pesanan->id_pesanan)
            ->with('success', 'Pesanan berhasil dibatalkan. Stok produk telah dikembalikan.');
    }
}