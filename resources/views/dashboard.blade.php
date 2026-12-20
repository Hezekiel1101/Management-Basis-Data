@extends('layouts.app')

@section('title', 'Dashboard — Arsenio Jaya Abadi')
@section('page_title')
    <span id="sapaText">{{ $greeting }}</span>, {{ $namaPetugas }}!
@endsection
@section('page_description', 'Berikut ringkasan data toko hari ini.')

@push('styles')
    <style>
        .dashboard-content { display: block; width: 100%; min-width: 0; }
        .keuangan-row, .counter-row, .chart-row, .tables-row { display: grid; margin-bottom: 24px; }
        .keuangan-row { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
        .keu-card { padding: 22px 24px; border-radius: 12px; color: #fff; box-shadow: var(--shadow); }
        .keu-card.penjualan { background: var(--navy); }
        .keu-card.pembelian { background: #1E3A5F; }
        .keu-card.laba { background: linear-gradient(135deg, #14532D, #166534); }
        .keu-card.laba-rugi { background: linear-gradient(135deg, #7F1D1D, #991B1B); }
        .keu-label { margin-bottom: 6px; color: rgba(255,255,255,.5); font-size: 13px; font-weight: 500; }
        .keu-value { color: #fff; font: 700 22px 'Inter', sans-serif; white-space: nowrap; }
        .keu-sub { margin-top: 4px; color: rgba(255,255,255,.4); font-size: 12px; }
        .counter-row { grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 12px; }
        .counter-card { display: block; padding: 20px 14px; border: 1px solid var(--border); border-radius: 12px; background: var(--surface); text-align: center; text-decoration: none; transition: all .18s; }
        .counter-card:hover { border-color: var(--blue-lt); box-shadow: 0 6px 20px rgba(29,112,184,.1); transform: translateY(-3px); }
        .counter-card .c-num { color: var(--navy); font: 700 32px 'Inter', sans-serif; line-height: 1; }
        .counter-card .c-lbl { margin-top: 6px; color: var(--muted); font-size: 13px; font-weight: 500; }
        @keyframes countUp { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        .counter-card { animation: countUp .4s ease both; }
        .counter-card:nth-child(1) { animation-delay: .05s; }
        .counter-card:nth-child(2) { animation-delay: .1s; }
        .counter-card:nth-child(3) { animation-delay: .15s; }
        .counter-card:nth-child(4) { animation-delay: .2s; }
        .counter-card:nth-child(5) { animation-delay: .25s; }
        .counter-card:nth-child(6) { animation-delay: .3s; }
        .chart-row { grid-template-columns: 2fr 1fr; gap: 20px; }
        .chart-card, .table-card { min-width: 0; overflow: hidden; border: 1px solid var(--border); border-radius: 12px; background: var(--surface); box-shadow: var(--shadow); }
        .chart-card { padding: 20px 24px; }
        .chart-card-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 20px; }
        .chart-card-header h3, .table-head h3 { color: var(--text); font: 600 15px 'Inter', sans-serif; }
        .chart-legend { display: flex; gap: 16px; }
        .legend-item { display: flex; align-items: center; gap: 6px; color: var(--muted); font-size: 12px; }
        .legend-dot { width: 10px; height: 10px; border-radius: 50%; }
        .chart-canvas-wrap, .donut-wrap { position: relative; height: 220px; }
        .donut-wrap { display: flex; align-items: center; justify-content: center; }
        .donut-center { position: absolute; text-align: center; pointer-events: none; }
        .donut-center-num { color: var(--navy); font: 700 22px 'Inter', sans-serif; }
        .donut-center-lbl { margin-top: 2px; color: var(--muted); font-size: 11px; }
        .tables-row { grid-template-columns: 1fr 1fr; gap: 20px; }
        .table-head { display: flex; align-items: center; justify-content: space-between; padding: 16px 20px; border-bottom: 1px solid var(--border); }
        .table-head a { color: var(--blue); font-size: 13px; font-weight: 500; text-decoration: none; }
        .table-head a:hover { text-decoration: underline; }
        .table-scroll { overflow-x: auto; }
        .dashboard-table { width: 100%; border-collapse: collapse; }
        .dashboard-table .currency-nowrap { white-space: nowrap; }
        .dashboard-table th { padding: 11px 20px; border-bottom: 1px solid var(--border); background: #F8FAFC; color: var(--muted); font-size: 11px; font-weight: 600; letter-spacing: .05em; text-align: left; text-transform: uppercase; }
        .dashboard-table td { padding: 13px 20px; border-bottom: 1px solid #F1F5F9; font-size: 14px; }
        .dashboard-table tr:last-child td { border-bottom: 0; }
        .dashboard-table tbody tr:hover td { background: #F8FAFC; }
        .td-muted { color: var(--muted); font-size: 12px; }
        .td-bold { color: var(--navy); font-weight: 600; }
        .badge { display: inline-block; padding: 3px 9px; border-radius: 5px; font-size: 11px; font-weight: 600; }
        .badge-tunai { background: #DCFCE7; color: #166534; }
        .badge-transfer { background: #EDE9FE; color: #5B21B6; }
        .badge-kredit { background: #FEE2E2; color: #DC2626; }
        .badge-pending { background: #FEF3C7; color: #92400E; }
        .empty-row td { padding: 24px; color: var(--muted); text-align: center; }
        @media (max-width: 1200px) { .chart-row { grid-template-columns: 1fr; } }
        @media (max-width: 1100px) {
            .counter-row { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .tables-row { grid-template-columns: 1fr; }
        }
        @media (max-width: 768px) {
            .keuangan-row { grid-template-columns: 1fr; }
            .counter-row { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .chart-card-header { align-items: flex-start; flex-direction: column; }
            .dashboard-table th, .dashboard-table td { padding-right: 12px; padding-left: 12px; }
        }
    </style>
@endpush

@section('content')
@php
    $counterCards = [
        ['Barang', $totalBarang, route('barang.index')],
        ['Customer', $totalCustomer, route('customer.index')],
        ['Supplier', $totalSupplier, route('supplier.index')],
        ['Nota', $totalNota, route('nota.index')],
        ['Invoice', $totalInvoice, route('invoice.index')],
        ['Petugas', $totalPetugas, route('petugas.index')],
    ];
@endphp

<div class="dashboard-content">
    <section class="keuangan-row" aria-label="Ringkasan keuangan">
        <article class="keu-card penjualan">
            <div class="keu-label">Total Penjualan</div>
            <div class="keu-value">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</div>
            <div class="keu-sub">Dari {{ number_format($totalNota, 0, ',', '.') }} nota</div>
        </article>
        <article class="keu-card pembelian">
            <div class="keu-label">Total Pembelian</div>
            <div class="keu-value">Rp {{ number_format($totalPembelian, 0, ',', '.') }}</div>
            <div class="keu-sub">Dari {{ number_format($totalInvoice, 0, ',', '.') }} invoice</div>
        </article>
        <article class="keu-card {{ $labaKotor >= 0 ? 'laba' : 'laba-rugi' }}">
            <div class="keu-label">{{ $labaKotor >= 0 ? 'Laba Kotor' : 'Rugi Kotor' }}</div>
            <div class="keu-value">Rp {{ number_format(abs($labaKotor), 0, ',', '.') }}</div>
            <div class="keu-sub">Penjualan &minus; Pembelian</div>
        </article>
    </section>

    <section class="counter-row" aria-label="Jumlah data">
        @foreach ($counterCards as [$label, $count, $url])
            <a href="{{ $url }}" class="counter-card">
                <div class="c-num" data-target="{{ $count }}">0</div>
                <div class="c-lbl">{{ $label }}</div>
            </a>
        @endforeach
    </section>

    <section class="chart-row">
        <article class="chart-card">
            <div class="chart-card-header">
                <h3>Penjualan vs Pembelian (12 Bulan Terakhir)</h3>
                <div class="chart-legend">
                    <div class="legend-item"><span class="legend-dot" style="background:#1D70B8;"></span>Penjualan</div>
                    <div class="legend-item"><span class="legend-dot" style="background:#EF9F27;"></span>Pembelian</div>
                </div>
            </div>
            <div class="chart-canvas-wrap"><canvas id="barChart"></canvas></div>
        </article>
        <article class="chart-card">
            <div class="chart-card-header"><h3>Distribusi Data</h3></div>
            <div class="donut-wrap">
                <canvas id="donutChart"></canvas>
                <div class="donut-center">
                    <div class="donut-center-num">{{ number_format(array_sum($donutData), 0, ',', '.') }}</div>
                    <div class="donut-center-lbl">Total Entitas</div>
                </div>
            </div>
        </article>
    </section>

    <section class="tables-row">
        <article class="table-card">
            <div class="table-head">
                <h3>Nota Terbaru</h3>
                <a href="{{ route('nota.index') }}">Lihat semua &rarr;</a>
            </div>
            <div class="table-scroll" style="overflow-x: auto;">
                <table class="dashboard-table">
                    <thead><tr><th>Tanggal</th><th>Customer</th><th>Total</th></tr></thead>
                    <tbody>
                        @forelse ($notas as $nota)
                            <tr>
                                <td class="td-muted">{{ $nota->tanggal_nota ? \Illuminate\Support\Carbon::parse($nota->tanggal_nota)->format('d/m/Y') : '-' }}</td>
                                <td class="td-bold">{{ $nota->customer?->nama_customer ?? '-' }}</td>
                                <td class="currency-nowrap">Rp {{ number_format((int) $nota->total_sum, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr class="empty-row"><td colspan="3">Belum ada nota.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>

        <article class="table-card">
            <div class="table-head">
                <h3>Invoice Terbaru</h3>
                <a href="{{ route('invoice.index') }}">Lihat semua &rarr;</a>
            </div>
            <div class="table-scroll" style="overflow-x: auto;">
                <table class="dashboard-table">
                    <thead><tr><th>No. Invoice</th><th>Supplier</th><th>Total</th><th>Bayar</th></tr></thead>
                    <tbody>
                        @forelse ($invoices as $invoice)
                            @php
                                $payment = strtolower((string) $invoice->payment);
                                $paymentClass = str_contains($payment, 'tunai')
                                    ? 'badge-tunai'
                                    : (str_contains($payment, 'transfer')
                                        ? 'badge-transfer'
                                        : (str_contains($payment, 'kredit') ? 'badge-kredit' : 'badge-pending'));
                            @endphp
                            <tr>
                                <td class="td-bold">{{ $invoice->no_invoice ?: '#' . $invoice->id_invoice }}</td>
                                <td class="td-muted">{{ $invoice->supplier?->nama_supplier ?? '-' }}</td>
                                <td class="currency-nowrap">Rp {{ number_format((int) $invoice->total_sum, 0, ',', '.') }}</td>
                                <td><span class="badge {{ $paymentClass }}">{{ ucfirst($invoice->payment ?: '-') }}</span></td>
                            </tr>
                        @empty
                            <tr class="empty-row"><td colspan="4">Belum ada invoice.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>
    </section>
</div>
@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
    <script>
        const chartLabels = @json($chartLabels);
        const salesData = @json($chartPenjualan);
        const purchaseData = @json($chartPembelian);
        const donutData = @json($donutData);
        const donutLabels = @json($donutLabels);

        function animateCounter(element) {
            const target = Number.parseInt(element.dataset.target, 10) || 0;
            if (target === 0) {
                element.textContent = '0';
                return;
            }

            const step = Math.ceil(target / (800 / 16));
            let current = 0;
            const timer = setInterval(() => {
                current = Math.min(current + step, target);
                element.textContent = current.toLocaleString('id-ID');
                if (current >= target) clearInterval(timer);
            }, 16);
        }
        document.querySelectorAll('.c-num[data-target]').forEach(animateCounter);

        function updateGreeting() {
            const hour = new Date().getHours();
            document.getElementById('sapaText').textContent =
                hour < 11 ? 'Selamat pagi' : (hour < 15 ? 'Selamat siang' : (hour < 18 ? 'Selamat sore' : 'Selamat malam'));
        }
        updateGreeting();
        setInterval(updateGreeting, 1000);

        const rupiahAxis = value => 'Rp ' + (
            Math.abs(value) >= 1000000 ? (value / 1000000).toFixed(1) + 'jt' :
            Math.abs(value) >= 1000 ? (value / 1000).toFixed(0) + 'rb' : value
        );
        const tooltipStyle = {
            backgroundColor: '#072448',
            titleColor: '#fff',
            bodyColor: 'rgba(255,255,255,.75)',
            padding: 10,
            cornerRadius: 8
        };

        Chart.defaults.font.family = "'Inter', sans-serif";
        Chart.defaults.color = '#64748B';
        new Chart(document.getElementById('barChart'), {
            type: 'bar',
            data: {
                labels: chartLabels,
                datasets: [
                    { label: 'Penjualan', data: salesData, backgroundColor: 'rgba(29,112,184,.85)', borderRadius: 5, borderSkipped: false },
                    { label: 'Pembelian', data: purchaseData, backgroundColor: 'rgba(239,159,39,.85)', borderRadius: 5, borderSkipped: false }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        ...tooltipStyle,
                        callbacks: { label: context => ' Rp ' + context.parsed.y.toLocaleString('id-ID') }
                    }
                },
                scales: {
                    x: { grid: { display: false }, ticks: { maxRotation: 45 } },
                    y: { grid: { color: '#F1F5F9' }, ticks: { callback: rupiahAxis } }
                }
            }
        });
        new Chart(document.getElementById('donutChart'), {
            type: 'doughnut',
            data: {
                labels: donutLabels,
                datasets: [{
                    data: donutData,
                    backgroundColor: ['#1D70B8', '#4A9BE0', '#EF9F27', '#16A34A', '#7C3AED', '#0891B2'],
                    borderWidth: 0,
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 10, boxHeight: 10, padding: 12, font: { size: 12 } }
                    },
                    tooltip: { ...tooltipStyle }
                }
            }
        });
    </script>
@endpush
