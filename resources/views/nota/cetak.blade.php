<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Nota #{{ $nota->id_nota }}</title>
    <style>
        @page { size: A4; margin: 12mm; }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            width: 210mm;
            max-width: 100%;
            margin: 0 auto;
            padding: 8mm;
            color: #000;
            font-family: Arial, sans-serif;
            font-size: 14px;
        }
        .nota-meta { margin-bottom: 10px; text-align: right; line-height: 1.5; }
        .nota-meta p { margin: 0; }
        .nota-title {
            width: 350px;
            max-width: 100%;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            font-size: 24px;
            font-weight: 700;
        }
        table { width: 100%; margin-top: 10px; border: 1px solid #000; border-collapse: collapse; table-layout: fixed; }
        th, td { padding: 8px; border: 1px solid #000; }
        th { background: #f4f4f4; text-align: center; }
        tbody td { height: 30px; }
        .nota-quantity { width: 20%; text-align: center; }
        .nota-name { width: 50%; }
        .nota-price, .nota-amount { width: 15%; text-align: right; }
        .nota-total { padding: 10px; font-size: 18px; font-weight: 700; text-align: right; }
        .nota-signatures { display: flex; justify-content: space-between; margin-top: 50px; }
        .nota-signatures p { margin: 0; }
        @media print {
            body { width: auto; max-width: none; margin: 0; padding: 0; }
            th { print-color-adjust: exact; -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body>
    <div class="nota-meta">
        <p>Tanggal: {{ $nota->tanggal_nota ? \Illuminate\Support\Carbon::parse($nota->tanggal_nota)->format('d F Y') : '-' }}</p>
        <p>Tuan/Toko: <strong>{{ $nota->customer?->nama_customer ?? '-' }}</strong></p>
    </div>

    <div class="nota-title">NOTA NO. {{ $nota->id_nota }}</div>

    <table>
        <thead>
            <tr>
                <th class="nota-quantity">BANYAKNYA</th>
                <th class="nota-name">NAMA BARANG</th>
                <th class="nota-price">HARGA</th>
                <th class="nota-amount">JUMLAH</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($details as $detail)
                @php
                    $unitPrice = (int) ($detail->barang?->harga_jual ?? 0);
                    $storedSubtotal = (int) ($detail->subtotal ?? 0);
                    $subtotal = $storedSubtotal > 0
                        ? $storedSubtotal
                        : (int) $detail->banyaknya * $unitPrice;
                @endphp
                <tr>
                    <td class="nota-quantity">{{ $detail->banyaknya }}</td>
                    <td class="nota-name">{{ $detail->barang?->nama_barang ?? 'Barang tidak tersedia' }}</td>
                    <td class="nota-price">{{ number_format($unitPrice, 0, ',', '.') }}</td>
                    <td class="nota-amount">{{ number_format($subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            @for ($blank = 0; $blank < 8; $blank++)
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
            @endfor
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" class="nota-total">Jumlah Rp. {{ number_format($total, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="nota-signatures">
        <p>Tanda terima,<br><br><br>( ................. )</p>
        <p>Hormat kami,<br><br><br>( ................. )</p>
    </div>

    <script>
        window.onload = function() { window.print(); };
    </script>
</body>
</html>
