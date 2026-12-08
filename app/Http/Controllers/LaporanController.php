<?php

namespace App\Http\Controllers;

use App\Models\DetailSetoran;
use App\Models\Penarikan;
use App\Models\Setoran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function setoran(Request $request)
    {
        [$dari, $sampai] = $this->periode($request);

        $setoran = Setoran::with(['nasabah.user', 'petugas'])
            ->whereBetween('tanggal', [$dari, $sampai])
            ->orderBy('tanggal')->orderBy('id')
            ->get();

        $rekap = DetailSetoran::query()
            ->join('setoran', 'setoran.id', '=', 'detail_setoran.setoran_id')
            ->join('jenis_sampah', 'jenis_sampah.id', '=', 'detail_setoran.jenis_sampah_id')
            ->whereBetween('setoran.tanggal', [$dari, $sampai])
            ->groupBy('jenis_sampah.id', 'jenis_sampah.nama')
            ->selectRaw('jenis_sampah.nama, SUM(detail_setoran.berat_kg) as total_berat, SUM(detail_setoran.subtotal) as total_nilai')
            ->orderBy('jenis_sampah.nama')
            ->get();

        return $this->keluaran($request, 'laporan.setoran', 'Laporan Setoran Sampah', 'laporan._setoran', [
            'dari' => $dari,
            'sampai' => $sampai,
            'setoran' => $setoran,
            'rekap' => $rekap,
        ]);
    }

    public function penarikan(Request $request)
    {
        [$dari, $sampai] = $this->periode($request);

        $penarikan = Penarikan::with(['nasabah.user', 'pemroses'])
            ->where('status', 'disetujui')
            ->whereBetween('tanggal', [$dari, $sampai])
            ->orderBy('tanggal')->orderBy('id')
            ->get();

        return $this->keluaran($request, 'laporan.penarikan', 'Laporan Penarikan Saldo', 'laporan._penarikan', [
            'dari' => $dari,
            'sampai' => $sampai,
            'penarikan' => $penarikan,
        ]);
    }

    private function keluaran(Request $request, string $rute, string $judul, string $isi, array $data)
    {
        $data += ['rute' => $rute, 'judul' => $judul, 'isi' => $isi];

        if ($request->boolean('pdf')) {
            return Pdf::loadView('laporan.pdf', $data)
                ->setPaper('a4', 'portrait')
                ->download(str_replace('.', '-', $rute) . "_{$data['dari']}_{$data['sampai']}.pdf");
        }

        return view('laporan.tampil', $data);
    }

    private function periode(Request $request): array
    {
        $request->merge([
            'dari' => $request->input('dari', now()->startOfMonth()->toDateString()),
            'sampai' => $request->input('sampai', now()->toDateString()),
        ]);

        $valid = $request->validate([
            'dari' => ['required', 'date'],
            'sampai' => ['required', 'date', 'after_or_equal:dari'],
        ]);

        return [$valid['dari'], $valid['sampai']];
    }
}