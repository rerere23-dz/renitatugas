<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bukti Peminjaman</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .box { border: 1px solid #000; padding: 10px; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 6px; }
        .signature { margin-top: 40px; text-align: center; }
    </style>
</head>
<body>

<div class="header">
    <h2>BUKTI PEMINJAMAN BARANG</h2>
    <p>PT Contoh Inventaris</p>
</div>

<div class="box">
    <table>
        <tr>
            <td><strong>Nama Peminjam</strong></td>
            <td>: {{ $borrowing->user->name }}</td>
        </tr>
        <tr>
            <td><strong>Divisi</strong></td>
            <td>: {{ $borrowing->user->division->name ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Barang</strong></td>
            <td>: {{ $borrowing->inventory->name }}</td>
        </tr>
        <tr>
            <td><strong>Jumlah</strong></td>
            <td>: {{ $borrowing->quantity }}</td>
        </tr>
        <tr>
            <td><strong>Tanggal Pinjam</strong></td>
            <td>: {{ $borrowing->borrowed_at->format('d-m-Y') }}</td>
        </tr>
        <tr>
            <td><strong>Status</strong></td>
            <td>: {{ strtoupper($borrowing->status) }}</td>
        </tr>
    </table>
</div>

<div class="signature">
    <table>
        <tr>
            <td>Peminjam</td>
            <td>Admin</td>
        </tr>
        <tr><td height="80"></td><td></td></tr>
        <tr>
            <td>( __________ )</td>
            <td>( __________ )</td>
        </tr>
    </table>
</div>

</body>
</html>
