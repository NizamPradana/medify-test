<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Print Kategori</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table, th, td {
            border: 1px solid #000;
        }

        th, td {
            padding: 6px;
        }

        th {
            background: #f2f2f2;
        }

        footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            font-size: 10px;
            text-align: right;
        }
    </style>
</head>
<body>

    <h3>Detail Kategori</h3>

    <p>
        <strong>Nama Kategori:</strong> {{ $category->nama }} <br>
        <strong>Kode Kategori:</strong> {{ $category->kode }}
    </p>

    <h4>Daftar Item</h4>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Nama Item</th>
                <th>Harga Beli</th>
                <th>Laba (%)</th>
                <th>Supplier</th>
            </tr>
        </thead>
        <tbody>
        @forelse($category->items as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ number_format($item->harga_beli) }}</td>
                <td>{{ $item->laba }}</td>
                <td>{{ $item->supplier }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5" align="center">
                    Tidak ada item
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <footer>
        Dicetak pada: {{ now()->format('d-m-Y H:i:s') }}
    </footer>

</body>
</html>
