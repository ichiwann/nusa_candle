@extends('layouts.pembeli')

@section('title', 'Pesanan Saya - NusaCandle')

@section('content')
    <div class="bg-[#faf7ed] animate-fade-in-up" style="animation-delay: 0.1s">
        <header class="bg-[#faf7ed]">
            <div class="mx-auto max-w-7xl px-4 py-3 sm:px-6 lg:px-8">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <div class="mb-1 inline-flex items-center gap-1.5 rounded-full bg-[#e8f2e2] px-2 py-1">
                            <svg class="h-3 w-3 text-[#2E7D32]" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="text-[8px] font-semibold text-[#2E7D32] sm:text-[9px]">NusaCandle - Lilin Aroma
                                Terapi Aroma Apel</span>
                        </div>
                        <h1 class="font-display text-xl font-bold leading-tight text-[#2C1810] sm:text-2xl">Pesanan Saya
                        </h1>
                        <p class="mt-1 text-[9px] text-[#718078] sm:text-[10px]">Lacak status pesanan aktif dan riwayat
                            pesanan lilin aromaterapi Anda.</p>
                    </div>

                    <form action="{{ route('pembeli.pesanan.index') }}" method="GET" class="relative w-full sm:max-w-xs">
                        <svg class="absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[#718078]" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari pesanan..."
                            class="w-full rounded-md border border-[#e7dfd1] bg-white py-2 pl-9 pr-3 text-[9px] text-[#2C1810] outline-none focus:border-[#8B1E1E] focus:ring-1 focus:ring-[#8B1E1E]/20 sm:text-[10px]">
                    </form>
                </div>
            </div>
        </header>

        <div class="mx-auto max-w-7xl px-4 py-3 sm:px-6 sm:py-5 lg:px-8">

            {{-- SECTION: PESANAN AKTIF --}}
            <section class="mb-6 sm:mb-8 animate-fade-in-up" style="animation-delay: 0.3s">
                <div class="mb-2 flex items-center justify-between gap-3 sm:mb-3">
                    <h2 class="flex items-center gap-2 font-display text-sm font-bold text-[#2C1810] sm:text-base">
                        <span class="h-2 w-2 rounded-full bg-[#8B1E1E]"></span>
                        Pesanan Aktif
                    </h2>
                    <span class="text-[8px] text-[#718078] sm:text-[9px]">
                        {{ $pesananAktif->count() }} Pesanan Berjalan
                    </span>
                </div>

                @if ($pesananAktif->count() > 0)
                    <div class="space-y-2.5">
                        @foreach ($pesananAktif as $pesanan)
                            <div class="overflow-hidden rounded-lg border border-[#eee8dc] bg-white shadow-sm">
                                {{-- Header Card --}}
                                <div
                                    class="flex flex-wrap items-center justify-between gap-2 border-b border-[#f1ece2] bg-white px-3 py-2 sm:px-4">
                                    <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                                        <p class="font-mono text-[8px] font-bold text-[#2C1810] sm:text-[9px]">
                                            #NC-{{ $pesanan->created_at->format('Y') }}-{{ str_pad($pesanan->id_pesanan, 4, '0', STR_PAD_LEFT) }}
                                        </p>
                                        <p class="flex items-center gap-1 text-[8px] text-[#718078] sm:text-[9px]">
                                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                                aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            {{ $pesanan->created_at->locale('id')->translatedFormat('d F Y') }}
                                        </p>
                                    </div>
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[7px] font-semibold sm:text-[8px] {{ $pesanan->status_color }}">
                                        @if ($pesanan->status_pesanan === 'dikirim')
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                                            </svg>
                                        @elseif($pesanan->status_pesanan === 'diproses')
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                            </svg>
                                        @endif
                                        {{ $pesanan->status_label }}
                                    </span>
                                </div>

                                {{-- Body Card --}}
                                @foreach ($pesanan->detailPesanan as $detail)
                                    <div
                                        class="flex flex-wrap items-center gap-2.5 px-3 py-2.5 sm:flex-nowrap sm:gap-3 sm:px-4">
                                        <div class="flex-shrink-0">
                                            @if ($detail->produk->gambar)
                                                <img src="{{ asset('storage/' . $detail->produk->gambar) }}"
                                                    alt="{{ $detail->produk->nama_produk }}"
                                                    class="h-12 w-12 rounded-md object-cover sm:h-14 sm:w-14">
                                            @else
                                                <div
                                                    class="flex h-12 w-12 items-center justify-center rounded-md bg-[#f3eddf] sm:h-14 sm:w-14">
                                                    <svg class="h-7 w-7 text-[#b8aa96]" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="min-w-[180px] flex-1">
                                            <h3
                                                class="font-display text-[10px] font-bold leading-snug text-[#2C1810] sm:text-xs">
                                                {{ $detail->produk->nama_produk }}</h3>
                                            <div
                                                class="mt-1 flex flex-wrap items-center gap-1.5 text-[8px] text-[#718078] sm:gap-2 sm:text-[9px]">
                                                <span>Jumlah: <strong class="text-[#2C1810]">{{ $detail->jumlah }}
                                                        Pcs</strong></span>
                                                <span aria-hidden="true">•</span>
                                                <span>Harga Satuan: <strong
                                                        class="text-[#2C1810]">Rp{{ number_format($detail->harga_satuan, 0, ',', '.') }}</strong></span>
                                            </div>
                                        </div>

                                        <div
                                            class="min-w-[115px] rounded-md bg-[#faf7ed] px-3 py-2 text-right sm:min-w-[130px]">
                                            <p class="mb-0.5 text-[7px] text-[#718078] sm:text-[8px]">Total Pembayaran</p>
                                            <p class="font-display text-sm font-bold text-[#8B1E1E] sm:text-base">
                                                Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                @endforeach

                                {{-- Footer Card --}}
                                <div class="flex justify-end border-t border-[#f1ece2] bg-[#faf7ed] px-3 py-2 sm:px-4">
                                    <a href="{{ route('pembeli.pesanan.show', $pesanan->id_pesanan) }}"
                                        class="inline-flex items-center gap-1.5 rounded-md border border-[#e7dfd1] bg-white px-2.5 py-1.5 text-[8px] font-semibold text-[#2C1810] transition hover:border-[#8B1E1E] hover:text-[#8B1E1E] sm:text-[9px]">
                                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                            aria-hidden="true">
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
                    </div>

                    {{-- ✅ Pagination Pesanan Aktif --}}
                    @if ($pesananAktif->hasPages())
                        <nav class="mt-4 flex items-center justify-center gap-1.5" aria-label="Pagination pesanan aktif">
                            @if ($pesananAktif->onFirstPage())
                                <span
                                    class="inline-flex cursor-not-allowed items-center rounded-md border border-[#e8dfd1] bg-[#f5f0e2] px-3 py-1.5 text-[11px] font-semibold text-[#c4b8a8]">Previous</span>
                            @else
                                <a href="{{ $pesananAktif->previousPageUrl() }}"
                                    class="inline-flex items-center rounded-md border border-[#e8dfd1] bg-[#f5f0e2] px-3 py-1.5 text-[11px] font-semibold text-[#8B1E1E] transition hover:bg-[#fce4ec]">Previous</a>
                            @endif

                            @foreach ($pesananAktif->getUrlRange(1, $pesananAktif->lastPage()) as $page => $url)
                                @if ($page == $pesananAktif->currentPage())
                                    <span
                                        class="inline-flex h-7 w-7 items-center justify-center rounded-md bg-[#8B1E1E] text-[11px] font-bold text-white">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}"
                                        class="inline-flex h-7 w-7 items-center justify-center rounded-md border border-[#e8dfd1] bg-[#f5f0e2] text-[11px] font-semibold text-[#8B1E1E] transition hover:bg-[#fce4ec]">{{ $page }}</a>
                                @endif
                            @endforeach

                            @if ($pesananAktif->hasMorePages())
                                <a href="{{ $pesananAktif->nextPageUrl() }}"
                                    class="inline-flex items-center rounded-md border border-[#e8dfd1] bg-[#f5f0e2] px-3 py-1.5 text-[11px] font-semibold text-[#8B1E1E] transition hover:bg-[#fce4ec]">Next</a>
                            @else
                                <span
                                    class="inline-flex cursor-not-allowed items-center rounded-md border border-[#e8dfd1] bg-[#f5f0e2] px-3 py-1.5 text-[11px] font-semibold text-[#c4b8a8]">Next</span>
                            @endif
                        </nav>
                    @endif
                @else
                    {{-- Empty State --}}
                    <div class="rounded-lg border border-[#eee8dc] bg-white p-6 text-center sm:p-8">
                        <svg class="mx-auto mb-3 h-12 w-12 text-[#c8bda9]" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        <p class="mb-1 text-[10px] font-semibold text-[#2C1810]">Belum ada pesanan aktif</p>
                        <p class="mb-4 text-[9px] text-[#718078]">Pesanan yang sedang diproses atau dikirim akan muncul di
                            sini.</p>
                        <a href="{{ route('produk.index') }}"
                            class="inline-block rounded-md bg-[#8B1E1E] px-4 py-2 text-[9px] font-semibold text-white transition hover:bg-[#6B1515]">
                            Mulai Belanja
                        </a>
                    </div>
                @endif
            </section>

            {{-- SECTION: RIWAYAT PESANAN --}}
            <section class="animate-fade-in-up" style="animation-delay: 0.5s">
                <div class="mb-2 flex items-center justify-between gap-3 sm:mb-3">
                    <h2 class="flex items-center gap-1.5 font-display text-sm font-bold text-[#2C1810] sm:text-base">
                        <svg class="h-4 w-4 text-[#2E7D32]" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Riwayat Pesanan
                    </h2>
                    <span class="text-[8px] text-[#718078] sm:text-[9px]">
                        Selesai &amp; Dibatalkan
                    </span>
                </div>

                @if ($riwayatPesanan->count() > 0)
                    <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                        @foreach ($riwayatPesanan as $pesanan)
                            <div class="overflow-hidden rounded-lg border border-[#eee8dc] bg-white shadow-sm">
                                {{-- Header --}}
                                <div class="flex items-center justify-between gap-2 border-b border-[#f1ece2] px-3 py-2">
                                    <div>
                                        <p class="font-mono text-[8px] font-bold text-[#2C1810] sm:text-[9px]">
                                            #NC-{{ $pesanan->created_at->format('Y') }}-{{ str_pad($pesanan->id_pesanan, 4, '0', STR_PAD_LEFT) }}
                                        </p>
                                        <p class="text-[7px] text-[#718078] sm:text-[8px]">
                                            {{ $pesanan->created_at->locale('id')->translatedFormat('d F Y') }}</p>
                                    </div>
                                    @if ($pesanan->status_pesanan === 'dibatalkan')
                                        <span
                                            class="inline-flex items-center gap-1 rounded-full bg-[#f8dddd] px-2 py-0.5 text-[7px] font-semibold text-[#9b2727] sm:text-[8px]">
                                            <svg class="h-2.5 w-2.5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                            Dibatalkan
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1 rounded-full bg-[#e8f2e2] px-2 py-0.5 text-[7px] font-semibold text-[#2E7D32] sm:text-[8px]">
                                            <svg class="h-2.5 w-2.5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                            Selesai
                                        </span>
                                    @endif
                                </div>

                                {{-- Body --}}
                                @foreach ($pesanan->detailPesanan as $detail)
                                    <div class="flex gap-2.5 px-3 py-2.5">
                                        <div class="flex-shrink-0">
                                            @if ($detail->produk->gambar)
                                                <img src="{{ asset('storage/' . $detail->produk->gambar) }}"
                                                    alt="{{ $detail->produk->nama_produk }}"
                                                    class="h-10 w-10 rounded-md object-cover sm:h-12 sm:w-12">
                                            @else
                                                <div
                                                    class="flex h-10 w-10 items-center justify-center rounded-md bg-[#f3eddf] sm:h-12 sm:w-12">
                                                    <svg class="h-6 w-6 text-[#b8aa96]" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="flex-1">
                                            <h3
                                                class="font-display text-[9px] font-bold leading-snug text-[#2C1810] sm:text-[10px]">
                                                {{ $detail->produk->nama_produk }}</h3>
                                            <p class="mt-1 text-[7px] text-[#718078] sm:text-[8px]">Jumlah: <strong
                                                    class="text-[#2C1810]">{{ $detail->jumlah }} Pcs</strong></p>
                                            <p class="mt-1 text-[7px] font-semibold text-[#8B1E1E] sm:text-[8px]">Harga:
                                                Rp{{ number_format($detail->harga_satuan, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                @endforeach

                                {{-- Footer --}}
                                <div class="border-t border-[#f1ece2] bg-[#faf7ed] px-3 py-2">
                                    <div class="mb-2 flex items-center justify-between">
                                        <div>
                                            <p class="text-[7px] text-[#718078] sm:text-[8px]">Total Pembayaran</p>
                                            <p class="font-display text-sm font-bold text-[#8B1E1E] sm:text-base">
                                                Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                    <div class="flex gap-1.5">
                                        <a href="{{ route('pembeli.pesanan.show', $pesanan->id_pesanan) }}"
                                            class="inline-flex flex-1 items-center justify-center gap-1 rounded-md border border-[#e7dfd1] bg-white px-2 py-1.5 text-[7px] font-semibold text-[#2C1810] transition hover:border-[#8B1E1E] hover:text-[#8B1E1E] sm:text-[8px]">
                                            <svg class="h-3 w-3" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                            Lihat Detail
                                        </a>
                                        <form action="{{ route('pembeli.pesanan.reorder', $pesanan->id_pesanan) }}"
                                            method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="inline-flex flex-1 items-center justify-center gap-1 rounded-md bg-[#8B1E1E] px-2 py-1.5 text-[7px] font-semibold text-white transition hover:bg-[#6B1515] sm:text-[8px]">
                                                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                                    aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                                </svg>
                                                Beli Lagi
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- ✅ Pagination Riwayat --}}
                    @if ($riwayatPesanan->hasPages())
                        <nav class="mt-4 flex items-center justify-center gap-1.5"
                            aria-label="Pagination riwayat pesanan">
                            @if ($riwayatPesanan->onFirstPage())
                                <span
                                    class="inline-flex cursor-not-allowed items-center rounded-md border border-[#e8dfd1] bg-[#f5f0e2] px-3 py-1.5 text-[11px] font-semibold text-[#c4b8a8]">Previous</span>
                            @else
                                <a href="{{ $riwayatPesanan->previousPageUrl() }}"
                                    class="inline-flex items-center rounded-md border border-[#e8dfd1] bg-[#f5f0e2] px-3 py-1.5 text-[11px] font-semibold text-[#8B1E1E] transition hover:bg-[#fce4ec]">Previous</a>
                            @endif

                            @foreach ($riwayatPesanan->getUrlRange(1, $riwayatPesanan->lastPage()) as $page => $url)
                                @if ($page == $riwayatPesanan->currentPage())
                                    <span
                                        class="inline-flex h-7 w-7 items-center justify-center rounded-md bg-[#8B1E1E] text-[11px] font-bold text-white">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}"
                                        class="inline-flex h-7 w-7 items-center justify-center rounded-md border border-[#e8dfd1] bg-[#f5f0e2] text-[11px] font-semibold text-[#8B1E1E] transition hover:bg-[#fce4ec]">{{ $page }}</a>
                                @endif
                            @endforeach

                            @if ($riwayatPesanan->hasMorePages())
                                <a href="{{ $riwayatPesanan->nextPageUrl() }}"
                                    class="inline-flex items-center rounded-md border border-[#e8dfd1] bg-[#f5f0e2] px-3 py-1.5 text-[11px] font-semibold text-[#8B1E1E] transition hover:bg-[#fce4ec]">Next</a>
                            @else
                                <span
                                    class="inline-flex cursor-not-allowed items-center rounded-md border border-[#e8dfd1] bg-[#f5f0e2] px-3 py-1.5 text-[11px] font-semibold text-[#c4b8a8]">Next</span>
                            @endif
                        </nav>
                    @endif
                @else
                    <div class="rounded-lg border border-[#eee8dc] bg-white p-6 text-center sm:p-8">
                        <svg class="mx-auto mb-3 h-12 w-12 text-[#c8bda9]" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <p class="mb-1 text-[10px] font-semibold text-[#2C1810]">Belum ada riwayat pesanan</p>
                        <p class="text-[9px] text-[#718078]">Pesanan yang selesai atau dibatalkan akan muncul di sini.</p>
                    </div>
                @endif
            </section>
        </div>
    </div>
@endsection