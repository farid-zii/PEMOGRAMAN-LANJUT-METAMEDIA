<!DOCTYPE html>
<html>

<head>
    <title>Laporan Penjualan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid black;
            padding: 6px;
        }

        th {
            background: #eee;
        }

        h2,
        h4 {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

    </style>
</head>

<body>
    <h2>LAPORAN PENJUALAN</h2>
    @if($startDate && $endDate)
    <h4>Periode {{ $startDate }} s/d {{ $endDate }}</h4>
    @endif
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Tanggal</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Total (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @foreach($datas as $d)
            @php $grandTotal += $d->total_harga; @endphp
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $d->product->nama_produk }}</td>
                <td>{{ $d->tanggal_penjualan }}</td>
                <td>{{ $d->jumlah}}</td>
                <td class="text-right">
                    {{ number_format($d->product->harga, 0, ',', '.') }}
                </td>
                <td class="text-right">
                    {{ number_format($d->total_harga, 0, ',', '.') }}
                </td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5" class="text-right">Grand Total</th>
                <th class="text-right">
                    Rp {{ number_format($grandTotal, 0, ',', '.') }}
                </th>
            </tr>
        </tfoot>
    </table>
</body>

</html>
