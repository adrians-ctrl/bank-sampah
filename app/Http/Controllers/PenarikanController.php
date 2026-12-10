<?php

namespace App\Http\Controllers;

use App\Models\Nasabah;
use App\Models\Penarikan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PenarikanController extends Controller
{
    private const MINIMAL = 10000;

    public function index(Request $request)
    {
        $nasabah = $this->nasabahLogin($request);
        $data = $nasabah->penarikan()->latest('tanggal')->latest('id')->paginate(10);
        $tersedia = $this->saldoTersedia($nasabah);

        return view('nasabah.penarikan.index', compact('nasabah', 'data', 'tersedia'));
    }

    public function create(Request $request)
    {
        $nasabah = $this->nasabahLogin($request);

        return view('nasabah.penarikan.create', [
            'tersedia' => $this->saldoTersedia($nasabah),
            'minimal' => self::MINIMAL,
        ]);
    }

    public function store(Request $request)
    {
        $nasabah = $this->nasabahLogin($request);

        $valid = $request->validate([
            'jumlah' => ['required', 'numeric', 'min:' . self::MINIMAL],
        ], [
            'jumlah.min' => 'Penarikan minimal Rp ' . number_format(self::MINIMAL, 0, ',', '.') . '.',
        ]);

        DB::transaction(function () use ($nasabah, $valid) {
            $terkunci = Nasabah::lockForUpdate()->findOrFail($nasabah->id);

            if ($valid['jumlah'] > $this->saldoTersedia($terkunci)) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Jumlah melebihi saldo yang tersedia.',
                ]);
            }

            Penarikan::create([
                'nasabah_id' => $terkunci->id,
                'jumlah' => $valid['jumlah'],
                'status' => 'menunggu',
                'tanggal' => now()->toDateString(),
            ]);
        });

        return redirect()->route('nasabah.penarikan.index')
            ->with('success', 'Pengajuan penarikan berhasil dikirim dan menunggu persetujuan petugas.');
    }

    private function nasabahLogin(Request $request): Nasabah
    {
        $nasabah = $request->user()->nasabah;
        abort_if(! $nasabah, 403, 'Data nasabah tidak ditemukan.');

        return $nasabah;
    }

    private function saldoTersedia(Nasabah $nasabah): float
    {
        $tertahan = $nasabah->penarikan()->where('status', 'menunggu')->sum('jumlah');

        return (float) $nasabah->saldo - (float) $tertahan;
    }
}