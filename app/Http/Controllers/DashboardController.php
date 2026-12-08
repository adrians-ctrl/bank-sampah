<?php

namespace App\Http\Controllers;

use App\Models\DetailSetoran;
use App\Models\Nasabah;
use App\Models\Penarikan;
use App\Models\Setoran;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'nasabah') {
            $nasabah = Nasabah::where('user_id', $user->id)->first();

            return $this->untukNasabah($nasabah);
        }

        $awalBulan = now()->startOfMonth()->toDateString();

        $berat = DetailSetoran::whereHas('setoran', function ($query) use ($awalBulan) {
            $query->whereDate('tanggal', '>=', $awalBulan);
        })->sum('berat_kg');

        return view('dashboard', [
            'belumAdaData' => false,
            'untukNasabah' => false,

            'kartu' => [
                ['Jumlah nasabah', Nasabah::count()],
                ['Total saldo nasabah', $this->rp(Nasabah::sum('saldo'))],
                ['Setoran bulan ini', $this->rp(Setoran::whereDate('tanggal', '>=', $awalBulan)->sum('total_nilai'))],
                ['Sampah masuk bulan ini', $this->kg($berat)],
                ['Penarikan menunggu', Penarikan::where('status', 'menunggu')->count()],
            ],

            'terbaru' => Setoran::with('nasabah.user')
                ->latest('tanggal')
                ->latest('id')
                ->limit(5)
                ->get(),
        ]);
    }

    private function untukNasabah(?Nasabah $nasabah)
    {
        if (!$nasabah) {
            return view('dashboard', [
                'belumAdaData' => true,
                'untukNasabah' => true,
                'kartu' => [],
                'terbaru' => collect(),
            ]);
        }

        $berat = DetailSetoran::whereHas('setoran', function ($query) use ($nasabah) {
            $query->where('nasabah_id', $nasabah->id);
        })->sum('berat_kg');

        return view('dashboard', [
            'belumAdaData' => false,
            'untukNasabah' => true,

            'kartu' => [
                ['Saldo', $this->rp($nasabah->saldo)],
                ['Jumlah setoran', $nasabah->setoran()->count()],
                ['Total sampah disetor', $this->kg($berat)],
                ['Penarikan menunggu', $nasabah->penarikan()->where('status', 'menunggu')->count()],
            ],

            'terbaru' => $nasabah->setoran()
                ->latest('tanggal')
                ->latest('id')
                ->limit(5)
                ->get(),
        ]);
    }

    private function rp($nilai): string
    {
        return 'Rp ' . number_format($nilai, 0, ',', '.');
    }

    private function kg($nilai): string
    {
        return number_format($nilai, 2, ',', '.') . ' kg';
    }
}
