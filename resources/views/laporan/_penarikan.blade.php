<style>
    .lap { width: 100%; border-collapse: collapse; margin-bottom: 14px; font-size: 11px; }
    .lap th, .lap td { border: 1px solid #999; padding: 4px 6px; text-align: left; }
    .lap th { background: #eee; }
    .lap .r { text-align: right; }
</style>

<p style="font-size: 11px">
    Hanya penarikan berstatus disetujui. Periode mengikuti tanggal pengajuan.
</p>

<table class="lap">
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Nasabah</th>
            <th>Diproses oleh</th>
            <th class="r">Jumlah</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($penarikan as $p)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $p->tanggal->format('d-m-Y') }}</td>
                <td>{{ $p->nasabah->nomor_nasabah }} - {{ $p->nasabah->user->name }}</td>
                <td>{{ $p->pemroses->name ?? '-' }}</td>
                <td class="r">Rp {{ number_format($p->jumlah, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="5">Tidak ada data pada periode ini.</td></tr>
        @endforelse
    </tbody>
    @if ($penarikan->isNotEmpty())
        <tfoot>
            <tr>
                <th colspan="4">Total penarikan</th>
                <th class="r">Rp {{ number_format($penarikan->sum('jumlah'), 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    @endif
</table>