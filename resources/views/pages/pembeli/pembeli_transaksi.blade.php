@extends('layouts.pembeli')

@section('title', 'Pembayaran Saya - NusaCandle')

@section('content')
    <div class="min-h-screen bg-[#f7f4eb] text-[#2c1810]">
        {{-- Header --}}
        <div class="border-0 bg-transparent animate-fade-in-up" style="animation-delay: 0.1s">
            <div class="mx-auto w-[87.2vw] max-w-[90rem] px-0 pb-[0.45rem] pt-[1.2rem] max-[480px]:mx-[0.7rem] max-[480px]:w-[calc(100%_-_1.4rem)]">
                <div class="flex flex-nowrap items-start justify-between gap-4 max-[480px]:flex-wrap max-[480px]:gap-[0.35rem]">
                    <div>
                        <div class="mb-[0.25rem] inline-flex items-center gap-2 rounded-full bg-[#E8F5E9] px-[0.4rem] py-[0.15rem]">
                            <svg class="w-4 h-4 text-[#2E7D32]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="text-xs font-semibold text-[#2E7D32]">Portal Pembayaran Pelanggan</span>
                        </div>
                        <h1 class="font-serif text-xl font-bold leading-[1.2] text-[#8b1e1e]">Pembayaran Saya</h1>
                        <p class="mt-[0.2rem] max-w-2xl text-xs leading-[1.4] text-[#718078]">Daftar riwayat pembayaran dan konfirmasi pembayaran
                            lilin aromaterapi Anda. Kelola tagihan aktif dengan verifikasi aman.</p>
                    </div>

                    {{-- Security Info --}}
                    <div class="flex items-center gap-2 rounded-full border border-[#e8dfcf] bg-white px-[0.55rem] py-[0.35rem] text-xs text-[#718078] max-[480px]:flex-wrap">
                        <div class="flex items-center gap-1">
                            <svg class="h-[0.65rem] w-[0.65rem] text-[#2E7D32]" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Enkripsi 256-Bit</span>
                        </div>
                        <div class="flex items-center gap-1">
                            <svg class="h-[0.65rem] w-[0.65rem] text-[#8B1E1E]" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            <span>Verifikasi Otomatis</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mx-auto w-[87.2vw] max-w-[90rem] px-0 pb-4 pt-[0.35rem] max-[480px]:mx-[0.7rem] max-[480px]:w-[calc(100%_-_1.4rem)]">

            <div class="grid grid-cols-1 gap-6 mb-2 animate-fade-in-up" style="animation-delay: 0.3s">
                {{-- TRANSAKSI BERJALAN --}}
                @if ($transaksiBerjalan->count() > 0)
                    <section>
                        @foreach ($transaksiBerjalan as $transaksi)
                            <div class="mb-2 overflow-hidden rounded-[0.45rem] border border-[#e8dfcf] bg-white shadow-sm">
                                {{-- Header --}}
                                <div class="flex items-center justify-between gap-2 border-b border-gray-100 bg-[#fbf8f0] px-[0.9rem] py-2">
                                    <div>
                                        <p class="mb-[0.1rem] text-[0.62rem] font-semibold uppercase tracking-wider text-[#718078]">
                                            Pembayaran Berjalan</p>
                                        <p class="text-xs font-mono font-bold text-[#2C1810]">
                                            TRX-{{ str_pad($transaksi->id_transaksi, 5, '0', STR_PAD_LEFT) }}</p>
                                        <p class="mt-[0.1rem] text-[0.65rem] text-[#718078]">Pesanan
                                            #NC-{{ $transaksi->pesanan->created_at->format('Y') }}-{{ str_pad($transaksi->pesanan->id_pesanan, 4, '0', STR_PAD_LEFT) }}
                                        </p>
                                    </div>
                                    <span class="inline-flex shrink-0 items-center gap-1 whitespace-nowrap rounded-full bg-[#FCE4EC] px-[0.35rem] py-[0.15rem] text-[0.62rem] font-semibold text-[#8B1E1E]">
                                        <span class="w-2 h-2 rounded-full bg-[#8B1E1E]"></span>
                                        {{ $transaksi->status_label }}
                                    </span>
                                </div>

                                {{-- Produk --}}
                                @foreach ($transaksi->pesanan->detailPesanan as $detail)
                                    <div class="flex gap-[0.45rem] border-b border-gray-100 px-[0.9rem] py-2">
                                        <div class="flex-shrink-0">
                                            @if ($detail->produk->gambar)
                                                <img src="{{ asset('storage/' . $detail->produk->gambar) }}"
                                                    alt="{{ $detail->produk->nama_produk }}"
                                                    class="h-16 w-14 rounded-md object-cover">
                                            @else
                                                <div class="flex h-16 w-14 items-center justify-center rounded-md bg-gray-200">
                                                    <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="flex-1">
                                            <p class="mb-1 text-[0.65rem] font-semibold uppercase leading-[1.35] tracking-wider text-[#718078]">
                                                100% Natural Soy Wax</p>
                                            <h3 class="font-serif text-[0.78rem] font-bold leading-[1.25] text-[#2C1810]">
                                                {{ $detail->produk->nama_produk }}</h3>
                                            <p class="mt-1 text-[0.65rem] leading-[1.35] text-[#718078]">Jumlah: {{ $detail->jumlah }} Pcs
                                                ({{ $detail->jumlah * 200 }} gr)</p>
                                            <p class="text-[0.65rem] leading-[1.35] text-[#718078]">Tanggal:
                                                {{ $transaksi->created_at->format('d F Y, H:i') }} WIB</p>
                                        </div>
                                    </div>
                                @endforeach

                                {{-- Metode Pembayaran --}}
                                <div class="bg-[#fbf8f0] px-[0.9rem] py-2">
                                    <div class="flex items-center justify-between mb-2">
                                        <p class="text-[0.68rem] font-semibold text-[#718078]">Metode Pembayaran</p>
                                        <p class="text-[0.68rem] font-bold text-[#2C1810]">{{ $transaksi->metode_label }}</p>
                                    </div>
                                    @if (in_array($transaksi->metode_pembayaran, ['bca', 'mandiri']))
                                        <div class="mb-[0.4rem]">
                                            <p class="mb-1 text-[0.68rem] text-[#718078]">Nomor Virtual Account</p>
                                            <div class="flex items-center justify-between rounded-md border border-gray-200 bg-white px-[0.4rem] py-1">
                                                <p class="font-mono text-[0.78rem] font-bold tracking-wider text-[#8B1E1E]">
                                                    8271 0812 3456 7890</p>
                                                <button onclick="copyToClipboard('8271081234567890')"
                                                    class="rounded bg-[#8B1E1E] px-[0.4rem] py-[0.2rem] text-[0.62rem] text-white transition hover:bg-[#6B1515]">
                                                    Salin
                                                </button>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="flex items-center justify-between border-t border-gray-200 pt-[0.4rem]">
                                        <p class="text-[0.68rem] font-semibold text-[#718078]">Total Tagihan</p>
                                        <p class="font-serif text-[1.05rem] font-bold text-[#8B1E1E]">
                                            Rp{{ number_format($transaksi->pesanan->total_harga, 0, ',', '.') }}</p>
                                    </div>
                                </div>

                                {{-- Footer --}}
                                <div class="flex gap-[0.35rem] border-t border-gray-100 px-[0.8rem] py-[0.4rem] max-[480px]:flex-col">
                                    <a href="{{ route('pembeli.transaksi.show', $transaksi->id_transaksi) }}"
                                        class="flex-1 inline-flex items-center justify-center gap-[0.25rem] rounded-md border border-gray-200 bg-white px-[0.45rem] py-[0.35rem] text-[0.66rem] font-semibold text-[#2C1810] transition hover:border-[#8B1E1E] max-[480px]:w-full">
                                        <svg class="h-[0.65rem] w-[0.65rem]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        @endforeach

                        {{-- ✅ Pagination Transaksi Berjalan --}}
                        @if ($transaksiBerjalan->hasPages())
                            <nav class="mt-4 flex items-center justify-center gap-1.5" aria-label="Pagination transaksi berjalan">
                                @if ($transaksiBerjalan->onFirstPage())
                                    <span class="inline-flex cursor-not-allowed items-center rounded-md border border-[#e8dfd1] bg-[#f5f0e2] px-3 py-1.5 text-[11px] font-semibold text-[#c4b8a8]">Previous</span>
                                @else
                                    <a href="{{ $transaksiBerjalan->previousPageUrl() }}" class="inline-flex items-center rounded-md border border-[#e8dfd1] bg-[#f5f0e2] px-3 py-1.5 text-[11px] font-semibold text-[#8B1E1E] transition hover:bg-[#fce4ec]">Previous</a>
                                @endif

                                @foreach ($transaksiBerjalan->getUrlRange(1, $transaksiBerjalan->lastPage()) as $page => $url)
                                    @if ($page == $transaksiBerjalan->currentPage())
                                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-md bg-[#8B1E1E] text-[11px] font-bold text-white">{{ $page }}</span>
                                    @else
                                        <a href="{{ $url }}" class="inline-flex h-7 w-7 items-center justify-center rounded-md border border-[#e8dfd1] bg-[#f5f0e2] text-[11px] font-semibold text-[#8B1E1E] transition hover:bg-[#fce4ec]">{{ $page }}</a>
                                    @endif
                                @endforeach

                                @if ($transaksiBerjalan->hasMorePages())
                                    <a href="{{ $transaksiBerjalan->nextPageUrl() }}" class="inline-flex items-center rounded-md border border-[#e8dfd1] bg-[#f5f0e2] px-3 py-1.5 text-[11px] font-semibold text-[#8B1E1E] transition hover:bg-[#fce4ec]">Next</a>
                                @else
                                    <span class="inline-flex cursor-not-allowed items-center rounded-md border border-[#e8dfd1] bg-[#f5f0e2] px-3 py-1.5 text-[11px] font-semibold text-[#c4b8a8]">Next</span>
                                @endif
                            </nav>
                        @endif
                    </section>
                @else
                    <div class="rounded-[0.45rem] border border-[#e8dfcf] bg-white px-3 py-[1.4rem] text-center shadow-sm">
                        <svg class="mx-auto mb-[0.35rem] h-10 w-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <p class="mb-1 text-xs font-semibold text-[#2C1810]">Tidak ada pembayaran berjalan</p>
                        <p class="text-[0.68rem] text-[#718078]">Semua pembayaran Anda sudah selesai diproses.</p>
                    </div>
                @endif
            </div>

            {{-- RIWAYAT TRANSAKSI --}}
            <section class="overflow-hidden rounded-[0.45rem] border border-[#e8dfcf] bg-white shadow-sm animate-fade-in-up" style="animation-delay: 0.5s">
                <div class="flex items-center justify-between gap-2 border-b border-gray-200 px-4 py-2 max-[480px]:items-start max-[480px]:flex-col">
                    <div>
                        <h2 class="font-serif text-base font-bold text-[#2C1810]">Riwayat Pembayaran</h2>
                        <p class="mt-1 text-[0.62rem] text-[#718078]">Semua catatan pembayaran pemesanan aroma apel NusaCandle.</p>
                    </div>
                </div>

                <div class="divide-y divide-gray-100">
                    @forelse($riwayatTransaksi as $transaksi)
                        <div class="mx-[0.6rem] my-[0.35rem] flex items-center gap-[0.45rem] rounded-[0.4rem] border border-[#eee6d4] bg-[#fbf8f0] px-[0.75rem] py-[0.45rem] transition hover:bg-[#FAF9F6] max-[480px]:flex-wrap">
                            {{-- Icon Status --}}
                            <div class="flex h-[1.7rem] w-[1.7rem] flex-shrink-0 items-center justify-center rounded-full {{ $transaksi->status_pembayaran === 'berhasil' ? 'bg-green-100' : ($transaksi->status_pembayaran === 'menunggu' ? 'bg-amber-100' : 'bg-gray-100') }}">
                                @if ($transaksi->status_pembayaran === 'berhasil')
                                    <svg class="h-[0.9rem] w-[0.9rem] text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                @elseif($transaksi->status_pembayaran === 'menunggu')
                                    <svg class="h-[0.9rem] w-[0.9rem] text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                @else
                                    <svg class="h-[0.9rem] w-[0.9rem] text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                @endif
                            </div>

                            {{-- Info Pembayaran --}}
                            <div class="min-w-0 flex-1 max-[480px]:basis-[calc(100%_-_2rem)]">
                                <div class="mb-[0.1rem] flex flex-wrap items-center gap-[0.2rem]">
                                    <p class="font-mono text-[0.66rem] font-bold text-[#2C1810]">
                                        TRX-{{ str_pad($transaksi->id_transaksi, 5, '0', STR_PAD_LEFT) }}</p>
                                    <span class="text-xs text-[#718078]">•</span>
                                    <p class="text-[0.68rem] text-[#718078]">
                                        #NC-{{ $transaksi->pesanan->created_at->format('Y') }}-{{ str_pad($transaksi->pesanan->id_pesanan, 4, '0', STR_PAD_LEFT) }}
                                    </p>
                                    <span class="inline-flex items-center rounded px-2 py-0.5 text-[0.58rem] font-semibold {{ $transaksi->status_pembayaran === 'berhasil' ? 'bg-green-100 text-green-700' : ($transaksi->status_pembayaran === 'menunggu' ? 'bg-amber-100 text-amber-700' : 'bg-gray-100 text-gray-600') }}">
                                        {{ $transaksi->status_label }}
                                    </span>
                                </div>
                                <p class="truncate text-[0.68rem] font-semibold text-[#2C1810]">
                                    {{ $transaksi->pesanan->detailPesanan->first()?->produk->nama_produk ?? 'Produk' }}
                                    ({{ $transaksi->pesanan->detailPesanan->sum('jumlah') }} Pcs)
                                </p>
                                <p class="mt-1 text-[0.6rem] text-[#718078]">
                                    Metode: {{ $transaksi->metode_label }} •
                                    {{ $transaksi->created_at->format('d M Y') }}
                                </p>
                            </div>

                            {{-- Total --}}
                            <div class="ml-0 flex-shrink-0 text-right max-[480px]:ml-8">
                                <p class="mb-1 text-[0.6rem] text-[#718078]">
                                    {{ $transaksi->status_pembayaran === 'gagal' ? 'Nilai Tagihan' : 'Total Dibayar' }}
                                </p>
                                <p class="font-serif text-[0.86rem] font-bold {{ $transaksi->status_pembayaran === 'gagal' ? 'text-gray-500' : 'text-[#8B1E1E]' }}">
                                    Rp{{ number_format($transaksi->pesanan->total_harga, 0, ',', '.') }}
                                </p>
                            </div>

                            {{-- Tombol --}}
                            <a href="{{ route('pembeli.transaksi.show', $transaksi->id_transaksi) }}"
                                class="ml-0 inline-flex flex-shrink-0 items-center gap-[0.2rem] rounded-md border border-gray-200 bg-white px-[0.4rem] py-[0.3rem] text-[0.64rem] font-semibold text-[#2C1810] transition hover:border-[#8B1E1E] max-[480px]:ml-auto">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                Lihat Detail
                            </a>
                        </div>
                    @empty
                        <div class="px-3 py-[1.2rem] text-center">
                            <svg class="mx-auto mb-[0.35rem] h-10 w-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <p class="mb-1 text-xs font-semibold text-[#2C1810]">Belum ada riwayat pembayaran</p>
                            <p class="text-[0.68rem] text-[#718078]">Pembayaran yang sudah selesai akan muncul di sini.</p>
                        </div>
                    @endforelse
                </div>

                {{-- ✅ Pagination Riwayat Transaksi --}}
                @if ($riwayatTransaksi->hasPages())
                    <nav class="mt-4 flex items-center justify-center gap-1.5 border-t border-gray-200 px-4 py-3" aria-label="Pagination riwayat transaksi">
                        @if ($riwayatTransaksi->onFirstPage())
                            <span class="inline-flex cursor-not-allowed items-center rounded-md border border-[#e8dfd1] bg-[#f5f0e2] px-3 py-1.5 text-[11px] font-semibold text-[#c4b8a8]">Previous</span>
                        @else
                            <a href="{{ $riwayatTransaksi->previousPageUrl() }}" class="inline-flex items-center rounded-md border border-[#e8dfd1] bg-[#f5f0e2] px-3 py-1.5 text-[11px] font-semibold text-[#8B1E1E] transition hover:bg-[#fce4ec]">Previous</a>
                        @endif

                        @foreach ($riwayatTransaksi->getUrlRange(1, $riwayatTransaksi->lastPage()) as $page => $url)
                            @if ($page == $riwayatTransaksi->currentPage())
                                <span class="inline-flex h-7 w-7 items-center justify-center rounded-md bg-[#8B1E1E] text-[11px] font-bold text-white">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="inline-flex h-7 w-7 items-center justify-center rounded-md border border-[#e8dfd1] bg-[#f5f0e2] text-[11px] font-semibold text-[#8B1E1E] transition hover:bg-[#fce4ec]">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if ($riwayatTransaksi->hasMorePages())
                            <a href="{{ $riwayatTransaksi->nextPageUrl() }}" class="inline-flex items-center rounded-md border border-[#e8dfd1] bg-[#f5f0e2] px-3 py-1.5 text-[11px] font-semibold text-[#8B1E1E] transition hover:bg-[#fce4ec]">Next</a>
                        @else
                            <span class="inline-flex cursor-not-allowed items-center rounded-md border border-[#e8dfd1] bg-[#f5f0e2] px-3 py-1.5 text-[11px] font-semibold text-[#c4b8a8]">Next</span>
                        @endif
                    </nav>
                @endif
            </section>
        </div>
    </div>

    <script>
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                alert('Nomor VA berhasil disalin!');
            });
        }
    </script>
@endsection