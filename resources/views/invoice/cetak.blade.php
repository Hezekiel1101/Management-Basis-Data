<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $invoice->no_invoice ?: 'Cetak' }}</title>
    <style>
        @page { size: A4; margin: 12mm; }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 8mm;
            color: #000;
            font-family: Arial, sans-serif;
            font-size: 14px;
        }
        .invoice-heading { margin-bottom: 20px; font-size: 30px; font-weight: 700; }
        .invoice-company { line-height: 1.5; }
        .invoice-info { display: flex; justify-content: space-between; gap: 24px; margin-bottom: 30px; }
        .invoice-info > div { line-height: 1.7; }
        table { width: 100%; margin-top: 10px; border-collapse: collapse; }
        th, td { padding: 8px; border: 1px solid #000; }
        th { background: #1f6eb5; color: #fff; text-align: center; }
        .invoice-col-no { width: 7%; }
        .invoice-col-code { width: 17%; }
        .invoice-col-name { width: 30%; }
        .invoice-col-quantity { width: 13%; }
        .invoice-col-price { width: 16%; }
        .invoice-col-amount { width: 17%; }
        .center { text-align: center; }
        .right { text-align: right; }
        .invoice-total td { font-weight: 700; }
        .terbilang { margin-top: 10px; }
        .terbilang-box { min-height: 50px; margin-top: 10px; padding: 10px; border: 1px solid #000; }
        .invoice-footer { display: flex; justify-content: space-between; margin-top: 40px; }
        .invoice-signature { width: 200px; }
        .no-print { margin-top: 20px; }
        @media print {
            th {
                background: #1f6eb5 !important;
                color: #fff !important;
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="invoice-heading">INVOICE</div>

    <div class="invoice-company">
        <strong>PT Arsenio Jaya Abadi</strong><br>
        Tangerang Selatan<br>
        Email : info@arseniojaya.com
    </div>

    <div class="invoice-info">
        <div>
            <br>Kepada Yth :<br>
            <strong>{{ $invoice->supplier?->nama_supplier ?? '-' }}</strong>
        </div>
        <div>
            <br>No Invoice : {{ $invoice->no_invoice ?: '-' }}<br>
            Tanggal : {{ $invoice->tanggal ? \Illuminate\Support\Carbon::parse($invoice->tanggal)->format('d-m-Y') : '-' }}<br>
            Payment : {{ $invoice->payment ?? '-' }}<br>
            Jatuh Tempo : {{ $invoice->jatuh_tempo ? \Illuminate\Support\Carbon::parse($invoice->jatuh_tempo)->format('d-m-Y') : '-' }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="invoice-col-no">No</th>
                <th class="invoice-col-code">Kode Produk</th>
                <th class="invoice-col-name">Nama Produk</th>
                <th class="invoice-col-quantity">Quantity</th>
                <th class="invoice-col-price">Price</th>
                <th class="invoice-col-amount">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($details as $index => $detail)
                @php
                    $storedAmount = (int) ($detail->amount ?? 0);
                    $unitPrice = (int) ($detail->barang?->harga_jual ?? 0);
                    $lineAmount = $storedAmount > 0
                        ? $storedAmount
                        : (int) $detail->quantity * $unitPrice;
                @endphp
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td class="center">{{ $detail->id_barang }}</td>
                    <td>{{ $detail->barang?->nama_barang ?? '-' }}</td>
                    <td class="center">{{ $detail->quantity }}</td>
                    <td>Rp {{ number_format($unitPrice, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($lineAmount, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            @for ($blank = $details->count() + 1; $blank <= 10; $blank++)
                <tr>
                    <td class="center">{{ $blank }}</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
            @endfor
        </tbody>
        <tfoot>
            <tr class="invoice-total">
                <td colspan="5" class="right">Total</td>
                <td>Rp {{ number_format($total, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="terbilang">
        <strong>Terbilang:</strong>
        <div class="terbilang-box">{{ $invoice->terbilang ?? '' }}</div>
    </div>

    <div class="invoice-footer">
        <div class="invoice-signature">Diterima oleh,<br><br><br><br>( .......................... )</div>
        <div class="invoice-signature">Hormat kami,<br><br><br><br>( .......................... )</div>
    </div>

    <button class="no-print" type="button" onclick="window.print()">Cetak Dokumen</button>
    <script>
        window.onload = function() { window.print(); };
    </script>
</body>
</html>
