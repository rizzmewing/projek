<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penjualan</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th,td { border: 1px solid #000; padding: 6px; }
    </style>
</head>
<body>
    <h3>Laporan Penjualan</h3>
    <table>
        <tr><th>ID</th><th>Pelanggan</th><th>Total</th><th>Tanggal</th></tr>
        @foreach($transactions as $t)
        <tr>
            <td>{{ $t->id }}</td>
            <td>{{ $t->customer->name }}</td>
            <td>Rp {{ number_format($t->total,0,',','.') }}</td>
            <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>
