<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        Print Label Pasien {{ $pasien->nama }}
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
            margin: 10px;
            margin-left: 20px;
            size: 6cm 4cm;
            transform: rotate(90deg);
        }

        /* body {
            margin: 20px;
        } */
        .page-break {
            page-break-after: always;
        }
    </style>
</head>

<body style="font-size: 11px; line-height: 1.35;">
    <div style="font-weight: bold; font-size: 13px;">{{ $pasien->nama }}</div>
    <div>
        @if ($pasien->tgl_lahir)
            {{ $pasien->tgl_lahir->locale('id')->translatedFormat('j F Y') }} ({{ $pasien->tgl_lahir->age }} th)
        @else
            -
        @endif
    </div>
    <div><b>{{ $pasien->norm ?? '-' }}</b> </div>
    @php
        $rtrw = [];
        if (filled($pasien->rt)) {
            $rtrw[] = 'RT ' . $pasien->rt;
        }
        if (filled($pasien->rw)) {
            $rtrw[] = 'RW ' . $pasien->rw;
        }
        $rtrwStr = implode(' / ', $rtrw);

        $barisAlamat = array_filter([
            $pasien->alamat,
            $rtrwStr,
        ], fn ($item) => filled($item));

        $wilayah = array_filter([
            $pasien->desa_id,
            $pasien->kecamatan_id,
            $pasien->kabupaten_id,
            $pasien->provinsi_id,
        ], fn ($item) => filled($item));
    @endphp
    <div style="font-size: 10px; margin-top: 4px;">
        <b>
            @if (!empty($barisAlamat))
                {{ implode(', ', $barisAlamat) }}
            @else
                {{ !empty($wilayah) ? '' : '-' }}
            @endif
            @if (!empty($wilayah))
                @if (!empty($barisAlamat))
                    <br>
                @endif
                {{ implode(', ', $wilayah) }}
            @endif
        </b>
    </div>
</body>

</html>
