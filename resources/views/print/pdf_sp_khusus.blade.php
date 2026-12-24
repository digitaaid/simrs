<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Pesanan {{ $po->jenis_obat }} - {{ $po->nomor }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #111; line-height: 1.4; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 14px; }
        .header h2 { margin: 0; font-size: 15px; text-transform: uppercase; }
        .header p { margin: 2px 0; font-size: 10px; }
        .title { text-align: center; margin-bottom: 12px; }
        .title h3 { margin: 0; font-size: 13px; text-decoration: underline; text-transform: uppercase; }
        table.meta { width: 100%; margin-bottom: 10px; border-collapse: collapse; }
        table.meta td { padding: 2px 4px; vertical-align: top; }
        table.items { width: 100%; border-collapse: collapse; margin: 12px 0; }
        table.items th, table.items td { border: 1px solid #000; padding: 5px 6px; font-size: 10.5px; }
        table.items th { background: #f2f2f2; text-align: center; }
        .ttd { width: 100%; margin-top: 28px; }
        .ttd-box { width: 45%; margin-left: auto; text-align: center; }
        .ttd-space { height: 55px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>{{ $po->nama_sarana ?: config('app.name') }}</h2>
        <p>{{ $po->alamat_sarana !== '-' ? $po->alamat_sarana : 'Unit Farmasi / Apotek' }}</p>
        @if($po->no_izin_sarana && $po->no_izin_sarana !== '-')
            <p>No. Izin Sarana: {{ $po->no_izin_sarana }}</p>
        @endif
    </div>

    <div class="title">
        <h3>SURAT PESANAN {{ strtoupper($po->jenis_obat ?? 'KHUSUS') }}</h3>
        <div>Nomor: <strong>{{ $po->nomor }}</strong></div>
    </div>

    <p>Yang bertanda tangan di bawah ini:</p>
    <table class="meta">
        <tr><td style="width: 160px;">Nama Apoteker</td><td>: {{ $po->apoteker ?: $po->penanggungjawab }}</td></tr>
        <tr><td>Jabatan</td><td>: {{ $po->jabatan ?: 'Apoteker Penanggung Jawab' }}</td></tr>
        <tr><td>Nomor SIPA</td><td>: {{ $po->sipa ?: '-' }}</td></tr>
    </table>

    <p>Mengajukan pesanan obat mengandung <strong>{{ $po->jenis_obat }}</strong> kepada:</p>
    <table class="meta">
        <tr><td style="width: 160px;">Nama PBF / Supplier</td><td>: {{ $po->nama_supplier }}</td></tr>
        <tr><td>Alamat</td><td>: {{ $po->alamat_supplier ?: '-' }}</td></tr>
        <tr><td>Telepon</td><td>: {{ $po->nohp_supplier ?: '-' }}</td></tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th>Nama Obat / Zat Aktif</th>
                <th style="width: 90px;">Satuan</th>
                <th style="width: 90px;">Jumlah</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($po->pemesananobatdetails as $idx => $detail)
                <tr>
                    <td style="text-align: center;">{{ $idx + 1 }}</td>
                    <td>{{ $detail->nama }}</td>
                    <td style="text-align: center;">{{ $detail->satuan }}</td>
                    <td style="text-align: center;">{{ number_format((int) $detail->jumlah, 0, ',', '.') }}</td>
                    <td>{{ $po->keterangan ?: '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p style="font-size: 10px;">
        Obat tersebut akan dipergunakan untuk keperluan pelayanan kefarmasian di <strong>{{ $po->nama_sarana ?: config('app.name') }}</strong>.
    </p>

    <div class="ttd">
        <div class="ttd-box">
            <div>Tanggal, {{ \Illuminate\Support\Carbon::parse($po->tgl_pemesanan)->translatedFormat('d F Y') }}</div>
            <div>Apoteker Penanggung Jawab</div>
            <div class="ttd-space"></div>
            <div style="text-decoration: underline; font-weight: bold;">{{ $po->apoteker ?: $po->penanggungjawab }}</div>
            <div>SIPA: {{ $po->sipa ?: '-' }}</div>
        </div>
    </div>
</body>
</html>
