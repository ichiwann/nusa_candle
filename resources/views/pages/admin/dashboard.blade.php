@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Admin')

@section('content')
    @php
        $totalOrders = array_sum($chartData['orders']);
        $hasData = array_sum($chartData['revenue']) > 0 || array_sum($chartData['orders']) > 0;
    @endphp

    <div class="admin-dashboard text-[#29261e]">
        <section class="dashboard-heading mb-5 min-h-20 bg-white px-4 py-4 md:px-6">
            <h1 class="display-font text-3xl font-semibold leading-tight text-[#29261e]">Dashboard Admin</h1>
            <p class="mt-1 text-sm text-[#77736b]">Lilin Aroma Terapi Aroma Apel Malang (Signature Edition).</p>
        </section>

        <section class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4" aria-label="Ringkasan dashboard">
            <a href="{{ route('admin.products.index') }}"
                class="dashboard-stat-card block min-h-[96px] min-w-0 border-l-[3px] border-[#416b52] bg-white p-2.5 text-left transition duration-150 hover:-translate-y-0.5 hover:shadow-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#a51f27]"
                aria-label="Buka manajemen produk" title="Buka manajemen produk">
                <div class="mb-1.5 flex items-start justify-between gap-2">
                    <p class="text-[8px] font-semibold uppercase tracking-[0.08em] text-[#625f56]">Total Produk</p>
                    <span class="flex h-5 w-5 items-center justify-center bg-[#edf0e7] text-[#537056]">
                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </span>
                </div>
                <p class="display-font text-xl font-semibold leading-none text-[#29261e]">
                    {{ number_format($totalProducts) }}</p>
                <p class="mt-1 text-[10px] leading-tight text-[#77736b]">Produk terdaftar di katalog</p>
            </a>

            <a href="{{ route('admin.orders.index') }}"
                class="dashboard-stat-card block min-h-[96px] min-w-0 border-l-[3px] border-[#b4262d] bg-white p-2.5 text-left transition duration-150 hover:-translate-y-0.5 hover:shadow-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#a51f27]"
                aria-label="Buka daftar pesanan" title="Buka daftar pesanan">
                <div class="mb-1.5 flex items-start justify-between gap-2">
                    <p class="text-[8px] font-semibold uppercase tracking-[0.08em] text-[#625f56]">Total Pesanan</p>
                    <span class="flex h-5 w-5 items-center justify-center bg-[#fbe6e4] text-[#b3262d]">
                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </span>
                </div>
                <p class="display-font text-xl font-semibold leading-none text-[#29261e]">{{ number_format($totalOrders) }}
                </p>
                <p class="mt-1 text-[10px] leading-tight text-[#77736b]">Pesanan dalam periode terpilih</p>
            </a>

            <a href="{{ route('admin.payments.index') }}"
                class="dashboard-stat-card block min-h-[96px] min-w-0 border-l-[3px] border-[#416b52] bg-white p-2.5 text-left transition duration-150 hover:-translate-y-0.5 hover:shadow-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#a51f27]"
                aria-label="Buka daftar pembayaran" title="Buka daftar pembayaran">
                <div class="mb-1.5 flex items-start justify-between gap-2">
                    <p class="text-[8px] font-semibold uppercase tracking-[0.08em] text-[#625f56]">Total Pembayaran</p>
                    <span class="flex h-5 w-5 items-center justify-center bg-[#d8f0d2] text-[#3d7b45]">
                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 7h18v10H3zM7 11h.01M17 13h.01M12 10a2 2 0 100 4 2 2 0 000-4z" />
                        </svg>
                    </span>
                </div>
                <p class="display-font text-xl font-semibold leading-tight text-[#29261e]">Rp
                    {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                <p class="mt-1 text-[10px] leading-tight text-[#77736b]">Pendapatan pesanan selesai</p>
            </a>

            <a href="{{ route('admin.hadiah.index') }}"
                class="dashboard-stat-card block min-h-[96px] min-w-0 border-l-[3px] border-[#416b52] bg-white p-2.5 text-left transition duration-150 hover:-translate-y-0.5 hover:shadow-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#a51f27]"
                aria-label="Buka pengelolaan hadiah poin" title="Buka pengelolaan hadiah poin">
                <div class="mb-1.5 flex items-start justify-between gap-2">
                    <p class="text-[8px] font-semibold uppercase tracking-[0.08em] text-[#625f56]">Poin Nusa Berjalan</p>
                    <span class="flex h-5 w-5 items-center justify-center bg-[#edf0e7] text-[#537056]">
                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 3l2.2 4.5 5 .7-3.6 3.5.8 5-4.4-2.4-4.4 2.4.8-5-3.6-3.5 5-.7L12 3z" />
                        </svg>
                    </span>
                </div>
                <p class="display-font text-xl font-semibold leading-none text-[#29261e]">{{ number_format($totalPoints) }}
                </p>
                <p class="mt-1 text-[10px] leading-tight text-[#77736b]">Poin aktif member</p>
            </a>
        </section>

        <section class="dashboard-chart mt-5 min-h-[390px] bg-white p-5 md:p-6">
            {{-- Filter periode: bulan + tahun --}}
            <form method="GET" action="{{ route('admin.dashboard') }}"
                class="mb-4 flex flex-wrap items-center gap-2 border-b border-[#f0ede7] pb-4">
                <label class="flex items-center gap-1.5">
                    <span class="text-[10px] font-semibold uppercase tracking-[0.1em] text-[#625f56]">Bulan</span>
                    <select name="bulan" onchange="this.form.submit()" aria-label="Filter bulan"
                        class="rounded-md border border-[#e7e2d9] bg-[#fbfaf7] px-2.5 py-1.5 text-[11px] font-semibold text-[#51483f] outline-none focus:border-[#64835d]">
                        @foreach ([1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'] as $nomor => $nama)
                            <option value="{{ $nomor }}" @selected($filterBulan === $nomor)>{{ $nama }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="flex items-center gap-1.5">
                    <span class="text-[10px] font-semibold uppercase tracking-[0.1em] text-[#625f56]">Tahun</span>
                    <select name="tahun" onchange="this.form.submit()" aria-label="Filter tahun"
                        class="rounded-md border border-[#e7e2d9] bg-[#fbfaf7] px-2.5 py-1.5 text-[11px] font-semibold text-[#51483f] outline-none focus:border-[#64835d]">
                        @foreach ($daftarTahun as $t)
                            <option value="{{ $t }}" @selected($filterTahun === $t)>{{ $t }}</option>
                        @endforeach
                    </select>
                </label>

                <span class="ml-auto text-[10px] text-[#8c8378]">
                    {{ \Illuminate\Support\Carbon::create($filterTahun, $filterBulan, 1)->locale('id')->translatedFormat('F Y') }}
                    · {{ count($chartData['labels']) }} minggu
                </span>
            </form>

            <div class="relative h-[280px] sm:h-[320px]">
                <canvas id="salesChart" aria-label="Grafik tren penjualan per minggu"></canvas>

                {{-- ✅ Overlay saat bulan terpilih belum punya transaksi --}}
                @if (!$hasData)
                    <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center gap-1">
                        <svg class="h-8 w-8 text-[#c9bda9]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                                d="M3 3v18h18M7 14l4-4 3 3 5-6" />
                        </svg>
                        <p class="text-[11px] font-semibold text-[#8c8378]">Belum ada transaksi pada periode ini</p>
                    </div>
                @endif
            </div>
            <p id="chart-detail" class="mt-2 min-h-5 text-[11px] text-[#77736b]" role="status" aria-live="polite">
                Klik titik pada grafik untuk melihat rincian minggu tersebut.
            </p>
        </section>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const chartElement = document.getElementById('salesChart');
        const chartDetail = document.getElementById('chart-detail');
        const chartData = @json($chartData);
        const stageLabels = chartData.labels;

        if (chartElement && typeof Chart !== 'undefined') {
            const chartContext = chartElement.getContext('2d');

            const salesChart = new Chart(chartContext, {
                type: 'line',
                data: {
                    labels: chartData.labels,
                    datasets: [{
                            label: 'Pendapatan Lilin Apel (Juta Rp)',
                            data: chartData.revenue.map(value => value / 1000000),
                            borderColor: '#376539',
                            backgroundColor: 'rgba(55, 101, 57, 0.10)',
                            borderWidth: 2,
                            pointRadius: 0,
                            pointHoverRadius: 3,
                            tension: 0.2,
                            fill: true,
                            yAxisID: 'y',
                        },
                        {
                            label: 'Volume Terjual (Gelas)',
                            data: chartData.orders,
                            borderColor: '#b31d28',
                            backgroundColor: 'rgba(179, 29, 40, 0.12)',
                            borderWidth: 2,
                            pointRadius: 2,
                            pointHoverRadius: 4,
                            tension: 0.2,
                            fill: true,
                            yAxisID: 'y1',
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                    layout: {
                        padding: {
                            top: 8,
                            right: 3,
                            bottom: 0,
                            left: 3
                        },
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: '#1e211c',
                            titleFont: {
                                family: 'Playfair Display',
                                size: 12
                            },
                            bodyFont: {
                                family: 'DM Sans',
                                size: 11
                            },
                            padding: 10,
                            cornerRadius: 4,
                        },
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false,
                            },
                            border: {
                                color: '#e8e2d6',
                            },
                            ticks: {
                                color: '#5e594f',
                                font: {
                                    family: 'DM Sans',
                                    size: 10
                                },
                                maxRotation: 0,
                                minRotation: 0,
                                autoSkip: false,
                                callback: function(value, index) {
                                    return stageLabels[index] ?? this.getLabelForValue(value);
                                },
                            },
                        },
                        y: {
                            type: 'linear',
                            position: 'left',
                            beginAtZero: true,
                            min: 0,
                            grid: {
                                color: '#eee9df',
                                borderDash: [2, 3],
                                drawTicks: false,
                            },
                            border: {
                                display: false,
                            },
                            ticks: {
                                display: false,
                            },
                        },
                        y1: {
                            type: 'linear',
                            position: 'right',
                            beginAtZero: true,
                            min: 0,
                            grid: {
                                drawOnChartArea: false,
                            },
                            border: {
                                display: false,
                            },
                            ticks: {
                                display: false,
                            },
                        },
                    },
                },
            });

            chartElement.addEventListener('click', event => {
                const [activePoint] = salesChart.getElementsAtEventForMode(
                    event,
                    'index', {
                        intersect: false
                    },
                    true,
                );

                if (!activePoint || !chartDetail) {
                    return;
                }

                const weekIndex = activePoint.index;
                const weekLabel = stageLabels[weekIndex];
                const formattedWeek = Array.isArray(weekLabel) ? weekLabel.join(' ') : weekLabel;
                const formattedRevenue = new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    maximumFractionDigits: 0,
                }).format(chartData.revenue[weekIndex] ?? 0);
                const weekOrders = new Intl.NumberFormat('id-ID').format(chartData.orders[weekIndex] ?? 0);

                chartDetail.textContent =
                    `${formattedWeek} · Pendapatan ${formattedRevenue} · Pesanan ${weekOrders}`;
            });
        }

        const dropdowns = [...document.querySelectorAll('[data-dashboard-dropdown]')];

        function closeDropdown(dropdown) {
            const toggle = dropdown.querySelector('button[aria-controls]');
            const menu = document.getElementById(toggle.getAttribute('aria-controls'));

            menu.classList.add('hidden');
            toggle.setAttribute('aria-expanded', 'false');
        }

        dropdowns.forEach(dropdown => {
            const toggle = dropdown.querySelector('button[aria-controls]');
            const menu = document.getElementById(toggle.getAttribute('aria-controls'));

            toggle.addEventListener('click', () => {
                const shouldOpen = menu.classList.contains('hidden');

                dropdowns.forEach(closeDropdown);
                if (shouldOpen) {
                    menu.classList.remove('hidden');
                    toggle.setAttribute('aria-expanded', 'true');
                }
            });
        });

        document.addEventListener('click', event => {
            dropdowns.forEach(dropdown => {
                if (!dropdown.contains(event.target)) {
                    closeDropdown(dropdown);
                }
            });
        });

        document.addEventListener('keydown', event => {
            if (event.key !== 'Escape') {
                return;
            }

            dropdowns.forEach(dropdown => {
                const toggle = dropdown.querySelector('button[aria-controls]');
                const menu = document.getElementById(toggle.getAttribute('aria-controls'));

                if (!menu.classList.contains('hidden')) {
                    closeDropdown(dropdown);
                    toggle.focus();
                }
            });
        });
    </script>
@endsection