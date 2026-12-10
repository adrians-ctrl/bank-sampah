<?php

namespace App\Http\Controllers;

use App\Models\DetailSetoran;
use App\Models\JenisSampah;
use App\Models\Nasabah;
use App\Models\Setoran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SetoranController extends Controller
{
    public function index(Request $request)
    {
        $data = Setoran::with(['nasabah.user', 'petugas'])
            ->when($request->dari, fn ($q, $v) => $q->whereDate('tanggal', '>=', $v))
            ->when($request->sampai, fn ($q, $v) => $q->whereDate('tanggal', '<=', $v))
            ->latest('tanggal')->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('petugas.setoran.index', compact('data'));
    }

    public function create()
    {
        return view('petugas.setoran.create', [
            'nasabah' => Nasabah::with('user')->orderBy('nomor_nasabah')->get(),
            'jenis' => JenisSampah::orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $valid = $request->validate([
            'nasabah_id' => ['required', 'exists:nasabah,id'],
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.jenis_sampah_id' => ['required', 'exists:jenis_sampah,id'],
            'items.*.berat_kg' => ['required', 'numeric', 'min:0.01', 'max:9999'],
        ], [
            'items.required' => 'Tambahkan minimal satu jenis sampah.',
            'items.*.jenis_sampah_id.required' => 'Jenis sampah wajib dipilih pada setiap baris.',
            'items.*.berat_kg.required' => 'Berat wajib diisi pada setiap baris.',
            'items.*.berat_kg.min' => 'Berat minimal 0,01 kg.',
        ]);

        $setoran = DB::transaction(function () use ($valid) {
            $nasabah = Nasabah::lockForUpdate()->findOrFail($valid['nasabah_id']);

            // Harga selalu diambil dari database, bukan dari input pengguna.
            $jenis = JenisSampah::whereIn('id', collect($valid['items'])->pluck('jenis_sampah_id'))
                ->get()->keyBy('id');

            $setoran = Setoran::create([
                'nasabah_id' => $nasabah->id,
                'petugas_id' => auth()->id(),
                'tanggal' => $valid['tanggal'],
                'total_nilai' => 0,
            ]);

            $total = 0;
            foreach ($valid['items'] as $item) {
                $harga = $jenis[$item['jenis_sampah_id']]->harga_per_kg;
                $subtotal = round($item['berat_kg'] * $harga, 2);

                DetailSetoran::create([
                    'setoran_id' => $setoran->id,
                    'jenis_sampah_id' => $item['jenis_sampah_id'],
                    'berat_kg' => $item['berat_kg'],
                    'harga_satuan' => $harga,
                    'subtotal' => $subtotal,
                ]);

                $total += $subtotal;
            }

            $setoran->update(['total_nilai' => $total]);
            $nasabah->increment('saldo', $total);

            return $setoran;
        });

        return redirect()->route('petugas.setoran.show', $setoran)
            ->with('success', 'Setoran berhasil disimpan dan saldo nasabah bertambah.');
    }

    public function show(Setoran $setoran)
    {
        $setoran->load(['nasabah.user', 'petugas', 'details.jenisSampah']);

        return view('petugas.setoran.show', compact('setoran'));
    }
}