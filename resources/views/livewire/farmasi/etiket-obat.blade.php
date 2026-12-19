<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        @if (($sumberEtiket ?? null) === 'dokter')
            Etiket Resep Obat Dokter {{ $kunjungan?->nama ?? $resepFarmasi?->nama ?? '-' }}
        @elseif (($sumberEtiket ?? null) === 'farmasi')
            Etiket Resep Obat Farmasi {{ $kunjungan?->nama ?? $resepFarmasi?->nama ?? '-' }}
        @else
            Print Etiket Obat {{ $kunjungan?->nama ?? $resepFarmasi?->nama ?? '-' }}
        @endif
    </title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .unicode {
            font-family: "DejaVu Sans";
        }

        .text-left {
            text-align: left !important;
        }

        .text-right {
            text-align: right !important;
        }

        .text-center {
            text-align: center !important;
        }

        .table {
            margin-bottom: 0px;
            border-collapse: collapse;
            width: 100%;
        }

        .table th,
        .table td {
            padding: 0.75rem;
            vertical-align: top;
        }

        .table thead th {
            vertical-align: bottom;
        }

        .table-sm th,
        .table-sm td {
            padding: 0.3rem;
        }

        .table-xs th,
        .table-xs td {
            padding: 2px;
        }

        .table-bordered {
            border: 1px solid black !important;
            padding: 0;
        }

        .table-bordered th,
        .table-bordered td {
            border: 1px solid black !important;
        }

        .table-bordered thead th,
        .table-bordered thead td {
            border-bottom-width: 2px;
        }

        .table-borderless {
            border: 0px solid black !important;
            padding: 0;
        }

        .table-borderless th,
        .table-borderless td {
            border: 0px solid black !important;
            padding: 0;
        }

        pre {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        @page {
            size: 6cm 4cm;
            margin: 8px 10px 6px 14px;
        }

        .page-break {
            page-break-after: always;
        }
    </style>
</head>

<body style="font-size: 8px; margin: 0; padding: 0;">
    @foreach ($resepobatdetails as $key => $item)
        <div style="font-weight: bold; font-size: 8px; line-height: 1.2;">
            Farmasi {{ \App\Models\Pengaturan::current()->namaPanjang() }}
        </div>
        <hr style="margin: 2px 0; border: 0; border-top: 1px solid #000;">
        <table class="table table-borderless" style="font-size: 7.5px; font-weight: bold; line-height: 1.2;">
            <tr>
                <td style="width: 34px;">No RM</td>
                <td style="width: 6px;">:</td>
                <td>{{ $kunjungan?->norm ?? $resepFarmasi?->norm ?? '-' }}</td>
            </tr>
            <tr>
                <td>Nama</td>
                <td>:</td>
                <td>{{ $kunjungan?->nama ?? $resepFarmasi?->nama ?? '-' }}</td>
            </tr>
            <tr>
                <td>Dokter</td>
                <td>:</td>
                <td>{{ $kunjungan?->dokters?->nama ?? $resepFarmasi?->namadokter ?? '-' }}</td>
            </tr>
        </table>
        <div class="text-center" style="font-size: 10.5px; font-weight: bold; margin-top: 5px; line-height: 1.25;">
            <div style="font-weight: bold;">{{ $item->nama }}</div>
            @if (!empty($item->is_racikan))
                <div style="font-size: 8.5px; font-weight: bold;">({{ $item->nama_racikan }} - {{ $item->bentuk_racikan }})</div>
            @endif
            <div style="font-size: 10px; font-weight: bold; margin-top: 2px;">{{ trim(($item->frekuensi ?? '') . ' ' . ($item->waktu ?? '')) }}</div>
            @if (!empty($item->keterangan))
                <div style="font-size: 9px; font-weight: bold; margin-top: 1px;">{{ $item->keterangan }}</div>
            @endif
        </div>
        @if ($key != count($resepobatdetails) - 1)
            <div class="page-break"></div>
        @endif
    @endforeach
</body>

</html>
