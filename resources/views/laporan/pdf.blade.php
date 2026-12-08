<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $judul }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        h1 { font-size: 16px; margin: 0; }
        h2 { font-size: 13px; margin: 2px 0 8px; }
        .meta { margin-bottom: 12px; }
    </style>
</head>
<body>
    <h1>Bank Sampah</h1>
    <h2>{{ $judul }}</h2>
    <div class="meta">
        Periode: {{ \Carbon\Carbon::parse($dari)->format('d-m-Y') }}
        s.d. {{ \Carbon\Carbon::parse($sampai)->format('d-m-Y') }}
    </div>

    @include($isi)

    <p style="margin-top:16px">
        Dicetak oleh {{ auth()->user()->name }} pada {{ now()->format('d-m-Y H:i') }}
    </p>
</body>
</html>