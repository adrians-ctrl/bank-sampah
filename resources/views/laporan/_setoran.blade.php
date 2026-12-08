<style>
    .lap { width: 100%; border-collapse: collapse; margin-bottom: 14px; font-size: 11px; }
    .lap th, .lap td { border: 1px solid #999; padding: 4px 6px; text-align: left; }
    .lap th { background: #eee; }
    .lap .r { text-align: right; }
</style>

<h3>Rekap per jenis sampah</h3>
<table class="lap">
    <thead>
        <tr>
            <th>Jenis sampah</th>
            <th class="r">Total berat (kg)</th>
            <th class="r">Total nilai</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($rekap as $r)
            <tr>
                <td>{{ $r->nama }}</td>
                <td class="r">{{ number_format($r->total_berat, 2, ',', '.') }}</td>
                <td class="r">Rp {{ number_format($r->total_nilai, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="3">Tidak ada data pada periode ini.</td></tr>
        @endforelse
    </tbody>
    @if ($rekap->isNotEmpty())
        <tfoot>
            <tr>
                <th>Total</th>
                <th class="r">{{ number_format($rekap->sum('total_berat'), 2, ',', '.') }}</th>
                <th class="r">Rp {{ number_format($rekap->sum('total_nilai'), 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    @endif
</table>

<h3>Rincian setoran</h3>
<table class="lap">
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Nasabah</th>
            <th>Petugas</th>
            <th class="r">Total</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($setoran as $s)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $s->tanggal->format('d-m-Y') }}</td>
                <td>{{ $s->nasabah->nomor_nasabah }} - {{ $s->nasabah->user->name }}</td>
                <td>{{ $s->petugas->name }}</td>
                <td class="r">Rp {{ number_format($s->total_nilai, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="5">Tidak ada data pada periode ini.</td></tr>
        @endforelse
    </tbody>
    @if ($setoran->isNotEmpty())
        <tfoot>
            <tr>
                <th colspan="4">Total setoran</th>
                <th class="r">Rp {{ number_format($setoran->sum('total_nilai'), 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    @endif
</table>